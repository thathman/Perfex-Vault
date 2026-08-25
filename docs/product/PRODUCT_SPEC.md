# Perfex Vault 2.0 — Product Specification

Status: Implementation-ready planning specification  
Target product release: 2.0.0  
Current repository implementation audited: 1.4.0 at `30bc4016ca49d892bccbc996db61416c28ae8caa`  
Last updated: 2026-08-25

## 1. Product vision

Perfex Vault is the secure access-management layer for the Perfex ecosystem. It lets staff and clients request, provide, organize, reveal, update, associate, audit, hand off, and retire client-facing access without sending passwords through email, chat, ordinary forms, project notes, or unrelated modules.

Vault must feel like first-party Perfex functionality. Staff should encounter access where they already work: customers, contacts, projects, domain/hosting records, onboarding, handoff, and related modules. Clients should encounter access requests, progress, shared access, and history in the native Perfex client portal and in secure scoped collection links.

Vault is not a general replacement for Bitwarden, 1Password, HashiCorp Vault, or OpenBao. Its product niche is client-facing access workflow and lifecycle management inside Perfex.

## 2. Problem statement

Agencies and service businesses routinely need access to client systems such as WordPress, hosting, registrars, DNS, email, analytics, social platforms, payment gateways, APIs, servers, and repositories. Without a purpose-built workflow, these secrets are scattered across email, chat, notes, forms, project descriptions, and staff memory. Existing Perfex native vault storage is too generic to model why access is required, how it should be collected, who may reveal it, which business objects use it, whether delegated access is preferable to a password, and how access should be reviewed during handoff.

The current Perfex-Vault 1.4.0 proof of concept demonstrates native encryption, tokenized collection, client visibility, tags, project linking, audit rows, and Perfex email templates, but it is centered on a universal credential form and database-shaped tables rather than access workflows.

## 3. Users and personas

### Staff administrator
Configures templates, packs, policies, permissions, retention, updater behavior, and cross-module integration.

### Account/project manager
Requests access, monitors readiness, links existing access to work, follows up on missing items, and reviews access during handoff without necessarily being allowed to reveal secrets.

### Technical staff member
Uses authorized credentials, reveals or copies secret values when needed, rotates credentials, verifies delegated access, and sees audit history appropriate to role.

### Client contact
Receives contextual requests, provides access through a guided secure flow, sees progress, updates previously supplied access, and manages shared access according to contact-level permission.

### Client organisation administrator
Future-capable role for managing which contacts may respond to or view Vault items, coordinated with Organisation Self-Service rather than a parallel identity system.

### Automation / module consumer
Other Perfex modules, the common MCP/AI layer, and approved integrations consume Vault through services/events/APIs instead of querying Vault tables.

## 4. Goals

1. Eliminate routine transmission of client credentials through insecure or unsuitable channels.
2. Make access collection contextual, guided, and specific to what is actually required.
3. Make delegated/invited access first-class where it is safer than collecting a password.
4. Embed Vault naturally in Perfex customers, contacts, projects, client portal, notifications, email templates, and activity history.
5. Provide reusable Access Templates and Access Packs.
6. Separate awareness that access exists from permission to reveal the secret.
7. Provide an immutable, useful audit trail for sensitive actions.
8. Allow one access record to serve multiple business entities without duplication.
9. Give other Perfex modules stable, permission-aware service contracts and events.
10. Preserve existing 1.4.0 Vault data through the 2.0 migration.
11. Use the hardened update/release pattern established for Magic Login, adapted to the project-wide local/Forgejo-first development policy and without GitHub Actions CI.

## 5. Non-goals

- Building a competing support desk; Chatwoot remains the source of truth for new support operations.
- Building another onboarding engine; Perfex Onboarding owns orchestration.
- Replacing Perfex Forms for ordinary structured data collection.
- Storing machine/service/infrastructure secrets that belong in OpenBao.
- Automatically creating authenticated Perfex client sessions from Vault request tokens.
- Exposing secret values through merge tags, webhooks, activity logs, ordinary notifications, or ordinary REST list endpoints.
- Requiring every external module to install Vault at module-install time; optional integrations must degrade cleanly.

## 6. Design principles

### 6.1 Access first, credentials second
The workflow begins with “what access is needed and why?” rather than “enter a username and password.” A credential is only one possible way to satisfy an access requirement.

### 6.2 Templates drive collection and display
A Cloudflare access request should look and behave like Cloudflare access, while an SSH request should look and behave like SSH. The data model must not leak into the client experience as a universal field dump.

