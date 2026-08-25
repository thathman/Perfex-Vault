# Perfex Vault 2.0 — Cross-Module Review

## Does another module already own this responsibility?
- Authentication/session: Perfex/Magic Login — Vault does not own it.
- Generic forms: Forms — Vault only handles secure access collection.
- Onboarding orchestration: Onboarding — Vault exposes actions/checks.
- Support conversation: Chatwoot — Vault exposes safe context.
- Domain/hosting asset lifecycle: Domain & Hosting Manager — Vault owns only access.
- Handoff process: Handoff — Vault provides access review/inventory.
- Machine secrets: OpenBao — Vault does not own them.

## Could this become a reusable platform capability?
Yes: generic associations, readiness, access requirements, audited reveal service, domain events, safe API, secure collection block contract.

## Does this duplicate Forms?
No. Vault's renderer is template-specific secure access collection, not an arbitrary form builder. Forms may embed/trigger Vault but must not store secrets.

## Does this duplicate Vault?
N/A; this module is the Vault owner. Sibling modules must stop duplicating credentials.

## Does this duplicate Onboarding?
No. Vault does not sequence onboarding. It exposes attach-pack/send-request/readiness capabilities.

## Does this duplicate Chatwoot?
No. Vault does not become a conversation/ticket system.

## Should features emit events instead of tight coupling?
Yes. Requirement/request/entry/association lifecycle events are mandatory. Optional modules subscribe/use contracts.

## Should AI/MCP consume through service contracts?
Yes. No direct DB or AI-specific secret bypass.

## API needed by other modules?
Yes. Safe metadata/readiness/request/association APIs and internal privileged reveal service.

## Client portal surface?
Yes. Requests, attention, provided/shared access, progress, updates.

## Meaningful Perfex entity placement
- Customers: primary Vault context.
- Contacts: recipients and permissions.
- Projects: access readiness and associations.
- Tasks: future deep links/status only.
- Contracts/proposals/invoices: safe readiness metadata only when a concrete workflow requires it; no gratuitous tabs.
- Properties/domain/hosting: generic association through owning modules.

## Merge fields?
Yes, safe request/status metadata only. Never secrets.

## Notifications/email templates?
Yes, native Perfex lifecycle templates and notifications.

## Cron jobs?
Yes, reminders, expiry, rotation checks, retention, optional update check.

## Webhooks?
Yes, safe signed domain events through shared integration runtime.

## Audit trail?
Mandatory for sensitive reads and all important lifecycle/security changes.
