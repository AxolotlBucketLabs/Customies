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

`register(ItemDefinition $definition) : int` registers an item and returns the allocated type ID. Named constructor arguments keep the common fields readable:

```php
ItemDefinition::simple(
	identifier: "example:topaz",
	factory: static fn(int $typeId) : Item => new Topaz(new ItemIdentifier($typeId)),
	creativeInfo: new CreativeInventoryInfo(CreativeCategory::NATURE)
);
```

`ItemDefinition::simple()` creates the usual data-driven item and uses the identifier as its icon texture key. Pass `iconTextureKey` when the resource pack uses a different key. Use `new ItemDefinition(...)` with `ItemComponents` when you need to customize its components.

- The item factory accepts the assigned integer ID and returns an `Item` with that exact ID.
- Customies clones the factory result before retaining it. Custom item classes with mutable object properties should implement `__clone()` to isolate those values too.
- `components` may be an `ItemComponents` builder, a `LegacyItemComponents` builder, or a closure that receives a clone of the item prototype and returns `ItemComponents`. The closure is useful for deriving data-driven components such as durability from the item class.
- `ItemComponents` offers typed helpers for icons, stack size, mining speed, item tags, enchantability, cooldowns, display names, fuel, composting, dyeable items, projectiles, records, swing metadata, bundle interaction, storage rules and weights, repair rules, seed planting, fire resistance, durability, attack damage, creative destruction, digger behavior, throwable behavior, food, use timing, glint, hand rendering, and wearable slots. `attackDamage()` stores `minecraft:damage.value` as a network `ShortTag` from 0 through 32767 and keeps the parallel item property as an `IntTag`. `miningSpeed()` writes `item_properties.mining_speed` as a `FloatTag` and does not change Axolotl-MP's server-side tool behavior. `itemTags()` writes both `components.item_tags` and `minecraft:tags.tags` as lists of `StringTag` identifiers. These identifiers remain caller-defined. `enchantable()` writes the slot to both the item property and component as a `StringTag`. It writes the property value as an `IntTag` and the component value as a `ByteTag`, preserving values from 0 through 127. `EnchantableSlot::NONE` and `EnchantableSlot::MELEE_SPEAR` are observed in the target capture. They are not an exhaustive list. Slot syntax is checked, but Customies does not assume it knows the complete set of client-recognized values. The capture does not confirm `hammer` as a recognized slot. `cooldown()` writes `category` and `type` as `StringTag` fields and `duration` as a `FloatTag`. Categories remain caller-defined. `ItemCooldownType::ATTACK` and `ItemCooldownType::USE` were observed in the target capture, but the list is not exhaustive. `displayName()` writes `minecraft:display_name.value` as a `StringTag`. The captured vanilla value `item.apple.name` confirms the wire shape, not client rendering for custom items. `fuel()` writes `minecraft:fuel.duration` as a `FloatTag`. This registry field does not change furnace behavior. For server-side burning, an item class must implement Axolotl-MP's `Item::getFuelTime()` method. `compostable()` accepts a whole percentage from 1 to 100 and writes `minecraft:compostable.composting_chance` as a `ByteTag`, matching the target registry capture. This is registry metadata and does not add composter behavior to Axolotl-MP. `dyeable(Color::fromRGB(...))` writes `minecraft:dyeable.default_color` as a list of three `IntTag` RGB channels. The BDS capture differs from the hex-string form documented for Add-On JSON. It provides registry metadata but does not add server-side dye handling or color persistence. `projectile()` writes `projectile_entity` as a `StringTag` and `minimum_critical_power` as a `FloatTag`. The captured values include `ProjectileEntityId::ARROW`, `ProjectileEntityId::SNOWBALL`, and `ProjectileEntityId::WIND_CHARGE`. The captured snowball threshold is `-1`, so finite negative values are preserved. These constants are examples, not an exhaustive set. The helper does not launch a projectile on the server. `record()` writes `comparator_signal` as an `IntTag`, `duration` as a `FloatTag`, and the caller's `sound_event` as a `StringTag`. The captured network data includes comparator values `14` and `15`, so no Add-On documentation upper bound is enforced. Axolotl-MP's jukebox accepts only built-in `RecordType` values and maps them to built-in sound events. This helper does not add custom jukebox playback. `swingDuration()` writes the captured `minecraft:swing_duration.value` as a `FloatTag`. `swingSounds()` writes `attack_hit` and `attack_miss` as caller-defined `StringTag` values. These registry fields do not implement server-side attack behavior. `bundleInteraction()` writes `minecraft:bundle_interaction.num_viewable_slots` as an `IntTag`. This registry metadata does not add bundle storage behavior to Axolotl-MP. `storageWeightLimit()` writes `minecraft:storage_weight_limit.max_weight_limit` as an `IntTag`, and `storageWeightModifier()` writes `minecraft:storage_weight_modifier.weight_in_storage_item` as an `IntTag`. The BDS capture uses `64` and `4`. They remain registry metadata without server-side bundle behavior. `storageItem()` writes the captured allow-nested byte, max-slots integer, and allowed/banned item descriptor lists. Empty filters serialize as `TAG_End` lists. Non-empty filters contain compounds with `name` string identifiers. This registry component does not add bundle storage behavior to Axolotl-MP. `repairable()` builds the captured `minecraft:repairable.repair_items` list from `RepairItem` values. Each value accepts item identifiers and a caller-defined repair amount Molang query. `RepairAmountQuery` includes the two query strings observed on vanilla copper spears. This component does not implement server-side repair behavior. `seed()` writes `crop_result`, `plant_at`, `plant_at_any_solid_surface`, and `plant_at_face` using the captured string, string-list, byte, and string types. `SeedPlantingFace` exposes the observed `up` and `down` strings without rejecting future values. The registry data does not implement custom seed planting on the server. `handEquipped()` writes matching boolean values to both `item_properties.hand_equipped` and `minecraft:hand_equipped.value`. `fireResistant()` writes `minecraft:fire_resistant.value` as a `ByteTag`. These components serialize client registry data and do not implement server gameplay. Client descriptions such as `Farming` or `Mining Efficiency` remain unverified. `CreativeInventoryInfo` controls creative placement and group only. `maxDurability()` accepts optional named damage-chance bounds from 0 through 100. `DiggerComponent` and `DiggerDestroySpeed` build the common Bedrock digger schema. `DiggerDestroySpeed::matchingTags()` accepts a list of block tags. `matchingQuery()` is the escape hatch for custom Molang query logic. `throwable()` exposes Bedrock's swing, launch, and draw fields. It does not define a projectile entity or server launch behavior. `WearableSlot` and `ItemUseAnimation` provide known Bedrock values. Use `component()` with a `StringTag` for a newer animation value not yet listed by the enum.
- `ItemComponentId`, `ItemPropertyId`, and `ItemDataKey` provide the identifiers and data keys used by the typed helpers. Their values are curated from the BedrockData stable `1.26.66.1` registry capture and current Customies helpers. The generic `component()` and `itemProperty()` methods remain available for newer or custom schemas. Component names are namespaced identifiers. Item property names use Bedrock's network keys, which may be unnamespaced. Both methods preserve NBT tag types and reject duplicate keys, but do not validate every Bedrock schema. Customies assembles the data-driven registry envelope.
- `LegacyItemComponents` builds the protocol's legacy item data separately from `ItemComponents`. Register it with `ItemDefinition::legacy()` or pass it as `components` to `ItemDefinition`. The registry sends `ItemVersion::LEGACY`, `componentBased: false`, and a root `components` compound. It supports common fields such as food, stack size, use duration, hand rendering, glint, and stacked-by-data. This sends legacy protocol data only. It does not establish that a client will display or render a custom legacy item. BedrockData's [stable item capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/items.json) documents vanilla examples of this layout.

