# Tenant Debug Login (Temporary Password Override)

Use this runbook when you must authenticate as a tenant user to debug account issues.

## Purpose

- Log in as a specific tenant account without building permanent impersonation features.
- Apply a temporary password in the tenant's `users` table.
- Revert/rotate credentials immediately after debugging.

## Prerequisites

- SSH access to the server.
- Access to MySQL as a user with update rights.
- PHP CLI available in the project directory.
- Tenant identifier (subdomain/id) and user email.

## Safety Rules

- Only update the intended tenant database: `tillmatepos_<tenantId>`.
- Never run this on the landlord database by mistake.
- Always use a temporary password.
- Rotate/reset right after debugging.
- Confirm `is_active = 1` and `is_deleted = 0` before login tests.

## 1) Verify tenant database and target user

Replace placeholders:
- `<TENANT_DB>` example: `tillmatepos_applekingsja`
- `<USER_EMAIL>` example: `user@example.com`

```sql
SELECT id, name, email, is_active, is_deleted
FROM <TENANT_DB>.users
WHERE email = '<USER_EMAIL>';
```

If no row returns, verify you are using the correct tenant DB.

## 2) Generate bcrypt hash for a temporary password

From project root (`/home/tillmatepos/public_html`):

```bash
php -r "echo password_hash('Temp#Debug123!', PASSWORD_BCRYPT), PHP_EOL;"
```

Copy the output hash (starts with `$2y$`).

## 3) Set temporary password for that tenant user

Replace:
- `<TENANT_DB>`
- `<HASH_FROM_STEP_2>`
- `<USER_EMAIL>`

```sql
UPDATE <TENANT_DB>.users
SET password = '<HASH_FROM_STEP_2>'
WHERE email = '<USER_EMAIL>'
LIMIT 1;
```

Optional confirmation:

```sql
SELECT id, email, is_active, is_deleted, updated_at
FROM <TENANT_DB>.users
WHERE email = '<USER_EMAIL>';
```

## 4) Login to tenant website

Use tenant URL:

```text
https://<tenant>.usetillmate.com/login
```

Login with:
- Email: `<USER_EMAIL>`
- Password: `Temp#Debug123!` (or your chosen temporary password)

## 5) Post-debug cleanup (required)

Immediately rotate/reset:

Option A: force another known temporary password and share securely with account owner.
Option B: trigger/perform password reset flow.

If rotating directly in DB, repeat steps 2 and 3 with a new secure password hash.

## Quick Copy-Paste Template

```sql
-- 1) Verify user in tenant DB
SELECT id, name, email, is_active, is_deleted
FROM tillmatepos_<tenantId>.users
WHERE email = 'user@example.com';

-- 2) Apply temporary hash from PHP command output
UPDATE tillmatepos_<tenantId>.users
SET password = '$2y$10$REPLACE_WITH_GENERATED_HASH'
WHERE email = 'user@example.com'
LIMIT 1;
```

```bash
# Generate bcrypt hash
php -r "echo password_hash('Temp#Debug123!', PASSWORD_BCRYPT), PHP_EOL;"
```

## Troubleshooting

- Login fails even after password update:
  - Confirm correct tenant URL/subdomain.
  - Confirm correct tenant DB was updated.
  - Confirm user is active and not deleted.
  - Clear browser cache/cookies or use private window.
- Updated wrong tenant DB:
  - Do not proceed with testing.
  - Revert affected account password immediately.
