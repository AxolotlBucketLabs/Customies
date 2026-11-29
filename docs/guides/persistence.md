# Persistence and serialization

## Items

By default, Customies registers an item serializer that saves the custom identifier and the item's damage when it implements `Durable`. Item named NBT remains handled by Axolotl-MP's native item stack serialization path.

If an item subclass has additional runtime state that is not represented by named NBT or damage, provide both `serializeData` and `deserializeData` callbacks to `ItemRegistry::register()`. They must round trip the default item during registration and preserve the exact class, assigned type ID, and identifier. A mismatched callback pair is rejected.

Use `SavedItemData` for the item-specific part. Do not serialize block state data from an item callback. Customies validates the identifier and rejects block data in this path.

The callbacks are mapped into Axolotl-MP's global item data handlers. The same identifier selects the deserializer when saved item data is loaded.

```mermaid
sequenceDiagram
    participant Item as Custom item instance
    participant Handler as Axolotl-MP item data handler
    participant Callback as Consumer serialization callbacks
    participant Save as Saved item data

    Item->>Handler: serialize
    Handler->>Callback: serializeData(item)
    Callback-->>Handler: SavedItemData(identifier, meta, tag)
    Handler->>Save: write item stack data
    Save->>Handler: read item stack data
    Handler->>Callback: deserializeData(typeId, SavedItemData)
    Callback-->>Handler: restored item instance
```

## Blocks

Block state persistence uses Axolotl-MP's global block state serializers. The registered state serializer must produce a unique Bedrock `BlockStateData`, and the deserializer must restore that state. The runtime type ID is not a persistent identifier. Keep the namespaced string identifier and property values stable across releases.

## Entities

Entity persistence is registered through Axolotl-MP's `EntityFactory`. The first save name is the canonical identifier written to saves. Provide old names as later aliases only when intentionally migrating existing worlds. Entity factories must return the registered class exactly.

## Validation limit

Registration-time round trips and unit or integration checks do not substitute for a full server restart test with real world and player data. Perform that test before shipping a schema change to an established world.

The [SerializationAndPersistence example](../../examples/plugins/SerializationAndPersistence/README.md) stores a custom quality value with paired SavedItemData callbacks.
