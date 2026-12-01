# Changelog

## Unreleased

### Added

- Register custom items, blocks, block states, and entity identifiers on unmodified official Axolotl-MP.
- Synchronize custom block state serializers and network mappings to async workers.
- Serialize custom item data and register creative inventory entries and crafting recipes.
- Provide independent example plugins and matching Bedrock resource packs.
- Expose supported wearable slots through the `WearableSlot` enum and validate Bedrock item use modifiers.

### Changed

- Change `ItemComponents::wearable()` to accept `WearableSlot` instead of a string. Use `component()` for custom wearable NBT.
