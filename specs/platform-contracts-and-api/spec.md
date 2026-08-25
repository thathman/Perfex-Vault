# Feature Spec — Platform Contracts, API, Events, and Cross-Module Integration

## Purpose

Turn Vault into the reusable secure-access platform capability for the Perfex ecosystem without circular module dependencies or direct table access.

## Internal service contracts

### `VaultRequirementService`
- create requirement(s)
- create from Access Pack
- list by context
- readiness
- fulfill/link existing
- waive/reopen

### `VaultRequestService`
- create draft
- send/resend/revoke/cancel
- get safe status
- request update

### `VaultEntryService`
- create/update safe metadata
- list safe metadata by customer/context
- associate/unassociate
- lifecycle operations

### `VaultRevealService`
High-risk. Reveal only after authorization/policy/audit. Never called by other modules through repositories.

### `VaultEntityRegistry`
Optional modules register resolvers for `namespace/type` to validate customer ownership and produce safe labels/deep links.

## Events
Use canonical names from PRODUCT_SPEC. Payload contains:
- event ID
- type/version
- occurred_at
- customer ID
- resource public ID/type
- safe status/context
- actor/source/correlation ID

No secrets.

## API
See `docs/product/API.md`. REST controllers are adapters over services, not duplicate business logic.

## Forms contract
A Forms secure block passes validated field stream directly to Vault collection service and receives entry/request result IDs. Generic form persistence receives only safe status/reference data.

## Domain/Hosting contract
Domain/Hosting stores associations/opaque entry IDs only. Reveal requires caller to invoke Vault reveal service with effective actor context.

## Handoff contract
Vault returns safe inventory: template/label/ownership/status/associations/review recommendation. Handoff never receives secret by default.

## Onboarding contract
Actions/checks/events are idempotent and context-scoped. Onboarding owns sequence.

## MCP/Ara contract
Expose tools through common MCP registration:
- `vault.list_access`
- `vault.get_readiness`
- `vault.create_access_request`
- `vault.request_access_update`
- `vault.associate_access`
- future `vault.reveal_secret` only if high-risk tool policy exists

Tool responses redact secrets and use safe IDs.

## Chatwoot contract
Safe status/deep link only; no secret payload/custom attribute.

## Failure behavior
- synchronous authorization/validation failures return typed errors;
- optional consumer unavailable does not roll back completed Vault core state unless it is part of the same required transaction;
- asynchronous delivery uses shared retry/dead-letter/replay runtime;
- integration errors visible with correlation IDs.

## Acceptance
- sibling module can integrate using services/events without table knowledge;
- uninstall/absence of optional consumer does not break Vault;
- no event/webhook/API list payload contains secret fields;
- idempotent workflow calls avoid duplicate emails/requirements.
