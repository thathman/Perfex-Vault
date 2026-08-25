# Perfex Vault — Roadmap

## Committed product direction

### 1.4.x — Legacy/proof-of-concept line
- Current repository baseline is 1.4.0.
- Preserve existing encrypted Vault data and security fixes required to make a safe 2.0 migration possible.
- Do not expand the rejected generic collection/table architecture on this line.
- Do not advertise 2.0 capabilities as implemented until they ship.

### 2.0.0 — Production foundation / MVP
- domain/service architecture
- templates and packs
- requirements/readiness
- multi-item guided requests/partial completion
- delegated access method
- entries/version metadata/native secret provider
- granular permissions/reveal/audit
- customer/project/client portal integration
- Perfex email templates/notifications/activity/cron
- safe API/events/generic associations
- cross-module extension contracts
- 1.4.0 data migration
- hardened updater/release path

### 2.0.x — Stabilization
- performance/index tuning
- template library refinement
- additional safe reports/filters/saved views
- provider-specific help/instruction content
- integration hardening with Forms/Domain & Hosting/Handoff/Onboarding as those modules land
- accessibility/mobile refinements

### 2.1 — Secure outbound sharing and richer lifecycle
- Vault Share one-time/expiring links
- recipient verification options
- share audit/view expiry
- advanced rotation policies/recertification queues
- optional approval hook for reveal/export/share
- richer client organisation permission delegation

### 2.2 — Ecosystem automation
- deeper Onboarding recipes
- Handoff automated access review packs
- service/project template → Access Pack mapping
- Notifications Inbox integration
- Chatwoot safe request status/action cards
- richer webhook/event automation catalog

### 2.x — MCP/Ara and advanced operations
- common MCP tools for safe inventory/readiness/request actions
- high-risk reveal tool only through common policy/approval architecture
- AI suggestions for missing access based on project/service context, with human confirmation
- access anomaly/risk indicators from metadata/audit, not secret inspection

## Future exploratory opportunities

- External human-secret storage adapters such as enterprise password managers, if there is a clear demand and security model.
- Provider-specific access verification APIs.
- Client access recertification campaigns.
- Secure import/export migration tooling.
- Organisation-wide access governance dashboards.
- Template marketplace/pack exchange format.

## Explicitly outside roadmap unless product boundary changes

- replacing OpenBao for machine/service secrets
- becoming a support desk
- becoming a generic form builder
- owning authentication/session issuance
- secret-bearing merge fields or generic webhook payloads
