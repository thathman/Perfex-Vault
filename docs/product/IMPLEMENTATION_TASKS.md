# Perfex Vault 2.0 — Initial Implementation Tasks

Dependency-ordered tasks for Phases 0–2. Each task references the product docs/feature specs.

## P0-01 Snapshot current behavior/data
- Create local 1.4.0 fixture containing representative entries/tags/project links/requests.
- Record native `tblvault` IDs and ciphertext hashes for migration assertions.
- Completion: fixture can be restored repeatedly on staging/local DB.

## P0-02 Clean source layout
- Remove/exclude duplicate/temp artifacts only on development branch after confirming SHA duplicates/canonical replacements.
- Add standard directories for services/repositories/domain/language/config/tests/docs.
- Completion: one canonical controller/model/view source for each behavior; PHP lint passes.

## P0-03 Add migration-chain validator
- Script/assert target mappings from module version.
- Require contiguous 141–200 slots for 2.0.0 plan.
- Completion: build fails locally on missing/duplicate migration target.

## P0-04 Define domain constants/DTO contracts
- Status sets, acquisition methods, ownership, actor/source types, error codes.
- Completion: no controllers invent string states independently.

## P0-05 Secret-store interface/native adapter skeleton
- Wrap current Perfex encryption/native vault reads/writes.
- No behavior migration yet.
- Completion: unit adapter can read a legacy encrypted row without exposing it through logs.

## P0-06 Updater skeleton
- Add manifest/release handler/updater interfaces patterned on Magic Login.
- Add local package/preflight script design; no GH Actions.
- Completion: mocked/latest-release discovery and validation tests pass.

## P1-01 Core schema migrations
- Create template/version/pack/item/requirement/entry/version/association/policy/contact-permission/audit/update-history tables.
- Completion: clean install schema and upgrade schema match expected model.

## P1-02 Legacy migration mapper
- Map current native vault rows to 2.0 entries/version refs.
- Migrate tags/project links.
- Preserve ciphertext/native row IDs.
- Completion: fixture ciphertext hashes unchanged; entries visible through new repository.

## P1-03 Template service
- CRUD/archive/version snapshot/schema validation/import/export contract.
- Seed initial system templates.
- Completion: snapshots immutable; secret field classification validated.

## P1-04 Access Pack service
- CRUD/archive/items/expand-to-requirements.
- Completion: deterministic pack expansion with required/optional ordering.

## P1-05 Requirement/readiness service
- create/link/fulfill/waive/reopen and contextual readiness.
- Completion: readiness tests including reused entry and waived requirement.

## P1-06 Entry/version service
- create/update/status/version/native secret ref handling.
- Completion: safe metadata never includes secret envelope; rotations create version metadata.

## P1-07 Association service/registry
- generic entity namespace/type resolver contract.
- Perfex project resolver first.
- Completion: cross-customer association rejected; shared entry can link multiple projects.

## P1-08 Policy/reveal service
- metadata-vs-reveal authorization and audit.
- Completion: view-only actor cannot cause provider read; authorized reveal audited and no-store-ready response object.

## P1-09 Audit service
- append-only event API with allowlisted metadata/redaction.
- Completion: secret-like test values are rejected/redacted from audit payloads.

## P2-01 Request domain/state machine
- Draft/sent/opened/partial/completed/expired/revoked/cancelled.
- Items with awaiting-verification.
- Completion: invalid transitions rejected; terminal idempotency proven.

## P2-02 Token/scoped actor service
- cryptographic token, hash at rest, rotation, expiry, scoped authorization.
- Completion: request token never changes Perfex login session; old token invalid after resend.

## P2-03 Guided collection renderer
- Render immutable template snapshot into progressive item UI.
- Completion: no universal credential-type dropdown; mobile acceptance passes.

## P2-04 Secret submission pipeline
- Separate secret/non-secret field handling and validation.
- Completion: secret body not logged; secret written only through store provider.

## P2-05 Delegated invitation flow
- instruction/confirmation -> awaiting verification -> staff verify -> non-secret entry.
- Completion: no password required/stored.

## P2-06 Partial completion/resume
- Persist per-item progress safely and finalize completed items.
- Completion: expired/reissued request retains completed access and requests only outstanding items.

## P2-07 Update/rotation request
- Existing entry can generate replacement request without exposing old secret.
- Completion: new version becomes current; old version not shown through ordinary reveal.

## P2-08 Request admin UX
- contextual request wizard with customer/contact/context/items/expiry/security preview.
- Completion: staff sees exactly what client will be asked for before send.

## P2-09 Public collection security suite
- CSRF/scoped session, rate limit hooks, no-referrer/no-store where appropriate, XSS/validation.
- Completion: security test suite passes.

## P2-10 Native email request templates
- Replace current shallow request email with safe context/item summaries and native merge fields.
- Completion: admin editable/disableable template; no secret merge tags.
