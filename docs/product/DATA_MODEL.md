# Perfex Vault 2.0 — Data Model

All table names use `db_prefix()` at runtime. Names below omit the installation prefix.

## Core ownership rule

Perfex core owns customers, contacts, projects, staff, roles, email templates, notifications, and the native `vault` secret rows. Perfex Vault 2.0 owns access workflow/domain metadata. Secret ciphertext is referenced, not duplicated in ordinary module tables.

## 1. `vault_access_templates`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| key | VARCHAR(100) UNIQUE | stable machine key, e.g. `cloudflare` |
| name | VARCHAR(191) | display name |
| category | VARCHAR(100) | safe grouping |
| description | TEXT NULL | |
| icon | VARCHAR(100) NULL | safe UI icon key |
| preferred_method | VARCHAR(50) | credential/token/invitation/etc |
| allowed_methods_json | LONGTEXT | validated JSON |
| current_version | INT UNSIGNED | schema version |
| is_system | TINYINT | shipped default |
| status | VARCHAR(30) | active/archived |
| created_by | INT UNSIGNED | staff ID |
| created_at | DATETIME | |
| updated_by | INT UNSIGNED NULL | |
| updated_at | DATETIME NULL | |

Indexes: `key` unique, `(status, category)`, `name`.

## 2. `vault_template_versions`

Immutable template snapshots.

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| template_id | BIGINT UNSIGNED | logical FK |
| version_no | INT UNSIGNED | |
| schema_json | LONGTEXT | fields, secret classification, methods, display rules, validation |
| checksum | CHAR(64) | canonical schema SHA-256 |
| created_by | INT UNSIGNED | |
| created_at | DATETIME | |

Unique `(template_id, version_no)`.

## 3. `vault_access_packs`

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| key | VARCHAR(100) UNIQUE |
| name | VARCHAR(191) |
| description | TEXT NULL |
| status | VARCHAR(30) |
| created_by | INT UNSIGNED |
| created_at | DATETIME |
| updated_at | DATETIME NULL |

## 4. `vault_access_pack_items`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| pack_id | BIGINT UNSIGNED | |
| template_id | BIGINT UNSIGNED | |
| is_required | TINYINT | |
| sort_order | INT | |
| label_override | VARCHAR(191) NULL | |
| instructions | TEXT NULL | safe context |
| relationship_role | VARCHAR(100) NULL | e.g. `dns_management` |

Indexes `(pack_id, sort_order)`, `(template_id)`.

## 5. `vault_requirements`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| customer_id | INT UNSIGNED | required tenant boundary |
| template_id | BIGINT UNSIGNED | |
| template_version_id | BIGINT UNSIGNED | snapshot basis |
| label | VARCHAR(191) | contextual label |
| description | TEXT NULL | safe reason/context |
| is_required | TINYINT | |
| status | VARCHAR(40) | missing/requested/pending/fulfilled/waived/blocked |
| fulfilled_entry_id | BIGINT UNSIGNED NULL | |
| requested_by | INT UNSIGNED NULL | staff |
| waived_by | INT UNSIGNED NULL | |
| waiver_reason | TEXT NULL | safe/audited |
| due_at | DATETIME NULL | |
| created_at | DATETIME | |
| updated_at | DATETIME NULL | |

Indexes `(customer_id,status)`, `(template_id,status)`, `(fulfilled_entry_id)`.

## 6. `vault_requests`

Replaces the current shallow request table while preserving its name through migration.

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| public_id | CHAR(26) UNIQUE | ULID-like external ID |
| customer_id | INT UNSIGNED | |
| contact_id | INT UNSIGNED | specific recipient |
| status | VARCHAR(40) | draft/sent/opened/partially_completed/completed/expired/revoked/cancelled |
| token_hash | CHAR(64) NULL | only active public token hash |
| token_version | INT UNSIGNED | rotate on resend |
| expires_at | DATETIME NULL | |
| sent_at | DATETIME NULL | |
| opened_at | DATETIME NULL | |
| completed_at | DATETIME NULL | |
| revoked_at | DATETIME NULL | |
| cancelled_at | DATETIME NULL | |
| created_by | INT UNSIGNED | |
| context_label | VARCHAR(191) NULL | safe project/work label snapshot |
| message | TEXT NULL | safe custom intro |
| security_mode | VARCHAR(30) | scoped_token/authenticated/verification_required |
| reminder_count | INT UNSIGNED | |
| last_reminded_at | DATETIME NULL | |
| created_at | DATETIME | |
| updated_at | DATETIME NULL | |

