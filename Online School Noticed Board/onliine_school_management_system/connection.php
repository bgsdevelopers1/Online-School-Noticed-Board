<?php
if (!function_exists('d1_load_env')) {
    /**
     * Load key=value pairs from a nearby .env file when running locally.
     */
    function d1_load_env(): void
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        $candidates = [
            __DIR__ . '/.env',
            dirname(__DIR__) . '/.env',
            dirname(__DIR__, 2) . '/.env',
        ];

        foreach ($candidates as $envFile) {
            if (!is_file($envFile) || !is_readable($envFile)) {
                continue;
            }
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($lines === false) {
                continue;
            }
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                    continue;
                }
                $eqPos = strpos($trimmed, '=');
                if ($eqPos === false) {
                    continue;
                }
                $key = trim(substr($trimmed, 0, $eqPos));
                $val = trim(substr($trimmed, $eqPos + 1));
                if (
                    (str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                    (str_starts_with($val, "'") && str_ends_with($val, "'"))
                ) {
                    $val = substr($val, 1, -1);
                }
                if ($key !== '' && getenv($key) === false) {
                    putenv("$key=$val");
                    $_ENV[$key] = $val;
                }
            }
            break;
        }
    }

    /**
     * Read Cloudflare D1 configuration from environment variables.
     *
     * @return array{account_id: string, database_id: string, api_token: string}
     */
    function d1_config(): array
    {
        d1_load_env();

        $accountId = getenv('CLOUDFLARE_ACCOUNT_ID') ?: '0dbcbea290a6e9dcba8f629175c05f58';
        $databaseId = getenv('CLOUDFLARE_D1_DATABASE_ID') ?: '8dbe2e48-6d22-4b99-8c8c-e924c2d8ccf3';
        $apiToken = getenv('CLOUDFLARE_API_TOKEN') ?: '';

        if ($apiToken === '') {
            throw new RuntimeException(
                'CLOUDFLARE_API_TOKEN environment variable is not set. Configure it in Render Environment Variables or a local .env file.'
            );
        }

        return [
            'account_id' => $accountId,
            'database_id' => $databaseId,
            'api_token' => $apiToken,
        ];
    }

    /**
     * Execute a parameterized SQL statement against Cloudflare D1 REST API.
     *
     * @param string $sql
     * @param array<int, mixed> $params
     * @return array<string, mixed>
     */
    function d1_request(string $sql, array $params = []): array
    {
        $cfg = d1_config();
        $url = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($cfg['account_id']),
            rawurlencode($cfg['database_id'])
        );

        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $payload['params'] = array_values($params);
        }

        $ch = curl_init($url);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize cURL for Cloudflare D1.');
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $cfg['api_token'],
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_THROW_ON_ERROR),
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            throw new RuntimeException('Cloudflare D1 request failed: ' . $curlError);
        }

        $decoded = json_decode($response, true);
        if (!is_array($decoded) || $httpCode >= 400 || empty($decoded['success'])) {
            $errMsg = is_array($decoded) ? json_encode($decoded['errors'] ?? $decoded) : $response;
            throw new RuntimeException("Cloudflare D1 query error (HTTP $httpCode): $errMsg");
        }

        return $decoded['result'][0] ?? [];
    }

    /**
     * Run a SELECT query and return all matching associative rows.
     *
     * @param string $sql
     * @param array<int, mixed> $params
     * @return array<int, array<string, mixed>>
     */
    function d1_query(string $sql, array $params = []): array
    {
        $res = d1_request($sql, $params);
        return $res['results'] ?? [];
    }

    /**
     * Run a SELECT query and return the first row or null.
     *
     * @param string $sql
     * @param array<int, mixed> $params
     * @return array<string, mixed>|null
     */
    function d1_fetch_one(string $sql, array $params = []): ?array
    {
        $rows = d1_query($sql, $params);
        return $rows[0] ?? null;
    }

    /**
     * Run an INSERT/UPDATE/DELETE statement and return D1 metadata.
     *
     * @param string $sql
     * @param array<int, mixed> $params
     * @return array<string, mixed>
     */
    function d1_execute(string $sql, array $params = []): array
    {
        $res = d1_request($sql, $params);
        return $res['meta'] ?? [];
    }

    /**
     * Escape output safely for HTML rendering.
     */
    function e(?string $value): string
    {
        return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

$conn = true;
?>
