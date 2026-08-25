# Acceptance — Platform Contracts and API

- Public list/detail APIs never return decrypted secret values.
- API mutations and onboarding-style actions are idempotent where duplicate effects matter.
- Every optional integration can be disabled/uninstalled without Vault bootstrap failure.
- Cross-module customer ownership is validated through resolvers/contracts.
- Events/webhooks are signed/retryable via shared runtime when external.
