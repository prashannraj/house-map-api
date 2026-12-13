# Database Documentation

This directory is the approved database design and implementation evidence location for the Janakpur House Map Digital Archiving & Integrated Management System.

## Status Vocabulary

- **VERIFIED**: observed in migrations and live PostgreSQL/PostGIS.
- **EXISTING**: source implementation exists, but related behavior or tests need verification.
- **MISSING**: required application or database component is absent.
- **INCORRECT**: existing implementation conflicts with the design.
- **PROPOSED**: design recommendation only.
- **BLOCKED**: municipal or technical information is required.

## Documents

- [DATABASE_AUDIT_REPORT.md](./DATABASE_AUDIT_REPORT.md)
- [DATABASE_ARCHITECTURE.md](./DATABASE_ARCHITECTURE.md)
- [COMPLETE_LOGICAL_ERD.md](./COMPLETE_LOGICAL_ERD.md)
- [DATA_DICTIONARY.md](./DATA_DICTIONARY.md)
- [MIGRATION_DEPENDENCY.md](./MIGRATION_DEPENDENCY.md)
- [INDEXING_STRATEGY.md](./INDEXING_STRATEGY.md)
- [POSTGIS_DESIGN.md](./POSTGIS_DESIGN.md)
- [DATABASE_SECURITY.md](./DATABASE_SECURITY.md)
- [DATABASE_CHANGELOG.md](./DATABASE_CHANGELOG.md)
- [ERD/](./ERD/)

## Implementation Evidence

The live development PostgreSQL database contains migrated application tables and PostGIS 3.7.0. Migration status, source migrations, live columns, constraints, indexes, and tests are the evidence hierarchy.

No destructive database command was used.