```php
ItemDefinition::legacy(
	identifier: "example:legacy_food",
	factory: static fn(int $typeId) : Item => new LegacyFood(new ItemIdentifier($typeId)),
	components: LegacyItemComponents::create()
		->food(nutrition: 5, saturationModifier: 0.6)
		->useDuration(32)
);
```
- `maxStackSize()` accepts values from 1 through 99 and cannot exceed the native item's `getMaxStackSize()`. If omitted, Customies uses that native maximum. `useModifiers()` requires a positive duration and accepts a movement modifier from 0 through 1. The movement modifier defaults to 0.35.
- Omit `components` to register an item with no item component data. Customies retains the legacy item version and sends an empty item data compound.
- Serialization callbacks must be supplied as a pair and round trip a `SavedItemData` value.
- `get()` returns a cloned item or throws for an unknown identifier.
- `tryGet()` returns a cloned item or `null`.

## BlockRegistry

`register(BlockDefinition $definition) : int` registers a block and returns the server block type ID. `BlockDefinition::fullCube()` creates a full-cube block definition and defaults the texture key to the identifier. Use `BlockPalette::fullCube($textureKey)` when you want to construct the palette separately. `BlockPalette::fullCubeFaces()` assigns textures per face and `withStateProperties()` adds the client palette's property value lists. Use `BlockPalette::fromNbt()` when client palette data needs other custom fields.