### 6.3 Delegated access is first-class
Templates may offer methods such as account invitation, delegated access, API token, key/file, credential, or instructions/confirmation. Vault must not encourage sharing personal Google, GitHub, Meta, or similar passwords when an invitation is the correct method.

### 6.4 Contextual Perfex integration
The global Vault dashboard is for oversight. Daily actions belong on the customer, project, onboarding, handoff, property/domain/hosting, and client-portal surfaces where staff and clients already work.

### 6.5 Metadata visibility is not secret visibility
A user may be allowed to know that “Cloudflare access is available” without being allowed to reveal the token or password.

### 6.6 Secrets never leak into convenience features
No secret merge tags. No secret-valued webhook payloads. No secrets in activity logs. No secrets in query strings. No secrets rendered in initial page HTML. No general export without explicit export permission and policy.

### 6.7 Stable contracts, not table coupling
Other modules consume Vault through services, events, APIs, and generic associations. They must not reach directly into Vault tables or Perfex core `tblvault` rows.

### 6.8 Native first, provider-ready
The MVP uses a native Perfex storage provider and existing Perfex encryption. Storage is behind an interface so future human-secret backends can be added without redesigning requests, permissions, associations, or audit.

## 7. Terminology and core domain objects

### Access Template
Reusable definition of an access type. Defines fields, secret classification, supported acquisition methods, display rules, help text, validation, lifecycle defaults, and optional verification requirements.

### Access Pack
Reusable ordered collection of template-based requirements, such as “WordPress Website Build” or “SEO Management.”

### Access Requirement
A specific need for access in business context, e.g. “Cloudflare access required for Project #54.” Can be required or optional.

### Access Request
Workflow addressed to one or more specific contacts to satisfy one or more requirements.

### Request Item
One requirement inside a request, with its own progress and completion state.

### Vault Entry
The durable business record representing access that has been provided, delegated, verified, or created. It may or may not contain secret material.

### Entry Version
A version/rotation record for a Vault Entry. Secret-bearing versions reference the underlying native secret storage record.

### Vault Association
Generic link between an entry/requirement and a Perfex or module entity using `entity_type` + durable entity identifier.

### Access Policy
Rules governing metadata view, secret reveal, edit, share, export, client visibility, step-up requirements, and rotation/retention behavior.

### Vault Share
A secure outbound share of a secret or selected entry data. Planned after MVP, but the service boundary must exist.

### Audit Event
Append-only record of security-sensitive actions. Secret values are never included.

## 8. Major capabilities

### 8.1 Access Templates
- Ship curated defaults for common categories: WordPress, hosting/cPanel/Plesk, registrar, DNS/Cloudflare, SFTP/FTP, SSH, database, SMTP/email, Google Analytics/Search Console, Meta Business, GitHub/GitLab, generic API token, generic login, license, and custom.
- Admin can create, clone, archive, reorder, and customize templates.
- Templates define field types: text, URL, email, number, select, textarea, file/key, secret, confirmation, instruction-only.
- Each field is explicitly classified as secret or non-secret.
- Templates define supported acquisition methods and preferred method.
- Templates define display layout and safe summary fields.
- Templates support JSON import/export with schema versioning.

### 8.2 Access Packs
- Admin creates reusable groups of template requirements.
- Requirements can be required/optional and have context-specific instructions.
- Packs can be attached manually to customers/projects or requested through the service/API.
- Project/service templates may reference an Access Pack where the owning module supports it.
- JSON import/export supported.

### 8.3 Requirements and readiness
- Requirements may be scoped to customer, project, domain, hosting account, property, service, or another registered entity type.
- Vault calculates readiness (`fulfilled required / total required`) without exposing secrets.
- Existing matching entries can satisfy new requirements without duplicate secret storage.
- Staff can waive a requirement only with appropriate permission and an audited reason.

### 8.4 Guided requests and collection
- Staff selects exact requirements before sending.
- Request is addressed to a specific active contact, not blindly to the primary contact.
- Request can contain multiple items and supports partial completion.
- Branded collection page shows business context, requested items, progress, expiry, and help.
- Each item opens a purpose-built template flow.
- Request token grants only scoped request access; it never creates a Perfex client login session.
- Optional high-risk templates can require authenticated client portal or a verification step.
- Resend rotates the public token.
- Update requests reuse the same workflow for replacing/refreshing existing access.