Indexes `(customer_id,status)`, `(contact_id,status)`, `token_hash` unique when supported, `(expires_at,status)`, `(created_at)`.

## 7. `vault_request_items`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| request_id | BIGINT UNSIGNED | |
| requirement_id | BIGINT UNSIGNED | |
| template_id | BIGINT UNSIGNED | |
| template_version_id | BIGINT UNSIGNED | immutable schema |
| acquisition_method | VARCHAR(50) NULL | chosen method |
| status | VARCHAR(40) | pending/in_progress/awaiting_verification/completed/waived |
| result_entry_id | BIGINT UNSIGNED NULL | |
| completed_at | DATETIME NULL | |
| sort_order | INT | |
| safe_response_json | LONGTEXT NULL | only explicitly non-secret confirmation metadata |

Unique `(request_id, requirement_id)`; indexes `(request_id,status)`, `(result_entry_id)`.

## 8. `vault_entries`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | opaque Vault ID exposed to consumers |
| public_id | CHAR(26) UNIQUE | external/API identifier |
| customer_id | INT UNSIGNED | hard tenant boundary |
| template_id | BIGINT UNSIGNED | |
| template_version_id | BIGINT UNSIGNED | |
| label | VARCHAR(191) | |
| ownership | VARCHAR(30) | client/agency/shared |
| acquisition_method | VARCHAR(50) | |
| status | VARCHAR(40) | active/updating/expiring/rotation_required/revoked/archived/purged |
| current_version_id | BIGINT UNSIGNED NULL | |
| safe_fields_json | LONGTEXT NULL | validated non-secret field values only |
| notes | TEXT NULL | safe notes; secrets forbidden by UI/service validation policy |
| last_verified_at | DATETIME NULL | |
| expires_at | DATETIME NULL | |
| rotate_after_at | DATETIME NULL | |
| created_by_type | VARCHAR(30) | staff/client/request/api/integration |
| created_by_id | BIGINT UNSIGNED NULL | |
| created_at | DATETIME | |
| updated_at | DATETIME NULL | |
| archived_at | DATETIME NULL | |
| purged_at | DATETIME NULL | |

Indexes `(customer_id,status)`, `(template_id,status)`, `(expires_at,status)`, `(rotate_after_at,status)`.

## 9. `vault_entry_versions`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| entry_id | BIGINT UNSIGNED | |
| version_no | INT UNSIGNED | |
| native_vault_id | INT UNSIGNED NULL | reference to Perfex core `vault.id` for native provider |
| provider | VARCHAR(50) | `native_perfex` MVP |
| provider_ref | VARCHAR(255) NULL | future external opaque ref |
| secret_schema_version | INT UNSIGNED | envelope format |
| status | VARCHAR(30) | current/superseded/revoked/purged |
| created_by_type | VARCHAR(30) | |
| created_by_id | BIGINT UNSIGNED NULL | |
| created_at | DATETIME | |
| superseded_at | DATETIME NULL | |
| purged_at | DATETIME NULL | |

Unique `(entry_id, version_no)`, indexes `(native_vault_id)`, `(entry_id,status)`.

## 10. `vault_associations`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| customer_id | INT UNSIGNED | duplicate boundary for fast authorization |
| resource_type | VARCHAR(30) | entry/requirement |
| resource_id | BIGINT UNSIGNED | |
| entity_namespace | VARCHAR(100) | `perfex`, `domain_hosting`, etc |
| entity_type | VARCHAR(100) | `project`, `domain`, `hosting_account`, etc |
| entity_id | VARCHAR(191) | durable opaque string |
| relationship_role | VARCHAR(100) NULL | |
| safe_entity_label | VARCHAR(191) NULL | snapshot for orphan display only |
| created_by | INT UNSIGNED NULL | |
| created_at | DATETIME | |
| removed_at | DATETIME NULL | soft unlink/audit |

