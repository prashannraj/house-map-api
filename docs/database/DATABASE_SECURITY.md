# Database Security

## Verified Security Foundations

- UUID primary keys reduce exposed sequential identifiers.
- Foreign-key constraints protect relationship integrity.
- Explicit document access permissions table exists.
- Citizen, legal entity, ownership, and public verification data require restricted access.
- Public verification stores hashed token values.
- Secrets are not stored in document or migration source evidence.

## Missing Database Controls

The following are required but not implemented:

- Application database role with insert-only audit privileges
- Migration/admin database role
- Audit backup/legal-retention role
- PostgreSQL audit trigger rejecting update/delete
- Privileged archive/document deletion policy
- Token hash rotation and public-IP retention policy
- S3/MinIO credential secret management verification

## Environment Safety

- Never commit database passwords or API credentials.
- Read database configuration without outputting secrets.
- Use development database for migration validation.
- Production migration requires backup and explicit approval.
- No destructive SQL command is part of the audited implementation.
