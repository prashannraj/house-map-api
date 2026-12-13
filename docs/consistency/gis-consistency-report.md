# GIS Consistency Report

## Live GIS Evidence

- PostgreSQL/PostGIS 3.7.0 is available.
- `spatial_features` contains PostGIS `geometry` and `geography` columns.
- GiST indexes exist for both spatial columns.
- CRS metadata table exists.
- GIS dataset and import-history tables exist.
- Property, building, and parcel spatial-reference pivots exist.
- No municipality-specific SRID is seeded.

## GIS Match

| Requirement | Result |
|---|---|
| Source CRS separated from target CRS | MATCH |
| Original geometry retained | MATCH |
| GiST geometry index | MATCH |
| GiST geography index | MATCH |
| No invented municipality CRS | MATCH |
| No invented cadastral geometry fields | MATCH |

## GIS Gaps

| ID | Finding | Classification | Severity |
|---|---|---|---|
| GIS-001 | No spatial point/geometry model casts or GeoJSON serialization | CODE_MISSING | HIGH |
| GIS-002 | No spatial validation service or `ST_IsValid` quarantine workflow | CODE_MISSING | HIGH |
| GIS-003 | No CRS transformation workflow or explicit transformation metadata | CODE_MISSING | HIGH |
| GIS-004 | No GIS API endpoints | API_MISMATCH | HIGH |
| GIS-005 | No GIS-specific tests | CODE_MISSING | MEDIUM |
