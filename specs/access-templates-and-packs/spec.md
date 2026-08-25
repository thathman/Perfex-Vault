# Feature Spec — Access Templates and Access Packs

## Purpose

Define reusable, versioned access types and reusable groups of access requirements so Vault can collect/display the right information without a universal credential form.

## User stories

- As an admin, I can create a Cloudflare template that offers invite/delegated access and API token methods.
- As an admin, I can create a Website Build pack containing WordPress, hosting, registrar, DNS, and SMTP.
- As staff, I can attach a pack to a project/customer and Vault matches already-satisfied requirements.
- As a client, I see only fields/instructions relevant to the requested access and chosen method.
- As a coding/integration agent, I can rely on immutable template snapshots for in-flight requests.

## Functional requirements

### Template fields
Each field definition contains:
- key (stable within template version)
- label/help/placeholder
- type
- required flag
- `classification`: `secret` or `safe`
- validation rule descriptor
- display group/order
- allowed acquisition methods
- safe masking rule where relevant

Executable PHP/JS in template JSON is forbidden. Rendering uses whitelisted field types and validators.

### Acquisition methods
System method keys:
- `credential`
- `api_token`
- `api_key`
- `ssh_key`
- `file_key`
- `invitation`
- `delegated_access`
- `instructions_confirmation`
- `custom_fields`

A template can allow multiple and choose a preferred method.

### Immutable version snapshot
Editing a template creates a new version. Existing entries/requests retain their referenced version. A request item uses the exact schema snapshot active at send time.

### Import/export
JSON envelope:

```json
{
  "format": "perfex-vault-template",
  "schema_version": 1,
  "template": {},
  "checksum": "sha256..."
}
```

Import validates:
- schema version
- stable key uniqueness
- field key uniqueness
- known field types/methods
- explicit secret classification for every field
- no executable content
- size limits

### Packs
Pack item references a template plus required/optional, ordering, safe instructions, and optional relationship role. Expanding a pack creates requirements; it does not copy template schema into a new editable template.

## Default system templates
MVP should seed a practical starter library, but defaults are editable by cloning/overriding rather than hard-coded into render controllers.

Suggested seed keys:
`generic_login`, `wordpress_admin`, `hosting_panel`, `domain_registrar`, `cloudflare`, `sftp_ftp`, `ssh`, `database`, `smtp_email`, `google_analytics`, `google_search_console`, `meta_business`, `github_repository`, `gitlab_repository`, `generic_api_token`, `software_license`.

## Display requirements
Template defines safe summary and detail sections. Secret fields are represented as masked placeholders with reveal controls supplied by entry UI, not template HTML.

## Security
- template admins cannot mark a field safe after it has stored secret-classified values without migration/review;
- secret classification is server-enforced;
- descriptions/instructions sanitized;
- import cannot register code/hooks/routes;
- template export never includes actual entry data/secrets.

## Events
- `vault.template.created`
- `vault.template.updated`
- `vault.template.archived`
- `vault.pack.created`
- `vault.pack.updated`
- `vault.pack.archived`

## Acceptance
- Editing a template after request send does not change the request form.
- Template with no secret fields can create a delegated non-secret entry.
- Template import rejects any field lacking classification.
- Pack expansion is deterministic and idempotent when an idempotency key/context key is supplied.
- System templates can be archived/replaced without breaking old entries.