### 8.5 Vault entries and display
- Cards and detail views are template-aware rather than database-shaped.
- List/card views expose safe metadata only.
- Secret fields load only after explicit POST reveal authorization.
- Reveal response uses `Cache-Control: no-store` and is never embedded in initial HTML.
- Every reveal is audited; copy-button telemetry may log a best-effort `secret.copy_requested` event without claiming proof of clipboard access.
- Entry ownership: `client`, `agency`, or `shared`.
- Entry states: `active`, `updating`, `expiring`, `rotation_required`, `revoked`, `archived`.
- Entries may exist without secret material for delegated/invited access.

### 8.6 Secret lifecycle and versions
- Replacing a secret creates a new Entry Version.
- Version metadata is retained for audit; previous secret material retention follows policy.
- Default policy does not expose old secret values after successful rotation.
- Revoked/archive actions are distinct from destructive purge.
- Purge destroys secret material but preserves permitted audit metadata.

### 8.7 Generic associations
- A single Vault Entry can be associated with multiple projects or module entities.
- Association contract includes `entity_type`, `entity_id`, optional relationship role, and owning-module namespace.
- Consumers must register supported entity types through a contract/hook rather than assume table names.

### 8.8 Audit
Audit at minimum:
- request created/sent/opened/completed/expired/revoked/cancelled
- requirement created/fulfilled/waived/reopened
- entry created/updated/status changed/archived/purged
- secret revealed
- secret copy requested
- entry associated/unassociated
- client visibility/policy changed
- export initiated/completed/failed
- update/rotation requested/completed
- API access to sensitive actions
- updater operations

Audit record includes actor type/id, customer boundary, action, resource type/id, safe previous/resulting state summary, timestamp, IP/user agent where appropriate, correlation ID, and source (`admin`, `client_portal`, `public_request`, `api`, `cron`, `integration`).

## 9. Primary workflows

### 9.1 Project access onboarding
1. Project staff opens Project → Access.
2. Select an Access Pack or individual requirements.
3. Vault matches existing entries and marks satisfied requirements.
4. Staff selects remaining items and recipient contact.
5. Request email is sent using a native Perfex email template.
6. Client opens secure scoped collection page.
7. Client completes items progressively.
8. Vault creates/updates entries, associations, audit events, Perfex notifications/activity records, and readiness.
9. Project shows `Access ready` when all required items are satisfied.

### 9.2 Delegated access
1. Template recommends “Invite us” instead of password collection.
2. Client sees exact invitation instructions and target account identifier configured by admin.
3. Client confirms invitation sent.
4. Request item becomes `awaiting_verification`.
5. Authorized staff verifies access and marks the entry active.
6. Vault stores no unnecessary third-party password.

### 9.3 Update/rotation request
1. Authorized staff opens an existing entry and chooses Request Update.
2. Client sees safe metadata only; old secret is never displayed.
3. Client supplies replacement using the template flow.
4. Vault creates a new version and marks the previous one superseded.
5. Entry state returns to active and audit/notifications are emitted.

### 9.4 Handoff review
1. Perfex Handoff asks Vault for access associated with a project/customer.
2. Vault returns safe inventory and ownership/status metadata.
3. Handoff identifies agency access to revoke, temporary access to remove, client-owned access to retain, and unresolved items.
4. Staff performs review actions through Vault deep links/services.
5. Handoff completion consumes Vault readiness without duplicating secret data.

## 10. Admin experience

### 10.1 Global Vault dashboard
Tabs/sections:
- Overview
- Access
- Requests
- Requirements
- Templates
- Access Packs
- Audit
- Settings shortcut
- Updates shortcut

Overview metrics are operational and safe: active entries, outstanding requests, missing requirements, expiring/rotation-required entries, recent security events. Never show raw secrets in dashboard tables.

Global lists require server-side pagination, search, filters, sortable safe columns, and saved views where useful. Bulk actions may include request reminder, association, archive, and policy assignment; bulk reveal is forbidden.

### 10.2 Customer → Vault tab
Primary single-customer view:
- readiness/summary
- grouped access cards by category
- missing/pending requirements
- outstanding requests
- related projects/entities
- recent Vault activity
- actions: request access, add entry, attach pack, associate existing, request update

### 10.3 Contact integration
Customer contacts show Vault capability/status summary and contact-level client permissions. Request recipients are selected explicitly from active contacts with appropriate permission.

