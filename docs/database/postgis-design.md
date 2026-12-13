# PostGIS Design

## Readiness

PostGIS 3.7.0 is enabled in `house_map_db`. Other environments must verify availability. No migration should assume the extension exists.

## Entity Responsibilities

### `spatial_reference_system_metadata`

Stores EPSG/authority/reference data, SRID, name, authority identifier, and source/version metadata for every CRS used in imports or exports.

No arbitrary SRID is hardcoded. SRIDs are inserted only from confirmed source metadata.

### `gis_datasets`

Stores one source dataset/imported dataset, source URI/file reference, source CRS, target CRS, dataset name, ownership, and import status.

It does not duplicate property/building/parcel identities.

### `gis_import_histories`

Tracks batch-level dataset imports, source/target CRS, validation counts, imported counts, rejected counts, and errors.

### `spatial_features`

Stores a PostGIS geometry/geography and controlled feature metadata. It must record `source_crs_id`, optional `target_crs_id`, validity state, source dataset ID, import history ID, and validation time.

### Property/Building/Parcel References

- `property_spatial_references`: foreign key to property plus spatial feature/dataset.
- `building_spatial_references`: foreign key to building plus spatial feature/dataset.
- `land_parcel_spatial_references`: foreign key to land parcel plus spatial feature/dataset.

Reference tables preserve whether a relationship is current or historical and its effective dates. They do not duplicate business geometry inside the property/building/parcel tables unless a measured query requirement justifies it.

## CRS Rules

- `source_crs_id` is the CRS in which the original geometry was received.
- `target_crs_id` is a separately stored CRS used for rendering or analysis only when transformation occurs.
- Original geometry metadata is never silently replaced.
- Source coordinates and source CRS are retained in import history.
- Target reprojection records transformation parameters and target CRS.
- Municipality cadastral CRS and arbitrary EPSG values remain pending municipal approval.

## PostGIS Types

- `geometry` for projected cadastral or building footprint data.
- `geography` for meter-based spherical calculations only when required and where source data is explicitly geographic.
- Geometry SRID must come from confirmed CRS metadata.
- Do not use generic `geometry(Point, 4326)` as an invented municipal CRS.

## Validation

- Use `ST_IsValid` for each imported geometry.
- Store validity state and validation result.
- Reject or quarantine invalid geometries; do not silently repair before preserving the original.
- Use `ST_Transform` only after confirming source and target CRS.

## Indexing

- GiST index on each geometry and geography column.
- Spatial joins use referenced UUID IDs plus spatial predicates.
- No BRIN or GIN spatial indexes are used for geometry/geography.

## Migration Safety

Before spatial migrations:

1. Query `SELECT postgis_full_version()` or verify the `postgis` extension.
2. Fail with a clear configuration error if PostGIS is unavailable.
3. Add project columns/indexes/tables only.
4. Never drop the shared PostGIS extension in `down()`.
