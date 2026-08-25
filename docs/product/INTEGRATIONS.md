# Perfex Vault 2.0 — Integrations

## Dependency classification

- **Hard**: Perfex core only.
- **Optional**: all sibling Perfex modules. Vault exposes contracts so they can integrate when installed.
- **Forbidden direct dependency**: no sibling module may require direct Vault table access.

## Dependency matrix

| System/module | Owns | Vault consumes | Consumer of Vault | Mode | MVP? |
|---|---|---|---|---|---|
| Perfex Customers/Contacts | identity/org data | IDs, names, active/auth state | customer/contact Vault UI | synchronous core | yes |
| Perfex Projects | project data | project ID/customer/context | readiness/access tab | synchronous core | yes |
| Perfex email/notifications/activity | delivery/history | platform services | Vault lifecycle messages | sync enqueue/platform | yes |
| Perfex cron | scheduler | cron hooks | expiry/reminders/lifecycle | async scheduled | yes |
| Magic Login | authentication/session issuance | optional authenticated flow contract | none | synchronous redirect/service | optional |
| Forms | ordinary structured collection | workflow trigger/context | secure Vault block/result IDs | sync service + events | optional |
| Domain & Hosting Manager | domain/hosting assets | entity IDs/labels | credentials/readiness | sync service/events | optional |
| Handoff | handoff workflow | project/customer context | access inventory/review | sync service/events | optional |
| Onboarding | orchestration | requested pack/actions | readiness/events | sync actions + async events | optional |
| MCP / Ara | AI orchestration | safe tools/service contracts | metadata/request/readiness/reveal if explicitly authorized | service/tool | future-integrated |
| Chatwoot Bridge | support communication | safe context/deep links | request/access status | async/sync safe | optional |
| Notifications Inbox | attention aggregation | events | attention items | async events | optional |
| Approval Workflow | approvals | approval status | high-risk action gate | async/sync | future |
| Organisation Self-Service | org governance | contact/org permissions | delegated client management | sync/events | future |
| Property Monitor/extensions | property state | entity context | associated access/readiness | sync/events | optional |
| OJS/WordPress/WooCommerce integrations | service/property data | entity context | associated access/request packs | sync/events | optional |
| OpenBao | machine/service secrets | none for client secrets | none by default | boundary only | yes boundary |

## Contract detail

### 1. Perfex core Customers/Contacts
1. **Owner:** Perfex core.
2. **Consumer:** Vault.
3. **Mode:** synchronous.
4. **Contract:** durable `customer_id`, `contact_id`; service methods validate relationship/active status.
5. **Vault events:** request/access lifecycle may reference safe customer/contact IDs.
6. **Consumed events:** native customer/contact lifecycle hooks where available.
7. **Permissions:** staff/customer boundary + contact Vault permissions.
8. **Failure:** block operation if identity no longer valid; never remap by email alone.
9. **Audit:** recipient/customer changes recorded.
10. **UI:** Customer Vault tab, contact permission UI, client portal.

### 2. Projects
1. Owner: Perfex.
2. Vault consumes project/customer context.
3. Synchronous service and hooks.
4. Generic association `perfex/project/{id}`; readiness query.
5. Vault emits requirement/request/entry association events.
6. Vault may consume project created/closed/deleted hooks.
7. Project staff still need Vault permissions; project access alone does not reveal secrets.
8. Missing/deleted project marks association orphaned/removed; shared entry remains.
9. Association/review actions audited.
10. Project Access/Vault tab and close/handoff prompts.

### 3. Magic Login
1. Owner: authentication/session creation.
2. Vault consumes optional deep-link/session contract.
3. Synchronous.
4. Contract: “authenticate contact then return to safe Vault request/portal URL.”
5. Vault emits no auth events on Magic Login's behalf.
6. May consume successful authentication callback/deep return.
7. Contact must match request customer/recipient policy.
8. If absent/fails, use normal Perfex login or scoped token according to request security mode.
9. Auth use logged by Magic Login; Vault logs request access source without duplicating secrets.
10. Collection/portal deep links.

