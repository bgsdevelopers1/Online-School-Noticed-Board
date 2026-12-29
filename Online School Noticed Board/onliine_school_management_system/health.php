<?php
require_once __DIR__ . '/connection.php';
header('Content-Type: application/json; charset=utf-8');

try {
    $row = d1_fetch_one('SELECT 1 AS ok');
    echo json_encode([
        'status' => 'ok',
        'database' => 'cloudflare-d1',
        'connected' => (($row['ok'] ?? 0) == 1),
    ]);
} catch (Throwable $ex) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'database' => 'cloudflare-d1',
        'connected' => false,
        'message' => $ex->getMessage(),
    ]);
}
