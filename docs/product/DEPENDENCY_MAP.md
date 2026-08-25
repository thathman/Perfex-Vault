# Perfex Vault 2.0 — Dependency Map

## Hard dependencies for MVP

```text
Perfex CRM
├─ Customers / Contacts / Staff / Roles
├─ Projects
├─ Email Templates
├─ Notifications / Activity
├─ Cron
├─ Encryption + native vault storage
└─ Module migrations / release_handler mechanism
      ↓
  Perfex Vault 2.0
```

Vault must not install if the minimum supported Perfex version/encryption requirements are not met.

## Optional providers/consumers

```text
Forms ───────────────┐
Domain & Hosting ────┤
Handoff ─────────────┤
Onboarding ──────────┤
Property modules ────┤
OJS/WP/Woo modules ──┤──> Vault service contracts/events
MCP / Ara ───────────┤
Chatwoot ────────────┤
Notifications Inbox ─┤
Approval Workflow ───┤
Org Self-Service ────┘

Magic Login -> optional authentication contract used by Vault
OpenBao     -> separate secret domain; not a Vault dependency
```

## No circular install dependency

- Vault never hard-requires Forms/Handoff/Onboarding/Domain Manager/MCP.
- Those modules may detect Vault and enable their integration.
- If a sibling wants secure client credentials, it should declare Vault as an optional/recommended integration or a business-level dependency for that feature, not query tables.
- Vault emits events even if there are no listeners.

## Required for MVP vs optional integration

### Required
- Perfex core
- Native secret storage provider
- Customer/contact/project contextual UI
- Portal
- API/event service layer
- updater/release architecture

### Integration available when sibling exists
- Forms secure collection block/workflow
- Domain/Hosting credential association
- Handoff access review
- Onboarding actions/checks
- Magic Login authenticated deep-link
- MCP/Ara tools
- Chatwoot safe context
- Notifications Inbox attention items

## Provider/consumer summary

Vault is provider of:
- access readiness
- safe access inventory
- requirement lifecycle
- request lifecycle
- generic association
- delegated-access verification state
- permission-aware reveal service
- audit metadata

Vault consumes:
- identity/customer/project context from Perfex
- authentication/session from Perfex/Magic Login
- orchestration commands from Onboarding/Forms/Handoff
- shared integration runtime for reliable webhooks when available

## Boundary tests

A dependency is considered correctly implemented only if:
- removing an optional module does not break Vault bootstrap;
- no integration requires the sibling's table schema;
- cross-module IDs are validated through registered resolvers/contracts;
- secret material never crosses an integration boundary unless the consumer explicitly invokes the privileged reveal service and is authorized;
- integration failure is visible and retryable where asynchronous.