`BlockComponentId` and `BlockPaletteKey` provide constants for the common block component identifiers and palette keys. `BlockPalette::fromNbt()` remains the extension point for additional Bedrock schemas.

```php
$palette = BlockPalette::fullCubeFaces(
	up: "example:top",
	down: "example:bottom",
	north: "example:north",
	south: "example:south",
	east: "example:east",
	west: "example:west"
)->withStateProperties([
	"example:powered" => [new ByteTag(0), new ByteTag(1)]
]);
```

- The factory accepts the assigned ID and returns a default block state.
- Customies clones the factory result before registering it. Custom block classes with mutable object properties should implement `__clone()` to isolate those values too.
- A single-state block can omit state callbacks. Customies supplies the standard serializer and deserializer.
- A stateful block must provide both `serializeState` and `deserializeState`. The serializer maps each generated server state to `BlockStateData` with the registered identifier. The deserializer accepts the assigned ID and a `BlockStateReader`.
- Palette data must contain a components compound. Palette properties must match the complete generated state space.
- A single-state block can omit client state order. Multi-state blocks must provide each serialized state exactly once in client order.
- `get()` returns a clone of the default block. `tryGet()` returns a clone or `null`.

## EntityRegistry

`register(EntityDefinition $definition) : void` registers a network actor identifier and a server entity save factory. The common case is `new EntityDefinition(identifier: "example:guide", className: GuideEntity::class)`.

- `className` must be an `Entity` class whose `getNetworkTypeId()` returns the exact identifier.
- The default factory uses Axolotl-MP's location parser and the entity constructor. Supply a custom factory for a different constructor.
- `saveNames` defaults to a one-entry list containing the identifier. A supplied value must be a nonempty list of unique valid names. Its first entry is the canonical save name.
- `behaviorIdentifier` defaults to `null`. When present, it must be a valid namespaced identifier. `null` keeps the existing empty Bedrock `bid` field.

## CreativeInventoryInfo

`CreativeInventoryInfo` accepts a native `CreativeCategory`, an optional Bedrock group localization key, and an optional `Item` icon. An icon requires a group name. The registry reuses an existing group with the same category and exact key, including vanilla groups. For a new group without an explicit icon, the first registered item or block supplies the icon. Shared registrations must use the same category and key. A supplied icon must match the existing group icon.

```php
new CreativeInventoryInfo(
	category: CreativeCategory::ITEMS,
	groupName: "itemGroup.name.miscFood"
);
```

See [creative inventory and crafting](../guides/creative-and-crafting.md) for category selection, custom translations, and shared item/block groups.

## ShapedRecipeFactory

`ShapedRecipeFactory::fromGrid(array $grid, array $results) : ShapedRecipe` creates Axolotl-MP's native shaped recipe from a rectangular grid with one to three rows and columns. Standard recipes should provide all nine cells and use `VanillaItems::AIR()` for each empty slot. Each cell also accepts an `Item`, `Block`, `RecipeIngredient`, or `null`. Item and block cells become native `ExactRecipeIngredient` instances. A supplied `RecipeIngredient` is preserved. Empty outer rows and columns are trimmed before constructing the native recipe. The grid must contain at least one ingredient and have equal-width rows.

```php
$recipe = ShapedRecipeFactory::fromGrid([
	[VanillaItems::AIR(), VanillaItems::IRON_INGOT(), VanillaItems::AIR()],
	[VanillaItems::AIR(), VanillaBlocks::STONE(), VanillaItems::AIR()],
	[VanillaItems::AIR(), VanillaItems::AIR(), VanillaItems::AIR()]
], [$customOutput]);
$craftingManager->registerShapedRecipe($recipe);
```

## Registration lifecycle

All registration methods are synchronous startup operations. Customies closes its registration window when the server first sends a `ResourcePackStackPacket`, `StartGamePacket`, `ItemRegistryPacket`, or `AvailableActorIdentifiersPacket`. Late registrations throw `LogicException` rather than creating partial client state.
