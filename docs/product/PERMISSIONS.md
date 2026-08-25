# Perfex Vault 2.0 — Permissions

## Staff capabilities

| Capability | View metadata | Create | Edit | Delete/archive | Reveal secret | Requests | Templates/Packs | Policies | Audit | Export | Configure/API |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| `vault_view` | yes | no | no | no | no | status only | no | no | no | no | no |
| `vault_create` | yes | yes | no | no | no | create draft | no | no | no | no | no |
| `vault_edit` | yes | yes | yes | no | no | edit draft/update | no | no | no | no | no |
| `vault_delete` | yes | no | no | archive/purge per policy | no | cancel where allowed | no | no | no | no | no |
| `vault_manage_requests` | yes | no | no | no | no | send/resend/revoke/remind/waive where allowed | no | no | request audit | no | no |
| `vault_reveal_secret` | yes | no | no | no | yes subject to policy | no | no | no | reveal audit | no | no |
| `vault_manage_templates` | safe | no | no | no | no | no | yes | no | template audit | import/export templates only | no |
| `vault_manage_packs` | safe | no | no | no | no | no | packs yes | no | pack audit | import/export packs only | no |
| `vault_manage_policies` | safe | no | no | no | no | no | no | yes | policy audit | no | no |
| `vault_audit_view` | safe | no | no | no | never via audit | no | no | no | yes | safe audit export if export granted | no |
| `vault_export` | safe | no | no | no | only if export format/policy explicitly includes secret and reveal also granted | no | template/pack exports | no | yes | yes | no |
| `vault_configure` | safe | no | no | no | no | defaults | defaults | defaults | update audit | no | settings/updater |
| `vault_api` | scope dependent | scope dependent | scope dependent | scope dependent | not sufficient alone | scope dependent | no by default | no | API audit | no by default | API access gate |

Admins are not automatically exempt from secret audit. Whether admin implies reveal should follow Perfex admin semantics plus Vault policy; reveal actions are always audited.

## Recommended default roles

### Account/project manager
`view`, `create`, `edit`, `manage_requests`; no reveal by default.

### Technical staff
`view`, `create`, `edit`, `manage_requests`, `reveal_secret`; audit view optional.

### Security/admin
All capabilities including configure/policy/audit/export as explicitly assigned.

## Client contact permissions

Stored customer-scoped:
- `vault_client_view_requests`
- `vault_client_respond_requests`
- `vault_client_view_provided_access`
- `vault_client_update_provided_access`
- `vault_client_view_shared_access`
- `vault_client_reveal_shared_secret`
- `vault_client_manage_org_access` (future / Organisation Self-Service)

A contact never receives staff permissions.

## Scoped public request actor

A valid request token grants only:
- view safe request context
- view request items assigned to that request
- submit/modify in-progress response for those request items
- finalize request items

It does not grant:
- Perfex client session
- access to other Vault entries
- generic client portal access
- ability to reveal existing secrets
- ability to alter request recipient/customer/context

## Resource authorization rules

1. Every entry/request/requirement has a `customer_id` tenant boundary.
2. Associated project/entity must belong to the same customer unless an explicit cross-customer system association type is approved (none in MVP).
3. Contact permissions are checked only after confirming the contact belongs to the resource customer.
4. Staff capability is necessary but not always sufficient; entry policy may further restrict reveal/export.
5. Secret reveal endpoint performs authorization immediately before provider read.
6. Audit rows are never a route to secret values.
7. Public IDs may prevent enumeration, but authorization does not rely on unguessability.

## High-risk actions

High-risk:
- reveal
- secret export
- purge
- policy change granting reveal
- provider change
- outbound secure share (future)

They require POST/DELETE, CSRF/browser protection, explicit capability, audit, and optional step-up/approval hooks.

## Current 1.4.0 gap

The existing module registers only `view` and `create` capabilities while controller paths check/use delete-like and share/revoke behavior under `create`. This is replaced by the explicit matrix above.
