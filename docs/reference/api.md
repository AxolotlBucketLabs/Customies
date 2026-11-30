# Public API reference

## Plugin entry point

`AxolotlBucketLabs\Customies\Customies` is the shared plugin entry point. Consumers declare a hard dependency on the plugin and retrieve it from the plugin manager after enable. It exposes `getItems()`, `getBlocks()`, and `getEntities()`.

```mermaid
classDiagram
    class ConsumerPlugin
    class Customies {
        +getItems()
        +getBlocks()
        +getEntities()
    }
    class ItemRegistry {
        +register()
        +get()
        +tryGet()
    }
    class BlockRegistry {
        +register()
        +get()
        +tryGet()
    }
    class EntityRegistry {
        +register()
    }
    class CreativeGroupRegistry
    class AxolotlNativeAPIs

    ConsumerPlugin ..> Customies : hard dependency
    Customies *-- ItemRegistry
    Customies *-- BlockRegistry
    Customies *-- EntityRegistry
    Customies *-- CreativeGroupRegistry
    ItemRegistry --> CreativeGroupRegistry
    BlockRegistry --> CreativeGroupRegistry
    ItemRegistry --> AxolotlNativeAPIs
    BlockRegistry --> AxolotlNativeAPIs
    EntityRegistry --> AxolotlNativeAPIs
```

The integration boundary uses Axolotl-MP's item and saved-data handlers, runtime block state registry, item parser, creative inventory, and `EntityFactory`. Customies uses guarded adapters for private item dictionaries, block item mappings, block state dictionaries, and actor identifier packet data because official Axolotl-MP does not expose a unified custom-content registry. It listens for startup packet sends to add custom palettes and close its registration lifecycle. The adapters do not modify Axolotl-MP files and reject unsupported internal shapes.

## ItemRegistry

`register(string $identifier, Closure $factory, ?Closure $componentDataFactory = null, ?CreativeInventoryInfo $creativeInfo = null, ?Closure $serializeData = null, ?Closure $deserializeData = null) : int` registers the identifier and returns the allocated type ID.

- The item factory accepts the assigned integer ID and returns an `Item` with that exact ID.
- Customies clones the factory result before retaining it. Custom item classes with mutable object properties should implement `__clone()` to isolate those values too.
- The optional component factory accepts the ID and a clone of the default item, then returns a `CompoundTag` with `name`, `id`, and `components`.
- Serialization callbacks must be supplied as a pair and round trip a `SavedItemData` value.
- `get()` returns a cloned item or throws for an unknown identifier.
- `tryGet()` returns a cloned item or `null`.

## BlockRegistry

`register()` takes the identifier, block factory, block state serializer, block state deserializer, palette data, optional client state order, and optional creative information. The returned integer is the server block type ID.

- The factory accepts the assigned ID and returns a default block state.
- Customies clones the factory result before registering it. Custom block classes with mutable object properties should implement `__clone()` to isolate those values too.
- The serializer maps each generated server state to `BlockStateData` with the registered identifier.
- The deserializer accepts the assigned ID and a `BlockStateReader`.
- Palette data must contain a components compound. Palette properties must match the complete generated state space.
- A single-state block can omit client state order. Multi-state blocks must provide each serialized state exactly once in client order.
- `get()` returns a clone of the default block. `tryGet()` returns a clone or `null`.

## EntityRegistry

`register(string $identifier, string $behaviorIdentifier, string $className, Closure $creationFunction, array $saveNames) : void` registers a network actor identifier and a server entity save factory.

- `className` must be an `Entity` class whose `getNetworkTypeId()` returns the exact identifier.
- The factory accepts `World` and entity NBT and returns the exact registered class.
- `saveNames` must be a nonempty list of unique valid names. Its first entry is the save name used for new data.
- `behaviorIdentifier` may be empty. A nonempty value must be a valid namespaced identifier.

## CreativeInventoryInfo

The constructor accepts `CreativeCategory`, optional `groupName`, and optional `groupIcon`. An icon requires a group name. If no group exists, the first item registered into the group supplies the default icon.

## Registration lifecycle

All registration methods are synchronous startup operations. Customies closes its registration window when the server first sends a `ResourcePackStackPacket`, `StartGamePacket`, `ItemRegistryPacket`, or `AvailableActorIdentifiersPacket`. Late registrations throw `LogicException` rather than creating partial client state.
