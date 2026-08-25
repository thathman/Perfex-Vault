# Acceptance — Updater and Release

1. Perfex native module update flow can discover/install a valid newer Vault release through `release_handler.php`.
2. Invalid checksum/archive/version/manifest/migration is rejected before module replacement.
3. Backup exists before replacement.
4. Failure after migration start never silently restores incompatible old code.
5. Update history records outcome.
6. Release validation/package creation does not require GitHub Actions.
7. Published tags/releases are immutable; conflicts increment version.
