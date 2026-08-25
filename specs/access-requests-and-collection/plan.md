# Plan — Access Requests and Collection

## Components
- Request repository/state machine
- Request item repository/state machine
- Token/scoped actor service
- Collection schema renderer
- Submission splitter (safe vs secret)
- Entry/requirement completion orchestration
- Delegated verification service
- Native mail templates
- Reminder/expiry cron jobs

## Transaction boundaries
Completing one item:
1. authorize scoped actor/item;
2. validate immutable schema;
3. split safe/secret fields;
4. store secret via provider if required;
5. create/update entry/version;
6. fulfill requirement;
7. complete request item;
8. recalculate request state;
9. append audit/domain events;
10. commit;
11. send asynchronous/native notifications after durable state.

If secret-store write fails, item must not be marked complete.

## Migration
Legacy request rows may be imported as historical/terminal metadata. Existing active 1.4 tokens should not be assumed safe to reactivate because the old token also crossed authentication boundaries. Operators may reissue requests from the new system.

## Exit
End-to-end project request on staging; partial/delegated/update flows pass security suite.
