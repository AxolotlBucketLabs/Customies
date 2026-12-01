# Custom entities

Entity registration has two distinct parts. Axolotl-MP needs a server entity class and factory for behavior and world persistence. The client needs a resource pack `client_entity` definition and visual assets if the entity should render as a custom model.

Register a class that extends `Entity` and implement `getNetworkTypeId()` with the same identifier. Previously, the common case repeated a factory and save-name list:

```php
$entities->register($identifier, "", GuideEntity::class, $factory, [$identifier]);
```

For the standard constructor, `EntityDefinition` supplies the world-location factory and uses the identifier as its save name.

```php
$entities->register(new EntityDefinition(
	identifier: "example:guide",
	className: GuideEntity::class
));
```

Provide `behaviorIdentifier`, `factory`, or `saveNames` only when the entity needs non-default behavior. `behaviorIdentifier` is `null` when omitted. Customies serializes that absence using Bedrock's existing empty `bid` value. Customies validates actor identifier uniqueness, class registration, exact factory return class, and unique save names. The first save name is canonical when saving. Later names are load aliases.

An empty behavior identifier means the framework is not registering a Bedrock behavior-pack entity. The PHP entity factory is not an AI definition, spawn egg, or client model. A matching client resource pack can provide geometry, texture, render controller, and localization. The Microsoft client-entity format describes the visual side separately from behavior-pack entity definitions.

```mermaid
flowchart TB
    Plugin["Consumer PHP plugin"] -->|register class and factory| Registry["Customies EntityRegistry"]
    Registry -->|register save factory| Factory["Axolotl-MP EntityFactory"]
    Registry -->|append registered identifiers| PacketAdapter["Startup packet adapter"]
    PacketAdapter -->|AvailableActorIdentifiersPacket| Client["Bedrock client"]
    Pack["Resource pack client_entity"] -->|geometry, textures, animation| Client
    Registry -.->|identifier must match| Pack
```

The [CustomEntities example](../../examples/plugins/CustomEntities/README.md) registers a static robot entity and an in-game spawn command. Its pack supplies the matching client model and animation. Entity properties, custom animation controllers, and Add-On AI component replication are not provided by this API.