Unique active association on `(resource_type,resource_id,entity_namespace,entity_type,entity_id,relationship_role)`.
Indexes `(customer_id,entity_namespace,entity_type,entity_id)`, `(resource_type,resource_id)`.

## 11. `vault_access_policies`

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| key | VARCHAR(100) UNIQUE | |
| name | VARCHAR(191) | |
| policy_json | LONGTEXT | validated policy rules |
| status | VARCHAR(30) | |
| created_by | INT UNSIGNED | |
| created_at | DATETIME | |
| updated_at | DATETIME NULL | |

## 12. `vault_entry_policy_links`

| entry_id | BIGINT UNSIGNED |
| policy_id | BIGINT UNSIGNED |
| created_at | DATETIME |

Unique `(entry_id,policy_id)`.

## 13. `vault_contact_permissions`

Customer/contact-scoped Vault permissions; supplements Perfex contact state.

| Column | Type |
|---|---|
| id | BIGINT UNSIGNED PK |
| customer_id | INT UNSIGNED |
| contact_id | INT UNSIGNED |
| permission_key | VARCHAR(100) |
| granted | TINYINT |
| created_at | DATETIME |
| updated_at | DATETIME NULL |

Unique `(contact_id,permission_key)`; service verifies contact belongs to customer.

## 14. `vault_audit_events`

Append-only application audit.

| Column | Type | Notes |
|---|---|---|
| id | BIGINT UNSIGNED PK | |
| public_id | CHAR(26) UNIQUE | |
| customer_id | INT UNSIGNED NULL | global config/update events may be NULL |
| actor_type | VARCHAR(30) | staff/client/request/api/cron/integration/system |
| actor_id | VARCHAR(191) NULL | |
| actor_label | VARCHAR(191) NULL | safe snapshot |
| action | VARCHAR(120) | canonical event/action |
| resource_type | VARCHAR(80) | |
| resource_id | VARCHAR(191) NULL | |
| safe_before_json | LONGTEXT NULL | no secrets |
| safe_after_json | LONGTEXT NULL | no secrets |
| metadata_json | LONGTEXT NULL | allowlisted fields only |
| ip_address | VARCHAR(64) NULL | |
| user_agent | VARCHAR(500) NULL | |
| correlation_id | VARCHAR(100) NULL | |
| source | VARCHAR(50) | |
| created_at | DATETIME | |

Indexes `(customer_id,created_at)`, `(action,created_at)`, `(actor_type,actor_id,created_at)`, `(resource_type,resource_id,created_at)`, `correlation_id`.

## 15. `vault_tags` / `vault_entry_tags`

Reuse/normalize current tag concept if still useful. Tags are safe metadata only.

## 16. `vault_update_history`

Mirrors Magic Login updater history concept.

Fields: source_version, target_version, release_tag, checksum, mode, status, backup_path, error_detail, started_at, completed_at, actor_id.

## Deferred table: `vault_shares`

Reserved for outbound secure share lifecycle in post-MVP. Do not create unless implementation needs the extension point; service interface may be defined without table.

## Foreign keys

Perfex modules often avoid physical FK constraints for compatibility with installation prefixes and module lifecycle. Use logical FKs plus indexes and service-level integrity unless staging confirms physical FKs are safe. Do not use cascading deletes on secrets/audit.

## Soft-delete/archive strategy

Templates/packs/entries are archived, not hard-deleted, while referenced. Associations use `removed_at`. Requests retain terminal state until retention cleanup. Audit events are append-only. Secret purge removes/invalidates secret material through the provider while retaining safe version/audit metadata.

## Retention

- Audit: configurable; default implementation should preserve at least 365 days unless a stricter organisation policy is configured.
- Terminal request tokens: clear token hash at terminal state where practical; request metadata may be retained longer.
- Old secret versions: retain metadata; secret material retention governed by policy and disabled from ordinary reveal.
- Update backups/history: follow updater retention configuration and never contain unencrypted secret exports beyond the module's existing encrypted database content/files.
