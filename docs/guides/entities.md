# Custom entities

Entity registration has two distinct parts. Axolotl-MP needs a server entity class and factory for behavior and world persistence. The client needs a resource pack `client_entity` definition and visual assets if the entity should render as a custom model.

Register a class that extends `Entity`, implement `getNetworkTypeId()` with the same identifier, and provide a factory that restores a world entity from its NBT. `EntityRegistry` validates actor identifier uniqueness, save name lists, class registration, and exact factory return class. The first save name is canonical when saving. Later names are load aliases.

```php
$entities->register(
	identifier: "example:guide",
	behaviorIdentifier: "",
	className: GuideEntity::class,
	creationFunction: static fn(World $world, CompoundTag $nbt) : Entity => new GuideEntity(EntityDataHelper::parseLocation($nbt, $world), $nbt),
	saveNames: ["example:guide"]
);
```

An empty behavior identifier means the framework is not registering a Bedrock behavior-pack entity. The PHP entity factory is not an AI definition, spawn egg, or client model. A matching client resource pack can provide geometry, texture, render controller, and localization. The Microsoft client-entity format describes the visual side separately from behavior-pack entity definitions.

```mermaid
flowchart TB
    Plugin["Consumer PHP plugin"] -->|register class and factory| Registry["Customies EntityRegistry"]
    Registry -->|register save factory| Factory["Axolotl-MP EntityFactory"]
    Registry -->|register actor identifier| Dynamic["DynamicContentRegistry"]
    Dynamic -->|AvailableActorIdentifiersPacket| Client["Bedrock client"]
    Pack["Resource pack client_entity"] -->|geometry, textures, animation| Client
    Registry -.->|identifier must match| Pack
```

The [CustomEntities example](../../examples/plugins/CustomEntities/README.md) registers a static robot entity and an in-game spawn command. Its server registration path and AvailableActorIdentifiersPacket entry are source and integration tested. The matching client model and animation come from Microsoft's sample repository, but have not been checked with a real client. Entity properties, custom animation controllers, and Add-On AI component replication are not provided by this API.
