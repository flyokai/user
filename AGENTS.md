# flyokai/user

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

User authentication and management module.

## Key Abstractions

### DTOs
- `User` (mutable, implements Draft) — includes optional password field for input
- `UserSolid` (immutable) — never stores raw password (toDbRow removes it)
- `UserTrait` — shared: type='user', idKey='id', altIdKeys=['username', 'email']

### Repository
- `UserRepository` interface / `UserRepositoryImpl` — CRUD on `flyok_user` table, returns UserSolid
- `UserRepositoryCached` — Amp cache wrapper
- `Cluster\Repository\UserRepository` — cluster-specific variant

### Management
- `UserManagement` interface / `UserManagementImpl` — handles password hashing, role validation, email/username/password validation
- Password hashing done in management layer, not repository

### Validation Rules
- **Password**: min 8 chars, no spaces
- **Username**: min 3 chars, alphanumeric + dash/underscore
- **Email**: valid format (Laminas EmailAddress validator)

### Database Schema (flyok_user)
- user_id (PK), username (UNIQUE), email (UNIQUE), firstname, lastname, password_hash, role_id (FK → flyok_acl_role), created, updated

### Console Commands
- `user:create`, `user:delete`, `user:update`

### DI Configuration
- Singletons: UserRepositoryImpl, UserManagementImpl
- Aliases: UserManagement → Impl, UserRepository → Impl
- Registered in RepositoryContainer by entity type

## Gotchas

- **Password in Draft/Solid split**: User DTO allows password for input; UserSolid strips it in toDbRow
- **Role resolution**: Management accepts role_name or role_id, resolves via RoleRepository
- **Alt ID lookups**: Can find users by user_id, username, or email
- **Bootstrap order**: After flyokai/application
