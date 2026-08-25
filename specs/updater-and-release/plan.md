# Plan — Updater and Release

1. Port/refactor Magic Login updater concepts into Vault-specific library; do not copy hard-coded module names blindly.
2. Add release handler.
3. Add manifest parser/version logic.
4. Add GitHub release discovery/assets/checksum.
5. Add archive validator.
6. Add migration-chain preflight.
7. Add backup/replace/recovery state machine.
8. Add update history/settings/UI.
9. Add cron check policy.
10. Add local/Forgejo release scripts and staging checklist.
11. Test all failure modes.
