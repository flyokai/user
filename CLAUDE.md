# flyokai/user

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

User authentication and management: User/UserSolid DTOs, repository with caching, management with password hashing.

See [AGENTS.md](AGENTS.md) for detailed module knowledge.

## Quick Reference

- **DTOs**: `User` (mutable/draft) ↔ `UserSolid` (immutable)
- **Table**: `flyok_user` (user_id, username, email, password_hash, role_id)
- **Management**: Password hashing, role validation, input validation
- **Alt IDs**: username, email
- **Commands**: `user:create`, `user:delete`, `user:update`
