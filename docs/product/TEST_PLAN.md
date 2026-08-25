# Perfex Vault 2.0 — Test Plan

## Test policy

All development/release tests run locally and/or in the local Forgejo/Dell environment. Do not introduce GitHub Actions CI for this module. GitHub is used for review/distribution, not to consume CI limits.

Primary staging target: the locally hosted Perfex staging site on the Dell server, reached through the project's established local development workflow.

## 1. Unit tests

- template schema validation and secret/non-secret classification
- template snapshot immutability/checksum
- Access Pack expansion
- readiness calculation
- request and item state transitions
- token generation/hash/rotation/expiry rules
- policy evaluation
- association validation
- safe audit serialization/redaction
- idempotency key behavior
- error mapping
- version/manifest/migration target parsing for updater

## 2. Repository/integration tests

- CRUD/state operations against prefixed tables
- indexes/uniqueness
- customer boundary queries
- native secret-store adapter create/read/replace/revoke/purge
- legacy scalar `tblvault.password` compatibility
- no secret duplication into metadata tables
- activity/notification/email template registration
- cron batching/locking

## 3. Migration tests

Fixtures:
- clean install
- current 1.4.0 install with no entries
- 1.4.0 with client-created entry
- 1.4.0 with staff/native entry
- 1.4.0 tags and project links
- active/used/expired request rows
- encrypted password values that must remain decryptable

Assertions:
- contiguous migration files 141..200 exist for 2.0.0 target
- row counts preserved
- existing native vault IDs/ciphertext preserved
- migrated entries get correct customer/template/status/version references
- project links become generic associations
- tags retained where supported
- no old token is silently reactivated
- rollback/recovery documentation is accurate

## 4. Permission tests

Matrix across admin, staff roles, client contacts, scoped public request actors, and API identities.

Must prove:
- view without reveal cannot access secret endpoint/provider
- reveal is audited
- client A cannot access client B data using guessed IDs/public IDs
- project permission alone does not imply Vault reveal
- inactive/deleted contact cannot respond unless explicitly permitted/reissued
- public token cannot create/login a Perfex session
- client portal cannot see hidden agency-only entries
- API scope without staff/resource permission fails

## 5. Browser security tests

- CSRF on every authenticated mutation
- state-changing GET requests rejected/not present
- XSS attempts in label/notes/template instructions/rendered safe fields
- reflected/stored HTML sanitization
- request token not leaked to third-party assets/referrer where preventable
- secure cookie/session behavior remains Perfex-owned
- reveal response `no-store`
- secret absent from initial DOM/source/network list payload
- autocomplete behavior appropriate for secret fields
- clickjacking/CSP compatibility with Perfex where practical

## 6. Public request tests

- valid token opens only matching request
- invalid/expired/revoked token response is non-enumerating
- resend invalidates previous token
- partial completion persists safely
- final completion is idempotent
- template snapshot remains unchanged after admin edits template
- delegated invitation flow produces awaiting-verification without secret
- high-risk verification/auth mode enforced
- rate limiting behavior
- CSRF/scoped request submission protection
- no secret echoed after validation error

## 7. Admin UI tests

- dashboard pagination/search/filter
- empty states
- customer tab
- contact recipient selection
- project access tab/readiness
- create request from individual requirements and pack
- entry metadata/detail/reveal
- update/rotation
- association/unassociation
- template/pack management/import/export
- audit filters
- responsive behavior

## 8. Client portal tests

- navigation visibility by permission
- attention card
- requests/progress
- provided/shared access separation
- update access
- contact-specific permissions
- mobile layout
- no admin data leakage

## 9. Email/notification tests

- templates installed once and editable
- merge fields resolve safe metadata
- no secret merge fields registered
- disabled template respected
- send failure produces visible status/retry path
- reminders do not spam terminal/completed requests
- partially completed reminders list only outstanding items where appropriate

## 10. API tests

- auth/scopes
- customer/resource authorization
- pagination/filtering
- validation/error contract
- idempotency
- correlation IDs
- rate limits
- secret absent from safe resources
- privileged reveal disabled by default externally
- webhook signatures/replay/duplicate delivery when shared runtime available

## 11. Cross-module contract tests

With optional modules installed when available:
- Forms sensitive block bypasses generic form storage
- Domain/Hosting stores/reference Vault ID, no duplicate password
- Handoff receives safe access inventory
- Onboarding can attach pack/send request/check readiness idempotently
- Magic Login returns authenticated contact to Vault without Vault setting session directly
- MCP tool safe listing/request works; reveal obeys high-risk policy
- Chatwoot receives safe status only

Without each optional module:
- Vault still boots and core features operate.

## 12. Cron/failure tests

- duplicate cron run is idempotent
- reminder race does not double-send
- expiry transitions once
- provider outage fails closed
- email outage preserves request state and exposes delivery failure
- webhook downstream outage retries/dead-letters through shared runtime
- database partial failure transaction behavior

## 13. Updater tests

- no newer release
- valid update
- checksum mismatch
- missing asset
- HTTP/non-approved host rejection
- path traversal entry rejection
- symlink/archive anomaly rejection
- wrong top-level folder
- missing module bootstrap
- version/tag/manifest mismatch
- missing/non-contiguous migration target
- unwritable module/backup path
- file replacement failure before migration restores backup where safe
- migration failure after migration start does not blindly restore old PHP files
- update history/status recorded
- no published tag rewrite required

## 14. Regression tests against current capabilities

- old entries remain readable after migration by authorized users
- client/customer association preserved
- existing tags/project context retained
- existing native encryption remains decryptable
- email template installation does not duplicate slugs

## 15. Release gate

Before publishing 2.0.0:
- PHP lint all module PHP files
- static secret scan for credentials/private keys/token-like test leaks
- markdown/docs link check
- migration chain check 141..200
- manifest/version/release tag check
- package layout check (`vault/` top-level)
- build ZIP/checksum locally
- clean install on staging
- 1.4.0 upgrade on staging with seeded encrypted fixtures
- smoke admin/client/public collection/API
- updater install test from local/release-candidate assets
- review diff and confirm no unrelated production changes
