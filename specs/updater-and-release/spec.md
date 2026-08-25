# Feature Spec — Updater and Release Architecture

## Purpose

Give Vault the same hardened update route established for Perfex Magic Login while respecting the newer project policy: development/testing/release validation happens locally/Forgejo-first and must not depend on GitHub Actions.

## Perfex integration

Add `vault/release_handler.php` returning latest release version/changelog and an update handler callback that invokes `Vault_updater` (naming to be finalized consistently).

## Release asset contract

A GitHub production release contains:

```text
vault.zip
vault.zip.sha256
```

ZIP contains top-level `vault/` directory.

Inside package:
- `vault/vault.php` Version header
- `vault/update_manifest.json`
- matching Perfex migration target/files

Version equality required:

`Git tag vX.Y.Z == module header X.Y.Z == manifest version X.Y.Z`.

## Pre-install verification

1. New semantic version exists.
2. ZIP/checksum assets exist.
3. URLs use HTTPS and approved GitHub/GitHubusercontent release hosts.
4. ZIP SHA-256 equals checksum asset.
5. ZIP entries cannot escape `vault/` and contain no null/traversal paths.
6. Reject symlink/archive anomalies that could write outside module.
7. `vault/vault.php` exists.
8. Module header version equals release version.
9. Manifest exists/valid/version matches.
10. Required migration targets exist and pending sequence is contiguous.
11. Existing module and temporary backup location are writable.
12. Backup created before file replacement.
13. Release/package is not older/equal unless explicit reinstall recovery mode exists and is separately designed.

## Manifest

```json
{
  "version": "2.0.0",
  "auto_update_safe": false,
  "minimum_perfex": "3.0.0",
  "notes": "..."
}
```

No production 2.0 major update should be marked `auto_update_safe=true` by default.

## Migration numbering

Current installed release target is 140; 2.0.0 maps to 200. Under the established contiguous migration rule, package must contain bridge targets 141–200. Deliberate no-op migration files are acceptable/required where a slot has no schema work.

Local release checker must verify all required slots.

## Backup/recovery boundary

### Before DB migration starts
File replacement failure may restore file backup automatically if database state has not changed.

### After DB migration starts
Do not blindly restore old PHP files if migration fails; DDL/data changes may already exist. Retain backup, mark update failed, record error/backup path, and require database-state review before retry.

## Update history
Store source/target/tag/checksum/manual-or-auto/status/backup/error/start/end/actor.

## Update policy
Settings:
- off/manual
- patch-only auto when manifest marks safe
- safe auto when manifest marks safe

Major 2.0 migration remains manual/reviewed.

Optional cron update check at most daily; installation timing follows policy.

## Local/Forgejo release workflow

No GitHub Actions.

Release script/checklist runs locally or in Forgejo/local automation:
1. PHP lint module.
2. test suite.
3. migration-chain validator.
4. manifest/module version check.
5. secret scan.
6. package layout/archive safety self-test.
7. build deterministic `vault.zip`.
8. compute `vault.zip.sha256`.
9. clean install + 1.4.0 upgrade on Dell staging.
10. updater install test using release-candidate assets/source.
11. only then create immutable Git tag and GitHub Release.

Do not rewrite a published tag/release. If the desired version already exists, increment safely.

## Acceptance
- same major verification guarantees as Magic Login updater;
- no GH Actions workflow required;
- bad checksum/traversal/version/migration package is rejected before replacement;
- recovery behavior is explicit after migration start;
- update history visible to admin.
