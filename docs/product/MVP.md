# Perfex Vault 2.0 — MVP

## MVP definition

The MVP is the first production-worthy release of the redesigned product, targeted as 2.0.0. It is not basic CRUD. It must establish the final domain boundaries, storage abstraction, permission model, events, and cross-module contracts so deferred features do not require another redesign.

## Included

### Foundation
- Clean module structure; remove duplicate/temp source artifacts from release package.
- Service/repository/controller separation.
- Native Perfex secret-store adapter behind an interface.
- Migration from current 1.4.0 data without losing ciphertext.
- Migration bridge strategy from 140 to 200 with contiguous migration targets.
- Language strings and centralized configuration.

### Domain
- Access Templates with versioned schema snapshots.
- Access Packs.
- Requirements and readiness.
- Requests containing multiple request items.
- Vault Entries with ownership/status and generic associations.
- Entry Versions/rotation metadata.
- Audit Events.
- Access Policies sufficient for staff/client visibility and reveal control.

### Collection
- Exact-item request creation.
- Specific contact selection.
- Scoped opaque request tokens with hash-at-rest, expiry, rotation on resend, revoke/cancel.
- Partial completion.
- Guided template-aware forms.
- Credential/token/file-key/invitation/instruction confirmation acquisition methods where templates support them.
- No request-token login/session creation.
- Optional authenticated client completion path using normal Perfex authentication.

### Admin UX
- Global Vault overview and paginated Access/Requests/Requirements lists.
- Customer Vault tab.
- Project Access/Vault tab.
- Template and pack management.
- Entry detail/reveal/update/associate/archive controls.
- Audit search.
- Vault settings under Setup → Settings.

### Client UX
- Native portal Vault navigation.
- Needs attention / Requests / Access I provided / Access shared with me.
- Request progress and update flows.
- Contact-level permission enforcement.
- Mobile-responsive collection.

### Perfex integration
- Native email templates and safe merge fields.
- Native staff/client notifications.
- Safe customer/project activity entries.
- Cron for expiry/reminders/lifecycle checks.
- Customers, Contacts, Projects integration.

### Platform contracts
- Generic association registry/service.
- Internal services for requirements, readiness, requests, safe entry metadata, association, delegated verification, and privileged reveal.
- Versioned REST API for safe operations.
- Domain events/webhook-ready event payloads.
- Extension contracts for Forms, Domain & Hosting, Handoff, Onboarding, Magic Login/Auth, MCP/Ara, Chatwoot, Notifications Inbox.

### Security
- Separate view vs reveal permissions.
- POST/DELETE mutations with CSRF.
- Server-side customer/tenant boundary checks.
- No secrets in initial HTML, merge fields, logs, activities, webhooks, or ordinary API responses.
- Reveal audit with no-store response headers.
- Request rate limiting hooks/considerations.
- Fail-closed storage behavior.

### Updater
- `release_handler.php` integration following Magic Login pattern.
- GitHub Release asset contract: `vault.zip` + `vault.zip.sha256`.
- `update_manifest.json`.
- HTTPS/source allowlist, checksum verification, archive traversal/symlink validation, module/version/manifest validation, migration preflight, writable backup, install history, clear post-migration failure recovery boundary.
- Manual update path and optional daily cron check.
- No GitHub Actions dependency; local/Forgejo release scripts/checks create validated assets before GitHub Release publication.

## Deferred after MVP

- One-time/expiring outbound secure secret sharing (`Vault Share`) UI.
- External human-secret storage providers (1Password/Bitwarden-style adapters).
- Approval Workflow enforcement for reveal/export/share.
- Organisation Self-Service delegated org-admin Vault management.
- Advanced risk scoring/step-up policies beyond foundational hooks.
- Automatic provider-specific validation against third-party APIs.
- Bulk import from external password managers.
- Advanced access recertification campaigns.
- Mobile push notifications.
- Deep AI-assisted access recommendations; MCP gets safe service contracts first.
- Full custom report builder.

## Explicitly not in MVP

- Machine/service secret storage (OpenBao responsibility).
- Chat/support conversation storage (Chatwoot responsibility).
- Generic form engine (Forms responsibility).
- Independent onboarding sequence engine (Onboarding responsibility).
- Secret-valued public merge tags.
- A generic externally accessible “download all client passwords” endpoint.

## MVP dependencies

### Hard
- Supported Perfex CRM version defined at implementation start after staging verification.
- Perfex customer/contact/project APIs/models/hooks.
- Perfex encryption service and native vault table for the native storage adapter.
- Perfex email templates, notifications, activity, cron, permissions, module migration/update mechanisms.

### Optional integrations
- Perfex Magic Login
- Perfex Forms
- Perfex Domain & Hosting Manager
- Perfex Handoff
- Perfex Onboarding
- Perfex MCP/Ara
- Chatwoot Bridge
- Notifications Inbox
- Approval Workflow
- Organisation Self-Service

Vault installs and operates without optional modules.

## Launch blockers

- Any data-loss risk upgrading 1.4.0 entries.
- Any code path that auto-authenticates a contact from a Vault request token.
- Any secret returned in list/search/activity/webhook/email/merge-field payloads.
- Missing reveal authorization/audit.
- GET-based destructive/state-changing admin actions.
- Missing CSRF/tenant-boundary tests.
- Non-contiguous migration chain for the published version.
- Updater without checksum/archive/version/migration/backup preflight.
- Missing local staging test on the Dell-hosted Perfex staging environment before public release.

## MVP acceptance criteria

See `PRODUCT_SPEC.md` acceptance criteria plus:
- all required feature specs marked MVP have automated/local test coverage;
- API idempotency is demonstrated for request create/send;
- request can be resumed after partial completion until terminal state;
- template schema mutation cannot change an already-sent request item;
- shared credential association to two projects survives closure/unlink of one project;
- client contact A cannot inspect contact B/customer B Vault data;
- reveal is not possible with metadata-only permission;
- release package can be installed/upgraded from a validated local artifact using the hardened updater flow.
