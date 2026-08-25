# Plan — Access Templates and Packs

## Implementation order
1. Schema validator/value objects.
2. Template + version repositories.
3. Template service and immutable version creation.
4. Seed library.
5. Pack repositories/service.
6. Import/export validator.
7. Admin list/editor/preview UI.
8. Pack builder UI.
9. Events/audit.
10. Integration tests with requirement expansion/collection renderer.

## UI

### Templates list
Search/filter category/status/system/custom. Actions: create, clone, edit, preview, export, archive.

### Template editor
Progressive sections:
1. Identity/category.
2. Access methods.
3. Fields with explicit Secret/Safe classification.
4. Client instructions/help.
5. Display preview.
6. Lifecycle defaults.

Do not present all options in one giant form.

### Access Pack builder
Ordered template cards with required toggle, label/instruction override, relationship role. Preview resulting client checklist.

## Exit criteria
- admin can build a new provider template without code;
- schema snapshots immutable;
- request renderer consumes version schema only;
- safe/secret classification enforced in service layer;
- pack expansion tests pass.
