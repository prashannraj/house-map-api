# Technical Debt Register

| Debt ID | Area | Severity | Evidence | Recommended Correction |
|---|---|---|---|---|
| TD-001 | Eloquent relationships | LOW | Placeholder pass completed; module-specific relationship coverage still needs API behavior tests | Add module-specific feature tests |
| TD-002 | API implementation | CRITICAL | Only `/api/user` plus package routes | Obtain API contract and implement approved modules |
| TD-003 | Controllers/services/requests/resources/policies | CRITICAL | Almost no application implementation | Implement modular application features after approval |
| TD-004 | Audit protections | CRITICAL | No database role/triggers | Define privileges and optional trigger/retention strategy |
| TD-005 | Public verification | CRITICAL | Table foundation only | Approve fields, privacy, token lifecycle, and endpoint |
| TD-006 | GIS behavior | HIGH | Spatial columns exist, no spatial services/tests | Implement validation/quarantine/import workflow |
| TD-007 | Redis runtime | HIGH | PHP Redis extension unavailable | Verify Redis host, extension, credentials, and TLS |
| TD-008 | Intl runtime | MEDIUM | PHP intl unavailable | Enable/install intl or remove affected formatting assumptions |
| TD-009 | Municipal numbering | HIGH | Configuration foundation only | Obtain official format/reset/sequence rules |
| TD-010 | Municipal CRS | HIGH | Metadata table only | Obtain authority/SRID and source geometry rules |
| TD-011 | Building primary relationship | HIGH | Pivot only | Confirm exactly-one semantics and add SQL enforcement |
| TD-012 | Archive/document immutability | HIGH | Schema no trigger | Define privileged roles and retention protection |
| TD-013 | OpenAPI/documented API contract | HIGH | Not present | Generate or approve API specification |
| TD-014 | Automated consistency gate | HIGH | No docs consistency command | Implement `docs:consistency-check` only with repository approval |
