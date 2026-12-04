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
- See the [typed item component reference](#typed-item-components) for helper schemas and validation boundaries.
- `ItemComponentId`, `ItemPropertyId`, and `ItemDataKey` provide the identifiers and data keys used by the typed helpers. Their values are curated from the BedrockData stable `1.26.66.1` registry capture and current Customies helpers. The generic `component()` and `itemProperty()` methods remain available for newer or custom schemas. Component names are namespaced identifiers. Item property names use Bedrock's network keys, which may be unnamespaced. Both methods preserve NBT tag types and reject duplicate keys, but do not validate every Bedrock schema. Customies assembles the data-driven registry envelope.
- `LegacyItemComponents` builds the protocol's legacy item data separately from `ItemComponents`. Register it with `ItemDefinition::legacy()` or pass it as `components` to `ItemDefinition`. The registry sends `ItemVersion::LEGACY`, `componentBased: false`, and a root `components` compound. Typed helpers cover `blockReference()`, `camera(CameraComponent)`, `seed()`, food, stack size, use duration, hand rendering, glint, and stacked-by-data. `seed()` shares validated NBT construction with the data-driven API. The [BedrockData stable item capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/customies/items.json) documents the legacy layout. This sends protocol data only and does not establish that a client displays or renders custom legacy items.
- `LegacyItemComponents::food()` accepts `onUseRange` as a list of exactly three finite, non-negative integers or floats.

```php
ItemDefinition::legacy(
	identifier: "example:legacy_food",
	factory: static fn(int $typeId) : Item => new LegacyFood(new ItemIdentifier($typeId)),
	components: LegacyItemComponents::create()
		->food(nutrition: 5, saturationModifier: 0.6)
		->useDuration(32)
);
```
- `maxStackSize()` accepts values from 1 through 99 and cannot exceed the native item's `getMaxStackSize()`. If omitted, Customies uses that native maximum. `useModifiers()` requires a positive duration in seconds. It converts the duration to ticks using Axolotl-MP's tick rate and rejects a derived value outside the signed NBT `IntTag` range. It accepts a movement modifier from 0 through 1, defaulting to 0.35. Optional captured fields write `emit_vibrations` as a byte and `start_sound` and `start_using` as strings.
- Omit `components` to register an item with no item component data. Customies retains the legacy item version and sends an empty item data compound.
- Serialization callbacks must be supplied as a pair and round trip a `SavedItemData` value.
- `get()` returns a cloned item or throws for an unknown identifier.
- `tryGet()` returns a cloned item or `null`.

### Typed item components

`ItemComponents` writes Bedrock registry data. A registry field does not add server gameplay unless Axolotl-MP has matching item behavior.

`ItemComponents::forFood(Food $food)` creates a builder from Axolotl-MP's native nutrition, saturation restore, and hunger requirement. It maps the native hunger rule to `can_always_eat` and rejects positive saturation when nutrition is zero because that value cannot be represented by the component schema. Add the icon, use modifiers, and animation your client item needs. The helper writes registry data and does not add server behavior.

`ItemComponents::forArmor(Armor $armor)` derives durability, wearable slot, protection, max stack size, and fire resistance from the native armor object. It maps Axolotl-MP's head, chest, legs, and feet slots. For other wearable items, use `wearable()` directly. Armor toughness is not part of this preset.

`ItemComponents::forDurable(Durable $item)` derives the maximum durability and adds `minecraft:fire_resistant` only when the native item is fireproof. It does not add server behavior or infer attack damage.

`ItemComponents::forTool(Tool $tool)` derives the tool's attack damage, maximum durability, and native fire resistance. It does not infer hand rendering, digger block tags, or mining speed because those values depend on the client item design, target blocks, and enchantments.

| Helpers | Encoded data and limits |
| --- | --- |
| `icon()`, `maxStackSize()` | The icon writes a texture key. Stack size writes the item property as an integer and component as a byte. It accepts 1 through 99 and cannot exceed the native item limit. |
| `blockReference()` | Writes the captured `minecraft:block` identifier as a string. It does not register the block or its server-side item mapping. |
| `blockPlacer()` | Writes the captured block name string and byte flags. `useOn` accepts block identifier strings or `BlockPlacerTarget` values. `block()` writes a name-only descriptor; `withStates()` maps boolean, integer, string, and backed-enum values to `ByteTag`, `IntTag`, and `StringTag`; `matchingTags()` writes a tag-only descriptor with empty name and state fields. Empty `useOn` remains `TAG_End`. If `replaceBlockItem` is true, the item and block identifiers must match. Captures and protocol tests verify encoding, not filter matching or placement behavior. |
| `miningSpeed()`, `itemTags()` | Mining speed is a `FloatTag` property. Item tags write string lists in both captured locations. `ItemTagId` names captured vanilla values and `PLANKS`, which has native matcher coverage. These constants do not imply server recipe membership. Mining speed has no verified Axolotl-MP tool behavior. |
| `frameCount()` | Writes the captured `frame_count` property as an `IntTag`. Client animation behavior is unverified. |
| `allowOffHand()`, `liquidClipped()`, `shouldDespawn()`, `stackedByData()` | Write captured boolean item properties as `ByteTag` values. These registry properties do not add server-side item behavior. |
| `enchantable()` | Writes the slot as a string, the property value as an integer, and the component value as a byte from 0 through 127. The exact-target Bedrock 1.26.60 schema values are available as `EnchantableSlot` constants and through `EnchantableSlot::values()`; unsupported values such as `hammer` throw before serialization. |
| `cooldown()` | Writes string category/type fields and a float duration. Categories are caller-defined. `ItemCooldownType::ATTACK` and `USE` are observed examples. |
| `displayName()` | Writes `minecraft:display_name.value` as a `StringTag`. The captured vanilla value establishes the wire type, not custom item rendering. |
| `attackDamage()`, `maxDurability()` | Attack damage is an `IntTag` property and a `ShortTag` component value from 0 through 32767. Durability and optional damage-chance bounds are integers. |
| `fuel()`, `compostable()` | Fuel duration is a float and does not make an item burn. Implement `Item::getFuelTime()` for Axolotl-MP furnace behavior. Composting accepts a whole percentage from 1 through 100 as a byte and does not add composter behavior. |
| `dyeable()` | Writes the captured default RGB color as three `IntTag` values. This differs from the hex string in Add-On JSON and does not implement server-side dye handling. |
| `projectile()`, `record()`, `publisherOnUseOn()` | Projectile data is a string plus float and does not launch a projectile. Record data is integer, float, and string. Captured comparator values 14 and 15 are preserved. `publisherOnUseOn()` writes the captured `autoSucceedOnClient` field as a byte. Client behavior remains unverified. Axolotl-MP's jukebox maps its closed `RecordType` enum to built-in sounds. |
| `piercingWeapon()` | Uses `ItemFloatRange` for the captured `reach` and `creative_reach` float pairs, plus a float `hitbox_margin`. Client combat behavior remains unverified. |
| `kineticWeapon()` | Uses `KineticWeaponComponent`, `KineticWeaponConditions`, and `ItemFloatRange` for the captured nested spear data. Durations and delay are `ShortTag`; measurements are `FloatTag`. Client behavior remains unverified. |
| `camera()` | Uses `CameraComponent` to write the six captured camera fields as `FloatTag`s. Client behavior remains unverified. |
| `useModifiers()` | Keeps its existing duration and movement defaults. Optional capture fields write `emit_vibrations` as a byte and `start_sound` and `start_using` as strings. Passing `false` is preserved as a byte zero. |
| `swingDuration()`, `swingSounds()` | Writes a float duration and caller-defined hit/miss sound strings. These fields do not implement server-side attack behavior. |
| `bundleInteraction()`, `storageItem()`, `storageWeightLimit()`, `storageWeightModifier()` | Writes captured slot counts, flags, and integer weights. Exact-target BDS capture confirms non-empty `allowed_items` and `banned_items` as `List<Compound>` entries with `name: String`; empty lists use `TAG_End`. Axolotl-MP does not implement bundle storage behavior. |
| `repairable()` | `RepairItem` builds item-name descriptors and a caller-defined repair Molang query. `RepairAmountQuery` names two captured vanilla queries. This component does not implement server-side repair behavior. |
| `seed()` | Writes crop result and planting rules as captured strings, string lists, and a byte. `SeedPlantingFace` names observed `up` and `down` values while allowing other strings. This component does not implement custom server planting. |
| `handEquipped()`, `fireResistant()`, `canDestroyInCreative()`, `glint()` | Write boolean registry fields. These values do not replace Axolotl-MP item behavior. |
| `digger()`, `throwable()`, `food()`, `forFood()`, `forDurable()`, `forTool()`, `forArmor()`, `useModifiers()`, `useAnimation()`, `wearable()` | Build common digger, use, food, durability, and wearable data. `forFood()` derives food data from an Axolotl-MP `Food`. `forDurable()` derives durability from a `Durable`. `forTool()` derives attack damage and durability from a native `Tool`. `forArmor()` derives wearable data from an Axolotl-MP `Armor`. Use native item classes for server behavior. `WearableSlot` and `ItemUseAnimation` expose observed values. Use `component()` for newer string animation values. |

Use `component()` and `itemProperty()` for schemas not covered by the typed helpers. They preserve the supplied NBT tag type and reject duplicate keys but do not validate every Bedrock schema.

## BlockRegistry

`register(BlockDefinition $definition) : int` registers a block and returns the server block type ID. `BlockDefinition::fullCube()` creates a full-cube block definition and defaults the texture key to the identifier. Use `BlockPalette::fullCube($textureKey)` when you want to construct the palette separately. `BlockPalette::fullCubeFaces()` assigns textures per face and `withStateProperties()` adds client property enums from nonempty, ordered lists of NBT tags that all use the same tag type. `BlockPalette::withCustomGeometry()` replaces the geometry payload while preserving material instances. Use `BlockPalette::fromNbt()` when client palette data needs other custom fields.

`BlockComponentId` and `BlockPaletteKey` provide constants for the common block component identifiers and palette keys. `BlockPalette::fromNbt()` remains the extension point for additional Bedrock schemas.

`BlockStateSchema::create($identifier, $className, $factory)` builds a stateful `BlockDefinition` from typed `boolean()`, `integer()`, `string()`, and `backedEnum()` properties. Each property provides typed read and write callbacks. Integer, string, and backed-enum properties also declare their allowed values. Integer states and integer-backed enums must fit the signed 32-bit `IntTag` range. Backed enums map to `IntTag` or `StringTag` from their declared backing type. `clientStateOrder()` remains explicit because it is protocol metadata. The schema validates every combination and generates palette values plus serialization callbacks with the correct NBT tag types. Use direct `BlockDefinition` callbacks for state layouts outside these property types.

Use `lightable($propertyName)` when the block class implements Axolotl-MP's `Lightable` interface. It maps `isLit()` and `setLit()` to a boolean property. Registration's state round-trip check rejects a factory that returns a block without the interface. Add both boolean values to `clientStateOrder()` in the order declared by the client pack.

Use `BlockStateSchema::horizontalFacing()` when your callbacks read and write Axolotl-MP's native facing integers. It serializes only the four horizontal directions as Bedrock cardinal direction strings. `HorizontalFacingStateValue` exposes those values and the conversion helpers for other typed schemas.

`SlabBlockDefinitionFactory::create()` maps Axolotl-MP's native `SlabType` values to one caller-defined string state. Pass the custom `Slab` subclass, ID factory, palette, and the exact state order declared by the client pack. Customies builds the schema and state callbacks. Axolotl-MP supplies the server slab behavior. The factory does not generate client geometry or state permutations.

`StairBlockDefinitionFactory::create()` maps native stair facing, upside-down, and corner properties to caller-named client states. Pass a typed `StairBlockState` client order. `StairBlockState::all()` returns the 40 combinations in the documented Customies order, and the state value constants match Axolotl-MP's native mappings. Customies builds the schema and callbacks. Axolotl-MP supplies the server stair behavior. The factory does not generate client geometry or state permutations.

`FenceBlockDefinitionFactory::create()` maps an Axolotl-MP `Fence`'s north, east, south, and west connections to caller-named boolean client states. `FenceBlockState::all()` returns the 16 combinations in a stable order. Customies builds the palette properties and state callbacks. Axolotl-MP supplies server connection and collision behavior. The factory does not generate client models or permutations.

`HorizontalConnectableBlockDefinitionFactory::create()` provides the same connection mapping for any Axolotl-MP `Block` that implements `HorizontalConnectable`, such as `GlassPane` through `Thin`. `HorizontalConnectionBlockState::all()` returns the 16 boolean combinations. `FenceBlockDefinitionFactory` is a fence-specific wrapper around the generic factory.

`FenceGateBlockDefinitionFactory::create()` maps an Axolotl-MP `FenceGate`'s facing, open, and in-wall state to caller-named client properties. `FenceGateBlockState::all()` returns the 16 combinations in a stable order. Customies builds the palette properties and state callbacks. Axolotl-MP supplies server placement, interaction, wall checks, and collision behavior. The factory does not generate client models or permutations.

`DoorBlockDefinitionFactory::create()` maps an Axolotl-MP `Door`'s facing, upper half, hinge side, and open state to caller-named client properties. `DoorBlockState::all()` returns the 32 combinations in a stable order. Customies builds the palette properties and state callbacks. Axolotl-MP supplies server placement, interaction, paired-half breaking, and collision behavior. The factory does not generate client models or permutations.

`HorizontalFacingBlockDefinitionFactory::create()` maps any Axolotl-MP block implementing `HorizontalFacing` to one caller-named string state. `HorizontalFacingBlockState::all()` returns north, east, south, west. Customies builds the palette property and state callbacks. The underlying block class remains responsible for server behavior.

`TrapdoorBlockDefinitionFactory::create()` maps an Axolotl-MP `Trapdoor`'s facing, top half, and open state to caller-named client properties. `TrapdoorBlockState::all()` returns the 16 combinations in a stable order. Customies builds the palette properties and state callbacks. Axolotl-MP supplies server placement, interaction, support, and collision behavior. The factory does not generate client models or permutations.

`LeverBlockDefinitionFactory::create()` maps native `LeverFacing` and activation to caller-named client properties. Its facing values match the pinned Axolotl-MP `ValueMappings`, and `LeverBlockState::all()` returns all 16 combinations in native enum order. Axolotl-MP supplies server placement and interaction. Client rendering and redstone behavior for a custom lever identity remain unverified.

`ButtonBlockDefinitionFactory::create()` maps an Axolotl-MP `Button`'s six-way facing and pressed state to caller-named properties. Facing values follow the pinned `AnyFacing` conversion. `ButtonBlockState::all()` returns 12 combinations in a stable order. Palette facing values are integers and pressed values are booleans. Custom rendering and interaction remain unverified.

`HopperBlockDefinitionFactory::create()` maps facing and powered state for an Axolotl-MP `Hopper` subclass. It excludes upward facing and follows the pinned `facingExceptUp` mapping. `HopperBlockState::all()` returns ten combinations. The factory does not add inventory transfer or client behavior.

`FurnaceBlockDefinitionFactory::create()` maps horizontal facing and the Axolotl-MP `Furnace` lit state to caller-named properties. `FurnaceBlockState::all()` returns eight combinations in north, east, south, west order, with unlit before lit. The helper maps state data only. It does not register a custom furnace tile or generate client geometry and permutations. The independent [FurnaceBlock example](../../examples/plugins/FurnaceBlock/README.md) binds Axolotl-MP's registered `NormalFurnace` tile through `BlockIdentifier`.

`WallBlockDefinitionFactory::create()` maps a native `Wall` post flag and four connection values to caller-named properties. `WallBlockState::all()` returns all 162 schema combinations. The independent [WallBlock example](../../examples/plugins/WallBlock/README.md) maps Axolotl-MP's current `none` and `short` connection states to pack geometry. The server does not currently calculate `tall` connections, and retail-client rendering remains unverified.

`HopperBlockDefinitionFactory::create()` maps a native `Hopper` facing and powered state to caller-named properties. `HopperBlockState::all()` returns ten combinations. The independent [HopperBlock example](../../examples/plugins/HopperBlock/README.md) binds Axolotl-MP's registered hopper tile, which exposes an inventory but does not implement item transfer or redstone behavior.

`LanternBlockDefinitionFactory::create()` maps an Axolotl-MP `Lantern` subclass's hanging state to a caller-named boolean property. `LanternBlockState::all()` lists floor placement before ceiling placement. The vanilla mapping names this state `hanging`, exposed as `VANILLA_STATE_HANGING`, but a custom palette property must use a namespaced identifier. The factory does not create resource-pack geometry or establish client rendering.

`CropBlockDefinitionFactory::create()` maps an Axolotl-MP `Crops` block to a caller-named state and defaults the maximum age and client state order to the native crop values. Custom state names must remain namespaced. `AgeableBlockDefinitionFactory::create()` remains available for other `Ageable` blocks and custom maximum ages. Both serialize age as an integer state and leave growth behavior to the Axolotl-MP block. The [NetherWartBlock example](../../examples/plugins/NetherWartBlock/README.md) demonstrates the generic factory on a `NetherWartPlant`.

`BlockDefinition::customGeometry()` builds a single-state definition from the identifier, block factory, model identifier, and named `BlockMaterialInstance` values. The [FlowerBlock example](../../examples/plugins/FlowerBlock/README.md) uses a cutout material. The [GrassPathBlock example](../../examples/plugins/GrassPathBlock/README.md) maps top, side, and bottom materials to a native lowered collision shape. Use `BlockPalette::customGeometry()` directly when composing a stateful palette. Retail-client rendering is unverified.

`SaplingBlockDefinitionFactory::create()` maps an Axolotl-MP `Sapling` subclass's ready flag to a caller-named boolean state. `SaplingBlockState::all()` lists unready before ready. The vanilla mapping names this state `age_bit`, exposed as `VANILLA_STATE_AGE_BIT`. A custom property must use a namespaced identifier. Native random growth and bonemeal behavior remains in Axolotl-MP's `Sapling` class and its selected `SaplingType`.

`LeavesBlockDefinitionFactory::create()` maps native `Leaves::isNoDecay()` to a persistent boolean and `Leaves::isCheckDecay()` to an update boolean. `LeavesBlockState::all()` returns all four combinations in a stable order. The vanilla property names `persistent_bit` and `update_bit` are exposed as constants. Axolotl-MP retains leaf decay and drops. Client rendering remains unverified.

`PillarBlockDefinitionFactory::create()` maps an Axolotl-MP `PillarRotation` block's native axis to a caller-named string property. `PillarBlockState::all()` lists X, Y, then Z using Bedrock's axis value order. Constants expose the vanilla state name `pillar_axis` and its `x`, `y`, and `z` values. Client rendering remains unverified.

`WallBlockDefinitionFactory::create()` maps an Axolotl-MP `Wall` subclass's post flag and north, south, west, and east connection values. `WallBlockState::all()` returns 162 combinations in a stable order. Connection values use Axolotl-MP's `WallConnectionType`, with `null` representing no connection. The factory maps `none`, `short`, and `tall` as string states. Axolotl-MP's native neighbor recalculation currently produces short connections only. Client rendering remains unverified.

`BlockTypeTagSet::of()` creates an immutable, namespaced set of server-side tags for Axolotl-MP's `BlockTypeInfo`. Use `with()` to add tags and `toArray()` to pass them to the native constructor. These runtime tags are independent from the client palette NBT.

`BlockPalette::withBlockTags(string ...$tags)` adds the captured `blockTags` string list at the palette root. It requires a nonempty list of unique namespaced identifiers. `BlockTagId` provides the captured `PICKAXE_ITEM_DESTRUCTIBLE` and `SHEARS_ITEM_DESTRUCTIBLE` vanilla values. Caller-defined tags remain accepted, but client effects are unverified.

`BlockPalette::withMaterialInstances(array $materials)` replaces the current material component with the captured `mappings` and `materials` compounds. Pass a nonempty map of material names to `BlockMaterialInstance` values. Use `BlockMaterialInstance::opaque()` or `alphaTestSingleSided()` for the captured render methods, or use the constructor when optional fields are needed. The instance writes `ambient_occlusion` as a float, `packed_bools` as an opaque signed byte, and `render_method`, `texture`, and `tint_method` as strings when provided. It validates byte representability when constructed. The captured mappings compound is empty. Client rendering is unverified.

`BlockPermutation::withMaterialInstances(array $materials)` writes the same captured material map under that permutation's `components`. This avoids constructing the nested NBT manually. Packet serialization is covered. Conditional client rendering remains unverified.

`BlockPermutation::withCustomGeometry(string $geometryIdentifier, string $culling = "")` writes the captured geometry component under that permutation's `components`. The geometry identifier is caller-defined. The optional culling value is empty or a namespaced identifier. Client rendering remains unverified.

`BlockPalette::withPermutations(BlockPermutation ...$permutations)` adds the captured root-level compound list. Each `BlockPermutation` contains a condition string and nested component compound. `BlockStateCondition::equals()` builds captured integer or string equality terms and boolean terms written as Molang `true` or `false`, following [Microsoft's block state example](https://github.com/MicrosoftDocs/minecraft-creator/blob/main/creator/Reference/Content/BlockReference/Examples/BlockStatesAndPermutations.md). `allOf()` joins terms with `&&`. Unsupported condition syntax can still be supplied through raw palette NBT. Client behavior is unverified.

`BlockPermutation::withTransformation(BlockTransformation $transformation)` adds the captured `minecraft:transformation` component with rotation fields as signed 32-bit `IntTag` values, pivot, scale, and translation fields as `FloatTag`, and the version flag as the only observed `ByteTag` value, zero. The helper validates the integer range and defaults to identity values. Client transformation behavior remains unverified.

`BlockPalette::withCustomGeometry(string $geometryIdentifier, string $culling = "")` replaces `minecraft:geometry` with the captured protocol 2225 compound shape and preserves other palette components. The geometry identifier is caller-defined. The optional culling value is empty or a namespaced identifier. Client rendering is unverified.

`BlockPalette::customGeometry(string $geometryIdentifier, array $materials, string $culling = "")` creates a palette with the captured custom geometry and named `BlockMaterialInstance` values. It is a shortcut for model palettes that do not need full-cube defaults. Client rendering is unverified.

`BlockPalette::supportShape(BlockSupportShape::STAIR)` writes the captured support shape string. The enum exposes only values observed in the versioned BedrockData capture.

`BlockPalette::destructibleByMining(float $value)` writes `minecraft:destructible_by_mining.value` as a `FloatTag`, matching the protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt). This registry value does not configure Axolotl-MP's server-side break time, which comes from the block's `BlockBreakInfo`. Client behavior is unverified.

`BlockPalette::redstoneConductivity(bool $allowsWireToStepDown, bool $redstoneConductor)` writes both captured values as `ByteTag` fields. It only adds client palette data and does not enable server-side redstone behavior. Client behavior is unverified.

`BlockPalette::precipitationInteractions(BlockPrecipitationBehavior $behavior)` writes the captured `precipitation_behavior` string. The enum contains observed values `none` and `snowlogging`, and is not exhaustive. Client behavior is unverified.

`BlockPalette::destructionParticles(int $particleCount, string $texture, BlockParticleTintMethod $tintMethod)` writes `particle_count` as an `IntTag` and `texture` and `tint_method` as `StringTag`s. The enum contains the observed `none` tint method only and is not exhaustive. Client behavior is unverified.

`BlockPalette::connectionRule(string $acceptsConnectionsFrom, BlockConnectionDirection ...$enabledDirections)` writes the captured target string and a list of direction strings. `BlockConnectionTarget::NONE` names the observed `none` value. `BlockConnectionDirection` exposes the four captured directions. The target remains a string for caller-defined values. Client behavior is unverified.

`BlockPalette::replaceable()` adds the empty `minecraft:replaceable` compound from the protocol 2225 capture. Client behavior is unverified.

`BlockPalette::selectionBox(bool $enabled, Vector3 $origin, Vector3 $size)` writes `enabled` as a `ByteTag` and each vector as a three-value `FloatTag` list. Coordinates are serialized as provided. The helper does not change Axolotl-MP block interaction. Client behavior is unverified.

`BlockPalette::collisionBox(bool $enabled, BlockPaletteCollisionBox ...$boxes)` writes the captured byte flag and a list of min/max float compounds. Each `BlockPaletteCollisionBox` copies finite, ordered bounds from two `Vector3` values. Coordinates are not scaled. An empty box list is encoded with `TAG_End`, matching the capture. Client behavior and coordinate units are unverified.

`BlockPalette::liquidDetection(BlockLiquidDetectionRule ...$rules)` writes a nonempty `detectionRules` list. Each rule uses three `ByteTag` booleans and two `StringTag` values. `BlockLiquidType` and `BlockLiquidTouchBehavior` expose observed values only, not exhaustive allowlists. Client behavior, including multiple rules, is unverified.

`BlockPalette::withComponent(string $identifier, Tag $value)` adds a single cloned component value, validates its namespaced identifier, and rejects duplicates. It leaves component schema validation to the caller. Use `fromNbt()` to provide complete palette data.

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

## EntitySpawnEggFactory

`EntitySpawnEggFactory::forEntity(string $displayName, Closure(Location) : Entity $createEntity) : Closure(int) : SpawnEgg` creates an item factory for Axolotl-MP's native `SpawnEgg` behavior. The callback receives the spawn `Location`. Pass the returned closure to `ItemDefinition::factory`, then register the item through `ItemRegistry`. The entity must already be registered with `EntityRegistry` if it needs chunk persistence. The helper does not create client assets or an Add-On behavior definition.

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

`ShapedRecipeFactory::fromPattern(array $pattern, array $ingredientsBySymbol, array $results) : ShapedRecipe` creates Axolotl-MP's native shaped recipe from one to three equal-width strings. Each non-space printable ASCII symbol needs one mapped `Item`, `Block`, or `RecipeIngredient`. Missing or unused mappings and air ingredients are rejected. Spaces are empty cells, and empty outer rows and columns are trimmed.

```php
$recipe = ShapedRecipeFactory::fromPattern(
	[" A ", " S ", " S "],
	["A" => VanillaItems::AMETHYST_SHARD(), "S" => VanillaItems::STICK()],
	[$customOutput],
);
```

`ShapedRecipeFactory::fromGrid(array $grid, array $results) : ShapedRecipe` is available when recipe cells are built by position at runtime. The grid accepts one to three equal-width rows and columns. Each cell accepts an `Item`, `Block`, `RecipeIngredient`, or `null`. Items and blocks become native `ExactRecipeIngredient` instances, while `VanillaItems::AIR()` and `null` represent empty cells. Empty outer rows and columns are trimmed, and the grid must contain at least one ingredient. Both methods require a nonempty result list without air items.

```php
$recipe = ShapedRecipeFactory::fromGrid([
	[VanillaItems::AIR(), VanillaItems::IRON_INGOT(), VanillaItems::AIR()],
	[VanillaItems::AIR(), VanillaBlocks::STONE(), VanillaItems::AIR()],
	[VanillaItems::AIR(), VanillaItems::AIR(), VanillaItems::AIR()]
], [$customOutput]);
$craftingManager->registerShapedRecipe($recipe);
```

## ShapelessRecipeFactory

`ShapelessRecipeFactory::fromIngredients(array $ingredients, array $results, ShapelessRecipeType $type = ShapelessRecipeType::CRAFTING) : ShapelessRecipe` creates Axolotl-MP's native shapeless recipe. Ingredients must be a nonempty list of up to nine `Item`, `Block`, or `RecipeIngredient` values. Items and blocks become exact ingredients. Results must be a nonempty list of non-air items. Use the native recipe type enum for supported recipe categories. Matching and registration remain in Axolotl-MP's `CraftingManager`.

`RecipeIngredientFactory::byItemTag(string $tag) : RecipeIngredient` creates a native item-tag matcher after validating the tag identifier. Server matching is limited to members in Axolotl-MP's item tag map, and Customies does not register custom tag membership. `RecipeIngredientFactory::metadataWildcard(Item $item) : RecipeIngredient` matches the serialized item ID and ignores metadata. Axolotl-MP marks this wildcard matcher as an internal compatibility hack. Retail-client recipe behavior remains unverified.

`RecipeIngredientFactory::exact(Item|Block $source) : ExactRecipeIngredient` rejects items with named NBT because Bedrock recipe input descriptors do not carry an NBT predicate. Axolotl-MP's native exact matcher may compare named NBT on the server, which would not match the client descriptor. A caller-supplied native `RecipeIngredient` is preserved by the recipe factories and remains responsible for client compatibility.

## FurnaceRecipeFactory

`FurnaceRecipeFactory::fromIngredient(Item|Block|RecipeIngredient $ingredient, Item $result) : FurnaceRecipe` creates Axolotl-MP's native furnace recipe. Items and blocks become exact ingredients, supplied native ingredients keep their matching behavior, and the result must not be air. Register it with the native manager for the intended furnace type:

```php
$recipe = FurnaceRecipeFactory::fromIngredient(VanillaItems::RAW_COPPER(), $customOutput);
$craftingManager->getFurnaceRecipeManager(FurnaceType::FURNACE)->register($recipe);
```

Retail-client recipe display remains unverified.

## PotionTypeRecipeFactory

`PotionTypeRecipeFactory::fromItems(Item $input, Item $ingredient, Item $output) : PotionTypeRecipe` creates an Axolotl-MP brewing recipe with exact item ingredients. Air items and ingredient stacks are rejected by Axolotl-MP's native exact ingredient. Register the result with `CraftingManager::registerPotionTypeRecipe()`. Exact ingredients keep the recipe within the item descriptor shape supported by Axolotl-MP's potion packet converter.

Retail-client brewing behavior remains unverified.

## PotionContainerChangeRecipeFactory

`PotionContainerChangeRecipeFactory::fromItems(Item $input, Item $ingredient, Item $output) : PotionContainerChangeRecipe` creates Axolotl-MP's native potion container-change recipe. It resolves the input and output IDs through the native item serializer and converts the ingredient to an exact recipe ingredient. Air inputs or outputs are rejected, and native serializers reject unsupported item types. Axolotl-MP builds the result by retaining serialized input metadata and NBT while changing its item ID, so use compatible input and output item types. Retail-client brewing behavior remains unverified.

## Registration lifecycle

All registration methods are synchronous startup operations. Customies closes its registration window when the server first sends a `ResourcePackStackPacket`, `StartGamePacket`, `ItemRegistryPacket`, or `AvailableActorIdentifiersPacket`. Late registrations throw `LogicException` rather than creating partial client state.
