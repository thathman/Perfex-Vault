# Perfex Vault 2.0 — API Contract

This document defines the planned contract. It is not yet an OpenAPI file.

## Principles

- Versioned under `/api/v1/vault` or the shared Perfex API namespace adopted by the ecosystem.
- Authentication uses the common Perfex API mechanism; Vault does not invent a parallel token platform.
- OAuth/API-key/session implementation is outside this module, but Vault enforces scopes and resource authorization.
- All resources use opaque public IDs externally.
- Ordinary APIs expose safe metadata only.
- Secret reveal is a separate privileged internal/service action and is disabled from ordinary public API by default.
- Mutating create/send operations support `Idempotency-Key`.
- Responses include/request a correlation ID.

## Scopes

- `vault.read`
- `vault.requirements.read`
- `vault.requirements.write`
- `vault.requests.read`
- `vault.requests.write`
- `vault.entries.read`
- `vault.entries.write`
- `vault.associations.write`
- `vault.delegated.verify`
- `vault.audit.read`
- `vault.secrets.reveal` — privileged; internal/trusted only unless explicitly enabled
- `vault.admin` — template/pack/config API where enabled

Staff capability and resource policy checks still apply where API identity maps to a staff user.

## Common response envelope

```json
{
  "data": {},
  "meta": {
    "request_id": "corr_..."
  }
}
```

Error:

```json
{
  "error": {
    "code": "VAULT_FORBIDDEN",
    "message": "The requested operation is not allowed.",
    "details": {}
  },
  "meta": {"request_id": "corr_..."}
}
```

Validation errors use field-level safe details but never echo secret values.

## Pagination/filtering

List endpoints accept:
- `page`, `per_page` with enforced maximum
- `sort`
- allowed filters such as `customer_id`, `status`, `template`, `entity_type`, `entity_id`, `created_after`, `created_before`

Cursor pagination may replace page pagination later without changing resource semantics.

## Safe entry resources

### GET `/entries`
Returns safe metadata only.

### GET `/entries/{entry_id}`
Returns safe metadata, associations, lifecycle data, and whether the caller *may request reveal*; not the secret.

### POST `/entries`
Create an entry for authorized staff/integration. Secret-bearing payload fields are separated under a `secret_input` object processed directly by the service and never persisted in request logs.

### POST `/entries/{entry_id}/request-update`
Creates a contextual update requirement/request.

### POST `/entries/{entry_id}/archive`
Archive entry.

### POST `/entries/{entry_id}/associations`
Create association.

### DELETE `/entries/{entry_id}/associations/{association_id}`
Soft-unlink.

## Privileged reveal service

Preferred internal service call:

`VaultRevealService::reveal(entryId, actorContext, fieldSelection, reason)`

If an HTTP endpoint is ever enabled:

### POST `/entries/{entry_id}/reveal`
Requires `vault.secrets.reveal`, staff `vault_reveal_secret`, policy approval, audit, no-store headers, and rate limiting. It must never be callable by generic integration credentials by default.

## Requirements/readiness

### GET `/requirements`
### POST `/requirements`
### POST `/requirements/from-pack`
### POST `/requirements/{id}/waive`
### POST `/requirements/{id}/reopen`
### GET `/readiness?entity_type=project&entity_id=...`

Example safe readiness:

```json
{
  "required": 5,
  "fulfilled": 3,
  "pending": 1,
  "missing": 1,
  "percent": 60,
  "ready": false
}
```

## Requests

### POST `/requests`
Create draft from requirement IDs.

### POST `/requests/{id}/send`
Send/activate token and native email. Idempotency required.

### POST `/requests/{id}/resend`
Rotate public token and resend.

### POST `/requests/{id}/revoke`
### POST `/requests/{id}/cancel`
### GET `/requests/{id}`
### GET `/requests/{id}/items`

The public collection controller is not the same as the authenticated API.

## Templates/packs

Admin-scoped:
- `GET /templates`
- `POST /templates`
- `POST /templates/import`
- `GET /templates/{id}/export`
- `GET /packs`
- `POST /packs`
- `POST /packs/import`
- `GET /packs/{id}/export`

Import payloads include schema version and checksum; imports validate secret classification and reject unknown executable code/content.

## Delegated access

### POST `/request-items/{id}/confirm-invite`
Client/public scoped flow confirms invite sent; safe response only.

### POST `/request-items/{id}/verify`
Staff/integration with `vault.delegated.verify` marks successful/failed verification and creates/updates non-secret entry.

## Webhook events

Signed webhook payloads mirror safe domain events:
- `vault.request.sent`
- `vault.request.completed`
- `vault.requirement.fulfilled`
- `vault.entry.created`
- `vault.entry.updated`
- `vault.entry.rotation_required`
- `vault.entry.revoked`
- `vault.entry.associated`
- `vault.delegated.awaiting_verification`
- `vault.delegated.verified`

`vault.secret.revealed` may be emitted only to explicitly configured security webhook consumers and contains metadata, never secret values.

## Webhook security

Use the shared integration runtime where available:
- HMAC signature with timestamp
- replay window
- delivery ID/idempotency
- exponential backoff
- retry cap/dead-letter visibility
- replay tooling
- per-endpoint logs

Vault must not implement a bespoke unreliable webhook queue if a shared platform capability exists.

## Rate limiting

At minimum consider separate buckets for:
- public request token page/open/submit
- API request create/send/resend
- reveal operations
- verification operations

Rate limit errors return `429` / `VAULT_RATE_LIMITED` without leaking whether a cross-tenant resource exists.

## Idempotency

For request creation/send and integration-triggered requirement creation:
- client supplies `Idempotency-Key`
- key is scoped to authenticated principal + operation + customer
- repeated identical payload returns original result
- conflicting payload under same key returns `VAULT_IDEMPOTENCY_CONFLICT`

## Audit

Every mutating API call records actor/scopes/correlation ID. Sensitive read/reveal is also audited. Do not log request bodies containing secret input.
