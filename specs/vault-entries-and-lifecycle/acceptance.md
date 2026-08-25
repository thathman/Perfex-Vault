# Acceptance — Vault Entries and Lifecycle

1. Decrypted secret does not exist in initial list/detail HTML or safe API JSON.
2. All provider reads occur behind `VaultRevealService`.
3. Reveal requires explicit capability + policy + customer boundary and is audited.
4. Rotation creates a version without losing entry associations/history.
5. Archive and purge have distinct outcomes.
6. Entries can be active without a secret provider reference.
