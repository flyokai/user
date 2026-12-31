# flyokai/user

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

> User authentication and management — Solid/Draft DTOs, repository (cached), and a management layer with password hashing and role validation.

## Features

- `User` (Draft, mutable, includes optional password input) ↔ `UserSolid` (immutable, never persists raw password)
- `flyok_user` table with `user_id`, `username`, `email`, `firstname`, `lastname`, `password_hash`, `role_id` FK
- `UserRepository` interface with `UserRepositoryImpl`, `UserRepositoryCached` (Amp cache wrapper), and a cluster variant
- `UserManagement` layer — password hashing, role validation, email/username/password rule checks
- Console commands: `user:create`, `user:delete`, `user:update`
- Lookup by `user_id`, `username`, or `email`

## Installation

```bash
composer require flyokai/user
```

## Quick start

```php
use Flyokai\User\Management\UserManagement;
use Flyokai\User\Dto\User;

/** @var UserManagement $mgmt */
$mgmt->create(new User(
    username: 'alice',
    email:    'alice@example.com',
    password: 'secret-passphrase',
    roleName: 'editor',     // resolved to role_id via RoleRepository
));

$alice = $repository->getByUsername('alice');   // returns UserSolid (no password)
```

## Validation rules

- **Password** — minimum 8 chars, no spaces
- **Username** — minimum 3 chars, alphanumeric + dash/underscore
- **Email** — valid format (Laminas `EmailAddress` validator)

## Components

| Class | Role |
|-------|------|
| `User` (Draft) | mutable input DTO with optional `password` field |
| `UserSolid` | immutable, persisted; `toDbRow()` strips raw password |
| `UserTrait` | shared identity: `type='user'`, `idKey='id'`, `altIdKeys=['username', 'email']` |
| `UserRepository` interface | CRUD on `flyok_user`; returns `UserSolid` |
| `UserRepositoryImpl` | concrete implementation |
| `UserRepositoryCached` | Amp cache wrapper |
| `Cluster\Repository\UserRepository` | cluster-specific variant |
| `UserManagement` interface | password hashing, role validation, validation rules |
| `UserManagementImpl` | concrete implementation |

## DI configuration

- Singletons: `UserRepositoryImpl`, `UserManagementImpl`
- Aliases: `UserRepository → Impl`, `UserManagement → Impl`
- Repository registered in `RepositoryContainer` keyed by `entityType` (`'user'`)

## CLI

```bash
bin/flyok-console user:create --username alice --email alice@example.com --password '…' --role editor
bin/flyok-console user:delete alice
bin/flyok-console user:update alice --email new@example.com
```

## Schema

`flyok_user`:

| Column | Type | Notes |
|--------|------|-------|
| `user_id` | INT | PK, AI |
| `username` | VARCHAR | UNIQUE |
| `email` | VARCHAR | UNIQUE |
| `firstname` | VARCHAR |  |
| `lastname` | VARCHAR |  |
| `password_hash` | VARCHAR |  |
| `role_id` | INT | FK → `flyok_acl_role` |
| `created` | TIMESTAMP |  |
| `updated` | TIMESTAMP |  |

## Gotchas

- **Password in Draft/Solid split** — `User` (Draft) accepts a `password` field for input; `UserSolid` strips it in `toDbRow()`. Hashing happens in the management layer, not the repository.
- **Role resolution** — `UserManagement` accepts `roleName` or `roleId`; resolves via `RoleRepository`.
- **Bootstrap order** — must be loaded after `flyokai/application`.
- **Alt-ID lookups** — `getById()` on a `UserSolid` works with `user_id`, `username`, or `email`.

## See also

- [`flyokai/application`](https://github.com/flyokai/application) — provides `RepositoryContainer`, ACL, and the `flyok_acl_role` table
- [`flyokai/oauth-server`](https://github.com/flyokai/oauth-server) — uses `UserRepository` for password-grant authentication

## License

MIT
