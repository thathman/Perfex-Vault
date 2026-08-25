# Perfex Vault 2.0 — Build Phases

## Phase 0 — Foundation, cleanup, migration harness

### Objective
Create a safe development baseline without changing production behavior prematurely.

### Features/work
- establish clean module directory conventions
- identify/remove duplicate/temp files from development branch/package
- introduce language/config/service/repository directories
- test harness and fixture tooling
- document supported Perfex version after local staging verification
- define `VaultSecretStoreInterface` + native adapter skeleton
- define domain IDs/status enums/constants
- updater scaffolding (`release_handler.php`, manifest contract) without publishing 2.0 release
- create migration bridge plan/files 141–200 with selected implementation slots and deliberate no-ops

### DB
No destructive changes. Migration fixtures only until Phase 1.

### Tests
PHP lint, bootstrap, current 1.4 fixture snapshot, migration-chain validator, secret scan.

### Exit
Clean package builds locally; current data fixture reproducible; no duplicate source-of-truth files; updater/migration plan executable.

## Phase 1 — Core domain and native secret storage

### Objective
Implement the stable 2.0 domain model before UI breadth.

### Features
- templates/version snapshots
- packs/items
- requirements/readiness
- entries/versions
- policies baseline
- generic associations
- audit service
- native secret-store adapter
- legacy entry migration mapping

### DB
Create core tables in additive migration slots; migrate 1.4.0 metadata without decrypting/re-encrypting secrets.

### APIs/services
Internal service contracts only first; no public API release until authorization tests pass.

### UI
Minimal admin diagnostic screens may exist behind dev/admin gate.

### Exit
Legacy fixtures map to 2.0 entries; service tests and authorization boundary pass; no consumer needs direct `tblvault` writes.

## Phase 2 — Requests and guided collection

### Objective
Replace the generic collector with the defining product workflow.

### Features
- request/request-item state machines
- explicit contact selection
- token rotation/expiry/revoke/cancel
- partial completion/resume
- template-aware collection renderer
- credential/token/file-key/invitation/instruction methods
- delegated verification
- update-request flow
- no request-token session creation

### DB
Finalize request/request-item tables and legacy request migration handling.

### API
Internal request services + scoped public controller contracts.

### UI
Admin create request; branded public collection; success/error/progress views.

### Tests
Token/session, CSRF, XSS, partial completion, template snapshot, delegated flow.

### Exit
End-to-end secure request works on staging without generic field dump or implicit client login.

## Phase 3 — Native Perfex admin/client integration

### Objective
Make Vault feel first-party throughout Perfex.

### Features
- global Vault dashboard/lists
- customer Vault tab
- contact recipient/permission integration
- project Access/Vault tab/readiness
- client portal IA/attention/requests/provided/shared
- native email template suite/merge fields
- native notifications/activity
- settings pages
- cron reminders/expiry/lifecycle/retention

### DB
Contact permissions/settings/update history as needed.

### Tests
Admin/client permissions, responsive UI, email, notifications, cron idempotency.

### Exit
Most daily Vault work can be performed from customer/project/portal context instead of the global dashboard.

## Phase 4 — API, events, and cross-module platform contracts

### Objective
Make Vault a reusable secure-access platform capability.

### Features
- versioned safe REST API
- scopes/pagination/filtering/idempotency/error contract
- domain events
- webhook-safe event payloads/shared runtime adapter
- entity resolver/association registration contract
- Forms integration contract
- Domain & Hosting integration contract
- Handoff integration contract
- Onboarding action/check contract
- Magic Login optional authenticated flow contract
- Chatwoot/Notifications Inbox safe hooks

### DB
Idempotency/event delivery references only if not provided by shared runtime.

### Tests
API auth/authorization, duplicate handling, optional-module absence, contract fixtures.

### Exit
Sibling modules can integrate without table access or secret duplication.

## Phase 5 — Lifecycle hardening and advanced security

### Objective
Complete operational security expected of a Vault product.

### Features
- rotation/expiry policy UI
- version purge policy
- enhanced audit search/export (safe)
- optional step-up/approval hook interfaces
- security webhook option
- access review queue

### Deferred implementation possibility
Outbound `Vault Share` may enter here or 2.1 depending schedule; interface is designed earlier.

### Exit
Security review findings closed; retention/purge behavior demonstrably safe.

## Phase 6 — MCP/Ara and advanced ecosystem

### Objective
Expose Vault through the common AI/automation architecture without bypassing security.

### Features
- safe MCP tools/resources
- request/readiness/association actions
- high-risk reveal tool gate only if common permission/approval architecture is ready
- Onboarding/Handoff/Chatwoot automation refinements

### Exit
AI uses the same services, permissions, and audit as humans; no secret in model traces/logging outside explicitly controlled reveal path.

## Phase 7 — Hardening and release 2.0.0

### Objective
Produce a production release candidate and validated upgrade path.

### Features/work
- full regression/security/performance review
- clean install + 1.4.0 upgrade on Dell staging
- updater/package tests
- local deterministic release build
- `vault.zip` + SHA-256 checksum + manifest/version/migration validation
- documentation/readme finalization
- release notes

### Release policy
- no force push/tag rewrite
- if `v2.0.0` already exists at release time, choose next safe version; never retarget it
- no GitHub Actions dependency
- publish only after local/Forgejo validation and staging acceptance

### Exit
Production-ready signed-off release assets and migration evidence.
