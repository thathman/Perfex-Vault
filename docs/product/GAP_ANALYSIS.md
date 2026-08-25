# Perfex Vault — Current Repository vs 2.0 Target

Audit baseline: `main` at `30bc4016ca49d892bccbc996db61416c28ae8caa` (2026-08-21). Module header reports 1.4.0 and Perfex `3.0.*` minimum. Repository has only `main`, two commits, no GitHub Releases, no open/closed issues, and no PR history at audit time.

## Current inventory

- `vault/vault.php` — module bootstrap; admin/client menu hooks; `view/create` capabilities.
- `vault/controllers/Vault.php` — admin listing and request/link/share/cleanup actions.
- `vault/controllers/Collect.php` — public collection and duplicated entry creation logic.
- `vault/controllers/Client.php` — client portal listing/submission.
- `vault/models/Vault_model.php` — native `tblvault` writes, tags, project links, audit create.
- `vault/install.php` — request/log/tag/link tables and three email templates.
- `vault/migrations/140_version_140.php` — migration target 140.
- `vault/views/*` — admin/client/public collection/log pages.
- `vault/libraries/mails/*` — native mail-template classes.
- duplicate/temp artifacts at module root: `Vault 2.php`, `Vault_model.php`, `client 2.php`, `_tmp_admin_clients_vault_group.php`, duplicate `collect.php`.
- README contains only project title.
- No updater/release handler, API, webhook layer, cron integration, language structure, or documented architecture.

## Classification

| Current capability/code | Classification | Direction |
|---|---|---|
| Perfex module bootstrap/activation | IMPROVE | keep module conventions, expand hooks/settings/services |
| Native Perfex `tblvault` encryption | KEEP/REFACTOR | preserve ciphertext/provider boundary; hide behind secret-store service |
| Hashed random request token concept | KEEP/REFACTOR | retain opaque/hash pattern; new request state machine, partial completion, scoped actor |
| Public collector | REPLACE | template-guided multi-item flow; no login-session mutation |
| Token sets client session variables | REMOVE | authentication belongs to Perfex/Magic Login |
| Generic credential type dropdown/form | REPLACE | Access Templates + acquisition methods |
| Client generic “Submit Credential” form | REPLACE | requests/provided/shared access workflows |
| Client portal integration | IMPROVE | first-class portal IA, contact permissions, attention/progress |
| Admin global tables | REPLACE | dashboard + paginated contextual lists/cards |
| Customer temp group view | REPLACE | supported customer-tab integration, no copied/temp core view |
| Project link table | REFACTOR | migrate to generic associations |
| Tags | IMPROVE | retain safe tags if useful; normalize into entry metadata |
| `description` text containing JSON metadata | REMOVE/REFACTOR | structured safe fields/domain tables; immutable template schema |
| Request recipient = automatic primary contact | REPLACE | explicit contact selection and validation |
| Request `used_at` overloaded for revoke | REPLACE | explicit status/timestamps |
| One-time request only | REPLACE | resumable partial multi-item request |
| `Vault_model::create_item` | REFACTOR | split domain/entry/secret services and repositories |
| Duplicated `Collect::create_item` | REMOVE | single application service |
| Secret decrypted into initial client HTML | REMOVE | reveal endpoint/service on demand + audit |
| Audit table | REFACTOR | append-only structured audit for all sensitive actions |
| Current audit only on create | REPLACE/EXPAND | reveal/update/association/request/policy/API/updater actions |
| 90-day manual log cleanup | REPLACE | retention policy + cron + audited purge |
| GET mutations for resend/revoke/share/link/cleanup | REMOVE | POST/DELETE + CSRF + authorization |
| `view/create` permission set | REPLACE | granular staff/client/reveal/export/config/api matrix |
| Three Perfex email templates | KEEP/EXPAND | native template mechanism is correct; expand lifecycle/merge fields |
| Hard-coded UI text | REFACTOR | language strings/localization |
| No API | NEW | safe versioned API + privileged internal reveal service |
| No events/webhooks | NEW | domain events + shared reliable webhook runtime |
| No cron/jobs | NEW | reminders, expiry, lifecycle, retention, update checks |
| No Access Packs/Templates/Requirements | NEW | core 2.0 domain |
| No generic associations | NEW | cross-module platform capability |
| No secret versions/rotation | NEW | lifecycle/versioning |
| No updater/release handler | NEW | Magic Login hardened pattern, local release validation |
| Duplicate/temp root files | REMOVE | exclude/delete during Phase 0 cleanup after diff verification |
| README title only | REPLACE | accurate status/architecture/docs links |

## Security findings requiring remediation before 2.0

1. `Collect.php` directly sets Perfex client session values when a valid request token is presented. This violates the authentication boundary and must be removed.
2. Admin state changes are routed through GET query parameters in `Vault::index()` and direct links, which is not an acceptable CSRF/state-change pattern.
3. Client view decrypts each visible password server-side and places plaintext in a hidden password input in initial HTML; reveal is neither separately authorized nor audited.
4. Permissions are too coarse and inconsistent with controller behavior.
5. Structured metadata is parsed from HTML/text descriptions, creating fragile rendering and validation boundaries.
6. Request state is too shallow; revoke is represented by `used_at` and resend resets state.
7. Public collection and model duplicate sensitive creation logic, increasing drift risk.
8. No API/event boundary means future modules would be tempted to query tables directly.
9. Audit does not cover reveal/update/visibility/link actions comprehensively.

## Reuse strategy

### Reuse directly or conceptually
- Perfex module hooks/activation conventions.
- Perfex email-template classes and installation mechanism.
- Native encryption/native vault record as initial provider boundary.
- Random opaque token + stored hash concept.
- Existing client/project/customer identifiers for migration.
- Existing tags/project links as migration inputs.

### Refactor heavily
- module bootstrap/hook registration
- model into services/repositories
- request persistence/state
- client/admin views
- audit
- project linkage

### Replace
- public collection UX/controller semantics
- client generic submit UX
- admin giant-table UX
- permission model
- token/session behavior
- GET mutations
- description-as-structured-data

### Remove from release package
- duplicate `vault/Vault 2.php`
- duplicate root `vault/Vault_model.php`
- duplicate `vault/client 2.php`
- `vault/_tmp_admin_clients_vault_group.php`
- duplicate root `vault/collect.php` once canonical view is established

## Backward compatibility decision

Unlike modules explicitly treated as unused/greenfield, Vault has an agreed preservation requirement. 2.0 must migrate existing encrypted Vault data safely. Compatibility applies to data, not to preserving poor 1.4.0 URLs/UI/controller architecture.
