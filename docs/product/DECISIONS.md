# Perfex Vault 2.0 — Architectural Decision Log

Decisions below are binding unless superseded by a later explicit decision.

## ADR-001 — Vault is access management, not a password form
**Decision:** Product centers Access Templates, Requirements, Requests, Entries, Packs, Associations, Policies, and Audit.  
**Rejected:** universal credential type dropdown + generic fields as the product model.  
**Reason:** clients should provide exactly what the business needs; data model should not dictate UX.

## ADR-002 — Deep native Perfex integration
**Decision:** customer/project/contact/client-portal/email/notification/activity/cron/settings integrations are first-class. Global Vault is an oversight console, not the only place work happens.  
**Rejected:** isolated sidebar module with duplicated admin/client tables.

## ADR-003 — Delegated access is first-class
**Decision:** templates can recommend invitations/delegation/confirmation instead of password collection.  
**Rejected:** assuming every access requirement requires a stored secret.

## ADR-004 — Secret view and metadata view are separate permissions
**Decision:** knowing access exists does not imply reveal. Reveal is explicit, POST-based, audited, and loaded on demand.  
**Rejected:** rendering decrypted secrets into initial HTML as password inputs.

## ADR-005 — Request tokens never authenticate the client
**Decision:** public Vault tokens grant only scoped request access. Normal Perfex/Magic Login owns authentication/session creation.  
**Rejected:** current 1.4.0 behavior that directly sets client session variables from a valid Vault token.

## ADR-006 — Specific contact selection
**Decision:** requests target a selected valid contact.  
**Rejected:** always selecting the primary active contact automatically.

## ADR-007 — Multi-item, resumable requests
**Decision:** one request can contain multiple requirements and partial completion.  
**Rejected:** one generic one-time “submit anything” link.

## ADR-008 — Generic associations
**Decision:** entries/requirements link to arbitrary registered Perfex/module entities through generic association contracts.  
**Rejected:** adding a new join table for every module/entity; project-only linking.

## ADR-009 — Preserve existing Vault 1.4.0 data
**Decision:** 2.0 provides an upgrade path. Existing native encrypted data is not discarded.  
**Rejected:** treating Vault as greenfield/uninstalled and requiring reinstall. This differs from other modules where greenfield was explicitly agreed.

## ADR-010 — Native storage provider behind abstraction
**Decision:** MVP preserves Perfex native encrypted vault records through `NativePerfexSecretStore`; other modules only see Vault entry IDs/services.  
**Rejected:** duplicate plaintext/secret columns in sibling modules; direct consumer access to `tblvault`.

## ADR-011 — OpenBao boundary
**Decision:** client/human-facing access belongs in Perfex Vault; machine/service/infrastructure secrets belong in OpenBao.  
**Rejected:** merging the two secret domains or copying secrets between them by default.

## ADR-012 — Forms boundary
**Decision:** Forms collects ordinary structured data. Sensitive access fields route directly to Vault and must not persist in ordinary form submission storage.  
**Rejected:** password/API-secret fields as generic Forms data.

## ADR-013 — Onboarding boundary
**Decision:** Onboarding owns workflow orchestration; Vault exposes actions/checks/events/deep links.  
**Rejected:** independent Vault onboarding engine.

## ADR-014 — Support boundary
**Decision:** Chatwoot remains support communication source of truth. Vault provides safe status/deep links only.  
**Rejected:** using support conversations as a secret channel or rebuilding support inside Vault.

## ADR-015 — AI/MCP boundary
**Decision:** common MCP/Ara layer consumes permission-aware Vault tools/services.  
**Rejected:** hard-coded module-specific AI that bypasses shared authorization or exposes secrets in prompts/logs.

## ADR-016 — Native Perfex email templates
**Decision:** Vault lifecycle emails are registered native Perfex templates with safe merge fields.  
**Rejected:** hard-coded email body strings and secret merge tags.

## ADR-017 — Event/API first architecture
**Decision:** stable internal services, domain events, versioned safe API, idempotency, signed webhook readiness, and audit are designed with MVP.  
**Rejected:** bolting API/integration onto controller/database code later.

## ADR-018 — Hardened Magic Login updater pattern
**Decision:** Vault implements `release_handler.php`, GitHub Release ZIP/checksum, manifest/version/migration/archive/backup verification and update history.  
**Rejected:** replacing published tags/releases or unverified ZIP overwrite.

## ADR-019 — No GitHub Actions CI for Vault
**Decision:** tests/package/release validation run locally and/or Forgejo-first; GitHub Release is a distribution endpoint.  
**Reason:** project-wide development/release policy and GitHub Actions limit conservation.  
**Consequence:** local release tooling must reproduce deterministic validation previously handled by Magic Login GitHub Actions.

## ADR-020 — 2.0.0 target and contiguous migration bridge
**Decision:** redesign is a 2.0.0 product release. Current target is 140 and new target 200; contiguous Perfex migration slots 141–200 are required, with deliberate no-op bridge slots where no schema work exists.  
**Rejected:** silently breaking migration numbering or relabeling major redesign as a minor CRUD patch.

## ADR-021 — No secret in merge fields/webhooks/activity
**Decision:** only safe metadata can leave Vault through these convenience channels.  
**Rejected:** `{vault_password}` or equivalent.

## ADR-022 — Settings location
**Decision:** configuration belongs under Setup → Settings → Vault; global Vault pages remain operational.  
**Rejected:** mixing cleanup/security/updater configuration into the access list.

## ADR-023 — Archived vs purged
**Decision:** archive is reversible lifecycle state; purge destroys secret material through provider while retaining allowed audit metadata.  
**Rejected:** ambiguous “delete credential” behavior.
