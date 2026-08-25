# Acceptance — Access Requests and Collection

- No universal “add as many credentials as needed” form remains as the normal request UX.
- Valid Vault token never results in `client_logged_in` or equivalent Perfex session mutation.
- Request item can be safely resumed until terminal state.
- Resend rotates/invalidate old token.
- A request can contain mixed credential + delegated methods.
- Validation failures never echo submitted secret values.
- Terminal states are explicit, not represented by overloaded `used_at`.