### 4. Forms
1. Owner: generic form/submission workflow.
2. Vault consumes business context and secure collection handoff.
3. Synchronous handoff + events.
4. Forms passes customer/contact/project/context + Vault template/pack IDs; sensitive values are streamed directly to Vault service and excluded from ordinary form submission storage.
5. Vault emits requirement/request completion; Forms may emit form completed/object created.
6. Vault may consume a workflow trigger to create an Access Pack/request.
7. Both Forms workflow permission and Vault create/request permission.
8. If Vault unavailable, secure field fails closed; form may save non-sensitive fields only if configured, with clear incomplete status.
9. Correlation ID joins Forms and Vault audit.
10. Forms builder “Secure Vault Collection” block + workflow action.

### 5. Domain & Hosting Manager
1. Owner: domain, hosting, renewal/provider business data.
2. Vault consumes generic entity identity.
3. Synchronous for metadata/reveal; events for readiness changes.
4. Store opaque Vault entry IDs/associations only; no password columns.
5. Vault emits associated/updated/revoked.
6. Vault consumes domain/hosting lifecycle hooks for context cleanup/review.
7. Domain module user must also satisfy Vault permission to reveal.
8. Vault unavailable => show access unavailable, never fallback to local plaintext.
9. Reveal/association audited by Vault with source module.
10. Domain/hosting detail “Access” section and request action.

### 6. Handoff
1. Owner: handoff process/checklist/acceptance.
2. Vault owns access inventory/status/revocation operations.
3. Synchronous inventory + events.
4. `listAccessForContext`, `readiness`, `requestReview`, deep links.
5. Vault emits revoked/archived/updated.
6. Vault may consume handoff started/completed to create review requirement, not auto-delete.
7. Handoff users need Vault view/manage permissions for actions.
8. Vault failure blocks access-review completion but not unrelated handoff data; visible blocker.
9. All review actions audited.
10. Handoff Access & Credentials section.

### 7. Onboarding
1. Owner: workflow orchestration.
2. Vault owns access requirements/requests.
3. Synchronous actions, asynchronous completion events.
4. Actions/checks listed in PRODUCT_SPEC.
5. Vault emits request/requirement events.
6. Consumes onboarding action calls only.
7. Onboarding executor uses caller/system permissions with customer scope.
8. Failed Vault action marks onboarding step blocked/retryable; no duplicate requests via idempotency.
9. Correlation audit.
10. Onboarding step cards/deep links.

### 8. MCP / Ara
1. Owner: common AI tool orchestration and human interaction.
2. Vault owns data/actions.
3. Service/tool calls.
4. Safe tools: list metadata, readiness, create request, request update, associate. Reveal tool separately high-risk.
5. Vault emits domain events; AI may subscribe via common layer.
6. No AI-specific bypass events.
7. Effective user/service permission + Vault policy; reveal can require step-up/approval in future.
8. Deny safely; never include secret in error/context traces.
9. AI tool calls audited with correlation/source.
10. Common AI UI; Vault may expose deep links, not embed separate AI.

### 9. Chatwoot
1. Owner: support conversations/human handoff.
2. Vault provides safe context only.
3. Safe synchronous lookup/event-triggered message where configured.
4. Status, counts, request deep link; no secret fields.
5. Vault completion events may produce optional safe Chatwoot note.
6. Chatwoot can trigger a Vault request through authorized Perfex service if product workflow permits.
7. Staff/integration scopes.
8. Chatwoot failure never blocks Vault completion; integration log/retry.
9. Message attempt correlation; no secret logging.
10. Support sidebar/context panel.

### 10. Notifications Inbox
Optional consumer of Vault attention events. Vault does not require it; native Perfex notifications remain baseline.

### 11. Approval Workflow
Future: approval gate wraps high-risk operations by operation ID. Vault remains authoritative for final authorization/audit.

### 12. Organisation Self-Service
Future: organisation-admin can manage contact Vault permissions through an explicit contract. Email matching alone is not enough.

### 13. OpenBao boundary
Machine/service/infrastructure credentials remain in OpenBao. Vault must not copy them merely for convenience. If a human workflow needs a machine-secret reference, store an opaque reference/status, not the secret.

## Cross-module failure rule

Optional integration failure must not corrupt Vault domain state. Prefer transactional local changes then event/outbox-style external work. If a downstream module is unavailable, Vault records integration status and offers retry where the shared runtime supports it.