### 10.4 Project → Access/Vault tab
- required access checklist
- readiness percentage
- existing associated entries
- missing/pending access
- request missing access action
- access review on close/handoff

### 10.5 Settings
Vault settings live under Perfex Setup → Settings → Vault, not the operational dashboard. Sections:
- Security
- Collection/request defaults
- Client portal
- Notifications/reminders
- Retention/audit
- Integrations
- Storage provider
- Update policy

## 11. Client experience

Client portal navigation includes Vault when enabled and permitted.

Client Vault areas:
- Needs your attention
- Requests
- Access I provided
- Access shared with me
- History/status

Client dashboard may surface native “needs attention” cards for outstanding Vault requests. Client contacts only see customer-scoped data they are allowed to see. The portal never exposes admin-only security details.

The portal supports updating provided access through request/update workflows rather than presenting a giant generic “Submit Credential” form.

## 12. Perfex native integrations

### Customers
Perfex owns customer identity. Vault owns access records, requirements, requests, and policies. Customer deletion/deactivation behavior must be defined; default is retain encrypted records and block new access until explicit purge policy.

### Contacts
Perfex owns contact identity/authentication. Vault stores durable contact IDs on requests and client capability assignments. Never use email as the sole durable identity mapping.

### Projects
Perfex owns projects. Vault uses generic associations and requirements scoped to project IDs. Project deletion archives/unlinks context safely; it never silently deletes shared credentials.

### Tasks
Tasks may deep-link to Vault requirements/entries and consume readiness metadata later. Vault does not store task content or secrets in task descriptions.

### Contracts/proposals/estimates/invoices/payments/subscriptions
No direct secret integration by default. Safe status merge fields or onboarding/handoff triggers may consume Vault readiness only where a concrete business flow requires it.

### Tickets/support
Chatwoot is the new support source of truth. Vault may expose safe status/deep links to Chatwoot integration, but never secret material. Historical Perfex tickets do not become a secret transport.

### Email templates
All Vault lifecycle emails use native Perfex email templates. Admins can edit/disable/localize them.

### Notifications/activity
Vault produces native staff/client notifications and safe customer/project activity records. Secret values are excluded.

### Cron
Perfex cron handles request expiry transitions, reminders, rotation/expiry checks, cleanup according to retention policy, and optional update checks. Jobs must be idempotent and bounded.

## 13. Email template set

MVP templates:
- Vault Access Request
- Vault Access Request Reminder
- Vault Access Request Completed (Client)
- Vault Access Request Completed (Staff)
- Vault Access Update Requested
- Vault Access Expiring / Rotation Required
- Vault Delegated Access Awaiting Verification

Later:
- Secure Share Created
- Secure Share Viewed/Expired
- Handoff Access Review

Safe merge fields include contact/customer/project/request names, counts, statuses, expiry, request URL/button, requested item summaries, requester name, and portal URLs. There are no secret merge fields.

## 14. Notification matrix

| Event | Staff in-app | Client in-app | Email | Webhook | Chatwoot | Future push |
|---|---|---|---|---|---|---|
| request.sent | optional requester | yes | yes | yes | optional safe notice | eligible |
| request.opened | optional | no | no | yes | no | no |
| request.partially_completed | requester/watchers | optional | optional | yes | optional safe notice | eligible |
| request.completed | requester/watchers | yes | staff+client | yes | optional safe notice | eligible |
| requirement.missing | contextual | optional | no by default | yes | no | eligible |
| delegated.awaiting_verification | responsible staff | client status | optional | yes | no | eligible |
| entry.rotation_required | responsible staff | optional | configurable | yes | no | eligible |
| entry.revoked | responsible staff | if visible | configurable | yes | no | eligible |
| secret.revealed | no routine notification | no | no | security webhook optional, metadata only | never | no |
| share.created/viewed | responsible staff | recipient as applicable | later | later | never secret | eligible |

Notification preferences must avoid noisy all-staff broadcasts.

## 15. Permissions and security summary

Detailed matrix is in `PERMISSIONS.md`.

Staff capability families:
- `vault_view`
- `vault_create`
- `vault_edit`
- `vault_delete`
- `vault_manage_requests`
- `vault_manage_templates`
- `vault_manage_packs`
- `vault_manage_policies`
- `vault_reveal_secret`
- `vault_export`
- `vault_audit_view`
- `vault_configure`
- `vault_api`

Client/contact permissions are customer-scoped and distinct from staff permissions.

