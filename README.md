# Perfex Vault

Perfex Vault is a Perfex CRM module for securely collecting and managing client-facing access information. The current repository contains a **1.4.0 proof-of-concept** that writes encrypted credentials into Perfex's native Vault. A **2.0.0 redesign is planned** to turn Vault into the secure access-management layer used across Customers, Contacts, Projects, the client portal, and the wider Perfex module ecosystem.

> **Development status:** 2.0.0 is specified but not yet implemented. Do not treat planned capabilities below as available in the current 1.4.0 code.

## Current implementation — 1.4.0

Implemented today:

- Perfex module registration and basic `view`/`create` staff capabilities
- encrypted secret storage through Perfex's native Vault table
- one-time hashed credential-request links
- client portal Vault page
- basic client-to-staff credential submission
- tags and project links
- three native Perfex email templates
- a basic audit-log table

The 1.4.0 UI and request model are proof-of-concept architecture. The product specification intentionally replaces the generic credential form, database-shaped management tables, public-token session mutation, project-only association model, and initial-page secret rendering.

## Planned 2.0.0 architecture

The 2.0 product is organized around:

- **Access Templates** — versioned definitions for how a kind of access is collected and displayed
- **Access Packs** — reusable bundles of required access
- **Requirements** — the access a customer/project/entity needs
- **Requests** — scoped, resumable workflows sent to a specific contact
- **Entries and Versions** — lifecycle-managed access records with audited secret storage
- **Associations** — generic links to Projects, domains, hosting accounts, properties, and future modules
- **Policies and Permissions** — separate metadata visibility from secret reveal
- **Audit Events** — immutable security-relevant history without logging secret values

Vault 2.0 will integrate natively with Perfex Customers, Contacts, Projects, email templates, notifications, activity, cron, settings, and the client portal. Optional module integrations use services/events rather than direct table coupling.

## Security boundaries

- Client/human-facing credentials belong in Perfex Vault.
- Machine/service/infrastructure secrets belong in OpenBao.
- Secrets must never be exposed through merge fields, generic webhooks, activity logs, notifications, or ordinary list APIs.
- A request token authorizes only the scoped collection workflow; it must never create a Perfex login session.
- Secret reveal is a separate, permission-gated, audited operation and is never pre-rendered into initial HTML.

## Requirements

The current module header declares Perfex CRM **3.0.*** or later. The exact supported 2.0 compatibility matrix must be verified against the local Perfex staging installation before release.

Hard dependency for the 2.0 MVP: **Perfex CRM core only**. Other Perfex modules are optional integrations and must not create circular install dependencies.

## Installation — current 1.4.0 code

1. Place the `vault/` directory in the Perfex `modules/` directory.
2. In Perfex, open **Setup → Modules**.
3. Activate **Vault**.
4. Review staff permissions before allowing access.

The existing repository is not yet a production-ready 2.0 release package and currently has no published GitHub Release.

## Product and implementation documentation

Start with [`docs/product/SPEC_INDEX.md`](docs/product/SPEC_INDEX.md). Key documents include:

- [`PRODUCT_SPEC.md`](docs/product/PRODUCT_SPEC.md) — complete product contract
- [`MVP.md`](docs/product/MVP.md) — production-worthy 2.0 MVP
- [`ARCHITECTURE.md`](docs/product/ARCHITECTURE.md) — boundaries and service architecture
- [`DATA_MODEL.md`](docs/product/DATA_MODEL.md) — proposed tables and lifecycle model
- [`INTEGRATIONS.md`](docs/product/INTEGRATIONS.md) — Perfex ecosystem relationships
- [`API.md`](docs/product/API.md) — internal/public API and event contracts
- [`PERMISSIONS.md`](docs/product/PERMISSIONS.md) — staff/contact authorization model
- [`BUILD_PHASES.md`](docs/product/BUILD_PHASES.md) — implementation sequence
- [`IMPLEMENTATION_TASKS.md`](docs/product/IMPLEMENTATION_TASKS.md) — first execution-ready tasks
- [`TEST_PLAN.md`](docs/product/TEST_PLAN.md) — local/staging validation plan
- [`GAP_ANALYSIS.md`](docs/product/GAP_ANALYSIS.md) — current 1.4.0 vs target 2.0
- [`DECISIONS.md`](docs/product/DECISIONS.md) — settled decisions that future coding sessions must preserve

Substantial feature contracts live under [`specs/`](specs/).

## Release direction

Vault will use the hardened updater pattern established by Perfex Magic Login: Perfex `release_handler.php`, semantic versions, GitHub Release ZIP + SHA-256 checksum, archive and version validation, migration preflight, backups, and update history. Release validation is performed locally/Forgejo-first rather than through GitHub Actions. Published tags/releases are immutable.

## Development

The next implementation milestone is **Phase 0 — Foundation / cleanup** in [`BUILD_PHASES.md`](docs/product/BUILD_PHASES.md). Production code should not be redesigned outside the product and feature contracts without first recording the decision in [`DECISIONS.md`](docs/product/DECISIONS.md).

## License

See [`LICENSE`](LICENSE).
