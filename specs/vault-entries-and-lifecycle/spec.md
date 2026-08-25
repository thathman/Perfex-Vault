# Feature Spec — Vault Entries, Reveal, and Lifecycle

## Purpose

Provide durable access records whose metadata is easy to understand while secret material remains separately controlled, versioned, audited, and reusable across contexts.

## Entry detail UX

Example structure:
- template/icon/name/status
- ownership (client/agency/shared)
- safe identity fields (URL/account/host according to template)
- masked secret rows with Reveal/Copy controls where authorized
- associations (projects/domains/etc.)
- last verified/updated/rotation/expiry
- creator/source
- safe notes
- recent audit summary
- actions: request update, edit safe metadata, verify, associate, archive/revoke/purge according to permissions

The initial HTML contains no decrypted secret value.

## Reveal flow

1. Browser sends POST with CSRF, entry/field selection, optional reason.
2. `VaultRevealService` resolves actor/resource/customer/policy/capability.
3. Audit precondition/correlation prepared.
4. Secret provider read occurs only after authorization.
5. Successful reveal event recorded with safe field names, not values.
6. Response returns selected secret values only with no-store/no-cache headers.
7. UI holds value only in memory/DOM as required and provides hide/clear behavior.

Copy button may emit `vault.secret.copy_requested` after user action, but it is best-effort telemetry, not proof of clipboard access.

## Lifecycle

### Update/rotation
New secret -> new version -> current pointer changes transactionally -> old version becomes superseded. Policy determines whether old ciphertext is retained encrypted, immediately purged, or retained for a controlled period. Ordinary reveal never exposes superseded versions by default.

### Revoke
Marks access invalid and may revoke provider reference where possible. Does not silently delete audit/context.

### Archive
Removes from active operations while retaining encrypted data unless policy says otherwise.

### Purge
Destroys secret material through provider and marks version/entry purged; safe audit metadata remains. Requires high-risk permission, confirmation, and audit.

## Associations
Entry can be used by multiple registered entities. Unlinking one does not change entry if others still depend on it.

## Ownership
- `client`: client owns external account/access.
- `agency`: agency-created/managed on client's behalf.
- `shared`: shared governance.

Ownership influences handoff review and client display, not automatic reveal permission.

## Secret-free entries
Invitation/delegated access may create an active entry with safe metadata and no secret reference. Services must not assume every entry has a password.

## Acceptance
- metadata-only user sees entry existence/status but cannot trigger provider read;
- secret absent from list/detail initial payload;
- reveal generates audit;
- shared entry survives unlinking one project;
- rotate does not duplicate old secret into metadata;
- delegated entry operates without `native_vault_id`.