High-risk actions use POST/DELETE semantics, CSRF protection, explicit authorization, tenant/customer boundary checks, audit logging, and optional step-up authentication policy. Current 1.4.0 GET-based mutations are not preserved.

## 16. Secret storage architecture

MVP uses `NativePerfexSecretStore` behind `VaultSecretStoreInterface`.

- Existing 1.4.0 secret ciphertext in Perfex core `tblvault.password` is preserved during migration.
- A new Vault domain entry references its current and historical native vault record through version metadata; the ciphertext is not copied into ordinary metadata tables.
- New structured secret payloads may be encrypted as a versioned envelope using Perfex encryption and stored only in the native provider's secret record.
- Non-secret template field values live in Vault domain tables/JSON after validation and classification.
- All secret reads go through the secret-store service and reveal authorization service.
- Other modules receive opaque Vault entry IDs, never native `tblvault` IDs.
- Direct writes to `tblvault` by consuming modules are forbidden.

Future human-secret providers may implement the same interface. OpenBao remains reserved for machine/service/infrastructure secrets and is not a drop-in client-secret backend by default.

## 17. API requirements

API is designed with the domain, not added after UI.

MVP public/partner-safe API supports:
- list safe entry metadata
- list requirements/readiness
- create requirements/access packs in context
- create/send/revoke/resend requests
- inspect request status
- associate/unassociate entries
- request update/rotation
- verify delegated access

Secret reveal is not included in the ordinary public API. A separate privileged service action exists for trusted internal consumers and future MCP, governed by explicit reveal permission, policy, audit, and configuration.

API uses versioning, scoped authentication, authorization, validation, pagination, filtering, idempotency keys for create/send operations, rate limiting, correlation IDs, predictable error envelopes, and signed webhooks. Details are in `API.md`.

## 18. Events and automation

Canonical event namespace uses `vault.<resource>.<action>`.

MVP domain events include:
- `vault.template.created|updated|archived`
- `vault.pack.created|updated|archived`
- `vault.requirement.created|fulfilled|waived|reopened`
- `vault.request.created|sent|opened|partially_completed|completed|expired|revoked|cancelled`
- `vault.entry.created|updated|rotation_required|revoked|archived|purged`
- `vault.entry.associated|unassociated`
- `vault.delegated.awaiting_verification|verified|failed`
- `vault.secret.revealed`

Events are emitted after durable state changes and carry safe metadata only. Internal listeners may be synchronous for transactional Perfex updates; external webhook delivery is asynchronous/retryable through the shared integration runtime when available.

## 19. Cross-module responsibilities

### Perfex Forms
Forms owns ordinary form collection. Vault owns sensitive access fields. Forms may embed/reference a “Secure Vault Collection” block that hands sensitive values directly to Vault without storing them in generic submission JSON. Forms can trigger an Access Pack after creating business objects.

### Domain & Hosting Manager
Domain/Hosting owns domains, hosting accounts, renewals, and provider metadata. Vault owns credentials. Domain/Hosting stores only opaque Vault associations and uses permission-aware Vault services.

### Handoff
Handoff owns project/client handoff orchestration. Vault provides safe access inventory, ownership, revocation review status, and deep links/actions.

### Onboarding
Onboarding owns orchestration. Vault exposes attach-pack/request-access actions, readiness checks, completion conditions, events, and deep links.

### Magic Login
Magic Login/authentication owns login/session issuance. Vault request tokens never create client login sessions. When authenticated completion is desired, Vault uses normal Perfex authentication or an explicit Magic Login contract if installed.

### MCP / Ara
Common AI/MCP layer consumes Vault services/tools. It may list safe metadata, create requests, and check readiness. Secret reveal is a high-risk tool requiring the same permissions/policies/audit as human reveal and must never bypass the common AI authorization layer.

### Chatwoot
Chatwoot integration may display safe request/access status and deep links during support/human handoff. Secrets never enter Chatwoot messages or custom attributes.

### Notifications Inbox
Consumes Vault events when installed and may centralize attention items. Vault still emits native Perfex notifications so it is not a hard dependency.

### Approval Workflow
Optional future integration can require approval for high-risk reveal/export/share actions. Vault exposes approval-requestable operations but does not implement a second approval engine.

### Organisation Self-Service
Optional future integration can delegate client-org Vault permissions and contact management. Vault remains the owner of access policies; organisation module owns org governance UI/orchestration.

### Property Monitor / property extensions / WordPress / WooCommerce / OJS
These modules own their business objects and may associate Vault entries or request Access Packs. They must not store duplicate passwords/API secrets.

