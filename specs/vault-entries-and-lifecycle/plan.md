# Plan — Vault Entries and Lifecycle

1. Entry/version repositories and native secret reference mapping.
2. Safe metadata serializer driven by template schema.
3. Entry service create/update/status.
4. Reveal policy/service and no-store response adapter.
5. Version rotation orchestration.
6. Generic association service integration.
7. Revoke/archive/purge semantics.
8. Customer/project/global entry card/detail UI.
9. Audit/security tests.

Migration reads old `tblvault` scalar password values through native adapter; it does not expose or rewrite them merely to fit new envelope format.
