# PostGIS Design

## Verified Installation

- PostgreSQL 19.0
- PostGIS 3.7.0
- `postgis_raster` 3.7.0
- `postgis_topology` 3.7.0
- `address_standardizer` 3.7

PostGIS availability is verified in the development database.

## Spatial Entities

- `spatial_reference_system_metadata`
- `gis_datasets`
- `gis_import_histories`
- `spatial_features`
- `property_spatial_references`
- `building_spatial_references`
- `land_parcel_spatial_references`

## Existing Spatial Columns

`spatial_features` contains:

- `geometry`
- `geography`

Both live columns have GiST indexes:

- `spatial_features_geometry_gist`
- `spatial_features_geography_gist`

## CRS Status

**BLOCKED:** Production municipality cadastral CRS/SRID is not confirmed. No production SRID seed value is documented or inserted.

The design requires:

- Separate source CRS
- Optional target CRS
- Source geometry preservation
- Target transformation metadata
- Import provenance
- ST validation status

## Import Rules

No imported geometry may silently replace source geometry.

Recommended safe workflow:

1. Preserve source URI and source CRS.
2. Validate with `ST_IsValid`.
3. Store validity and validation result.
4. Quarantine invalid geometry.
5. Transform only after source/target CRS approval.
6. Preserve both source and target representations/provenance.

## Deferred GIS Behavior

No spatial service, GeoJSON serializer, coordinate validator, ST transformation service, or GIS API is currently implemented.