### OpenBao
OpenBao owns machine/service/infrastructure secrets. Vault owns human/client-facing access. Integrations must choose the correct boundary rather than copy secrets between stores.

## 20. Onboarding participation

Vault exposes to Perfex Onboarding:
- action: attach Access Pack
- action: create requirements
- action: send request
- check: required access readiness >= threshold
- check: named requirement/template fulfilled
- event: request completed
- event: requirement fulfilled
- deep links to customer/project/request views

Vault does not sequence onboarding steps itself.

## 21. Reporting and observability

MVP reports:
- outstanding requests by age/status
- required access readiness by customer/project
- entries by lifecycle state/template/category
- rotation/expiry queue
- audit search by actor/action/resource/date/customer

Operational telemetry:
- request delivery failures
- cron job results
- webhook delivery status via shared runtime
- API error rates/correlation IDs where infrastructure supports it
- updater history/status

No metric/log field contains secret values.

## 22. Edge cases

- Contact deactivated after request sent: scoped request becomes blocked or revoked according to policy; resend requires a new active recipient.
- Customer has multiple contacts: explicit recipient selection; no email-only identity matching.
- Existing access satisfies a requirement: staff can link existing entry instead of re-requesting.
- Shared credential used by several projects: project closure cannot delete it automatically.
- Request partially completed then expires: completed items remain; outstanding items may be reissued in a new request.
- Delegated invitation never arrives: entry remains awaiting verification and can be failed/re-requested.
- Template changed after request sent: request item uses an immutable template snapshot/schema version so in-flight forms do not mutate unexpectedly.
- Secret storage provider unavailable: no plaintext fallback; operation fails closed and is visible/audited.
- Encryption/decryption failure: fail closed, mark recoverable error, never overwrite ciphertext automatically.
- Duplicate API send/create: idempotency key returns prior result rather than creating duplicate client emails.
- Deleted associated entity: retain association tombstone/safe label where required for audit, or mark orphaned for repair.
- Client attempts cross-customer ID access: always denied before existence is disclosed.

## 23. Non-functional requirements

### Security
- encrypted secrets at rest
- TLS required for public collection/API
- strict authorization on every read/mutation
- CSRF protection for browser mutations
- XSS-safe output and template sanitization
- parameterized database access
- secure token generation/hash storage/rotation/expiry
- no secret logging
- no secret merge tags/webhooks/activity
- no automatic authenticated session from request tokens
- secure response headers for reveal/collection

### Performance
- paginated queries; no fixed 500-row dashboard pattern
- indexes for customer/status/template/request/association/audit lookup
- readiness calculation should avoid N+1 queries
- cron jobs batch work and resume safely

### Reliability
- idempotent cron and webhook behavior
- retryable external delivery
- no plaintext fallback
- explicit failure states

### Maintainability
- service/repository separation from controllers/views
- typed/validated DTO-style payload contracts where practical in Perfex/PHP constraints
- language strings instead of hard-coded UI text
- provider/adaptor boundaries for secret storage and cross-module integration

### Accessibility/responsiveness
- keyboard-accessible controls
- mobile-friendly client collection and portal
- labels/errors tied to fields
- progressive disclosure instead of giant forms

## 24. Acceptance criteria for 2.0 product foundation

A release candidate cannot be called Vault 2.0 unless:
1. Existing 1.4.0 Vault data upgrades without losing secret ciphertext or customer ownership.
2. Current token-to-client-session behavior is removed.
3. Staff can configure/use templates and packs.
4. Staff can create contextual requirements and request exact items from a selected contact.
5. Client can partially complete a multi-item request using a guided mobile-friendly flow.
6. Delegated/invited access can satisfy a requirement without a stored password.
7. Entries appear contextually on customer and project views.
8. Client portal shows requests/provided/shared access without exposing unauthorized secrets.
9. Secret reveal is separate from metadata view and audited.
10. Staff/contact permission matrices are enforced.
11. Native Perfex email templates/notifications/activity are used.
12. API/event contracts exist for safe metadata, requirements, requests, associations, and readiness.
13. Cross-module consumers do not need direct table access.
14. Cron handles reminders/expiry/rotation checks idempotently.
15. Updater follows the hardened checksum/archive/version/migration/backup contract.
16. No GitHub Actions CI is required; release validation/package creation can be run locally/Forgejo-first.
17. Documentation, tests, migration tests, and security checks pass.
