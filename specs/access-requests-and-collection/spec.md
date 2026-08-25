# Feature Spec — Access Requests and Guided Collection

## Purpose

Replace the current generic one-time collection link with a contextual, secure, resumable workflow that asks a selected client contact for exact access requirements.

## Request creation wizard

Step 1 — Context: customer and optional project/registered entity.  
Step 2 — Requirements: existing missing requirements, Access Pack, or individual templates.  
Step 3 — Recipient: explicit active contact; show contact Vault permission/status.  
Step 4 — Security/expiry: scoped-token/authenticated/verification-required options permitted by policy/template.  
Step 5 — Message/preview: show exact client checklist and email preview.  
Step 6 — Send.

## Token model

- generate at least 256 bits of cryptographically secure random material;
- store SHA-256 hash only;
- token represents one request and its customer/contact boundary;
- resend rotates token and invalidates old token;
- request can be revisited until completed/expired/revoked/cancelled;
- token must not create any Perfex client session;
- terminal requests clear/disable usable token state;
- rate-limit opening/submission and do not reveal cross-tenant existence.

## Public scoped actor

Controller resolves token into a scoped actor containing only request/customer/contact IDs and allowed request-item operations. It cannot invoke general client portal controllers or reveal existing entry secrets.

## Collection UI

Header:
- Perfex/company branding
- customer/project/context label
- plain-language reason for request
- expiry/security note
- progress

Checklist cards show each requested access item and state. Selecting an item renders the immutable template snapshot.

Acquisition method picker appears only when a template allows more than one appropriate method.

### Credential/token method
Only template-defined fields. Secret values are submitted directly to secret pipeline and never echoed back after errors.

### Invitation/delegated method
Show exact target account/instructions. Client confirms invitation; item becomes awaiting verification. No external account password requested.

### Instruction confirmation
Use for steps like “add this collaborator/user” and capture safe confirmation metadata only.

## Partial completion
- each completed item commits independently in a transaction;
- request status derives from items;
- client can return later for outstanding items;
- completed secret values are never redisplayed on the request page;
- reminder includes outstanding items only;
- expiry leaves already-created entries intact;
- reissue creates a new request for outstanding requirements or rotates/resends according to policy; never reopens completed secret fields unnecessarily.

## Update flow
An entry update request creates a requirement/request item linked to the existing entry. Collection shows safe entry identity and reason, not the old secret. Successful submission creates a new entry version and fulfills requirement.

## CSRF/browser security
- authenticated browser mutations use Perfex CSRF;
- public scoped collection uses an intentional CSRF mechanism bound to the scoped request session/token, not raw GET mutation;
- `Referrer-Policy`/headers minimize token leakage;
- no third-party assets that leak request URL/token;
- no secret in query string or client-side telemetry;
- XSS output encoding/sanitized instructions.

## Emails
Native Perfex template sends safe context and request URL/button. The URL is a bearer secret; email never includes credential values.

## Events
`vault.request.created|sent|opened|partially_completed|completed|expired|revoked|cancelled`
plus request item/delegated events.

## Acceptance
- current direct session-setting behavior is gone;
- exact selected contact receives request;
- three-item request can complete one item, close browser, return, and complete remaining items;
- resend invalidates old URL;
- delegated item completes with no password storage;
- completed item secret never appears in collection HTML later;
- audit/activity/notifications contain safe status only.
