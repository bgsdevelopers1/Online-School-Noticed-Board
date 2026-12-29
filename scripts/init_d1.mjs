import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const rootDir = path.resolve(__dirname, '..');

function loadDotEnv() {
  const envPath = path.join(rootDir, '.env');
  if (!fs.existsSync(envPath)) return;
  const lines = fs.readFileSync(envPath, 'utf8').split(/\r?\n/);
  for (const line of lines) {
    const trimmed = line.trim();
    if (!trimmed || trimmed.startsWith('#')) continue;
    const eq = trimmed.indexOf('=');
    if (eq === -1) continue;
    const key = trimmed.slice(0, eq).trim();
    let val = trimmed.slice(eq + 1).trim();
    if ((val.startsWith('"') && val.endsWith('"')) || (val.startsWith("'") && val.endsWith("'"))) {
      val = val.slice(1, -1);
    }
    if (!process.env[key]) {
      process.env[key] = val;
    }
  }
}

loadDotEnv();

const accountId = process.env.CLOUDFLARE_ACCOUNT_ID;
const databaseId = process.env.CLOUDFLARE_D1_DATABASE_ID;
const apiToken = process.env.CLOUDFLARE_API_TOKEN;

if (!accountId || !databaseId || !apiToken) {
  console.error('Missing required environment variables: CLOUDFLARE_ACCOUNT_ID, CLOUDFLARE_D1_DATABASE_ID, CLOUDFLARE_API_TOKEN');
  process.exit(1);
}

const schemaPath = path.join(rootDir, 'db', 'schema_d1.sql');
const sqlText = fs.readFileSync(schemaPath, 'utf8');

// Strip line comments and split statements by semicolon
const statements = sqlText
  .split(/\r?\n/)
  .filter((line) => !line.trim().startsWith('--'))
  .join('\n')
  .split(';')
  .map((s) => s.trim())
  .filter(Boolean);

const endpoint = `https://api.cloudflare.com/client/v4/accounts/${accountId}/d1/database/${databaseId}/query`;

async function runStatement(sql) {
  const res = await fetch(endpoint, {
    method: 'POST',
    headers: {
      Authorization: `Bearer ${apiToken}`,
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ sql }),
  });
  const data = await res.json();
  if (!res.ok || !data.success) {
    throw new Error(`D1 error (${res.status}): ${JSON.stringify(data.errors || data)}`);
  }
  return data.result?.[0] ?? {};
}

(async () => {
  console.log(`Applying ${statements.length} SQL statements to Cloudflare D1 (${databaseId})...`);
  for (let i = 0; i < statements.length; i++) {
    const stmt = statements[i];
    const result = await runStatement(stmt);
    console.log(`[${i + 1}/${statements.length}] OK (changes=${result.meta?.changes ?? 0})`);
  }

  const tables = await runStatement("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");
  const adminCount = await runStatement('SELECT COUNT(*) AS count FROM admin');
  const noticeCount = await runStatement('SELECT COUNT(*) AS count FROM notice');
  const userCount = await runStatement('SELECT COUNT(*) AS count FROM user');

  console.log('Tables:', (tables.results || []).map((r) => r.name).join(', '));
  console.log('Row counts -> admin:', adminCount.results?.[0]?.count, 'notice:', noticeCount.results?.[0]?.count, 'user:', userCount.results?.[0]?.count);
  console.log('Cloudflare D1 migration completed successfully.');
})().catch((err) => {
  console.error(err);
  process.exit(1);
});
