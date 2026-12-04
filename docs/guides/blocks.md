# Custom blocks and permutations

`BlockRegistry::register()` accepts a `BlockDefinition`. Customies connects the server block class to Axolotl-MP's runtime state registry, block item mapping, saved-state handlers, item parser, block palette, and block translator. The Bedrock palette and server `Block` must describe compatible states.

Customies clones the factory result before using it as the internal prototype. If a custom block stores mutable object properties, implement `__clone()` so cloned parser items and registry lookups do not share those values.

The factories below map native Axolotl-MP states into the Bedrock palette. They do not create resource-pack geometry or state permutations. This guide covers server behavior and palette serialization. Client rendering and interaction are outside its scope. See the [capability reference](../reference/capabilities.md) for current limits.

## Single-state blocks

Previously, even a single-state block required separate state callbacks and palette data:

```php
$blocks->register($identifier, $factory, $serializeState, $deserializeState, $paletteNbt, null, $creativeInfo);
```

`BlockDefinition` keeps those values together and supplies default state callbacks when they are unnecessary.

For a single-state full cube, use `BlockPalette::fullCube()` and omit state callbacks. Customies supplies the single-state serializer and deserializer.

```php
$blocks->register(new BlockDefinition(
	identifier: "example:red_die",
	factory: static fn(int $typeId) : RedDieBlock => new RedDieBlock(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube("example:red_die"),
	creativeInfo: new CreativeInventoryInfo(CreativeCategory::NATURE)
));
```

Use `withCustomGeometry()` to replace the geometry payload on a palette while keeping its material instances:

```php
$palette = BlockPalette::fullCube("example:stone_slab")
    ->withCustomGeometry("geometry.example.stone_slab");
```

The helper writes the captured geometry compound and accepts the resource-pack geometry identifier as caller-defined data. The resource pack must supply the referenced model. Use `withMaterialInstances()` for the captured named material form:

```php
$palette = BlockPalette::fullCube("example:mushroom")
    ->withMaterialInstances([
        "small" => BlockMaterialInstance::alphaTestSingleSided(texture: "example:mushroom_small"),
    ]);
```

When building a model palette from scratch, `BlockPalette::customGeometry()` combines the geometry and named material components without creating full-cube defaults:

```php
$palette = BlockPalette::customGeometry(
    geometryIdentifier: "geometry.example.flower",
    materials: [
        "flower" => BlockMaterialInstance::alphaTestSingleSided("example:flower"),
    ],
);
```

For a single-state block definition, `BlockDefinition::customGeometry()` combines the identifier, block factory, model identifier, materials, and optional creative category. Use `BlockPalette::customGeometry()` directly when composing a stateful palette.

Use `BlockMaterialInstance::opaque()` or `alphaTestSingleSided()` for the captured render methods. Use the constructor when you need captured ambient occlusion, opaque `packed_bools`, or tint fields. `withMaterialInstances()` writes an empty mappings compound and replaces the full-cube material entry. Use `BlockPalette::fromNbt()` for custom mappings or palette structures not modeled here.

Use the same typed material map for a state-specific permutation:

```php
$litPermutation = BlockPermutation::when(BlockStateCondition::equals("example:lit", true))
	->withMaterialInstances([
		"lit" => BlockMaterialInstance::opaque("example:lamp_lit"),
	]);
```

This writes the captured material component shape under the permutation's `components`. Packet serialization is covered.

Use `BlockPermutation::withCustomGeometry()` to select a geometry for one state:

```php
$bottomSlab = BlockPermutation::when(BlockStateCondition::equals("slab_type", "bottom"))
    ->withCustomGeometry("geometry.example.stone_slab_bottom", "example:culling.stone_slab_bottom");
```

This writes the captured `minecraft:geometry` compound inside the permutation. The geometry identifier is caller-defined. The optional culling value is empty or a namespaced identifier. BedrockData's [shelf mushroom capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.snbt) contains this component in both the root palette and state permutations. Packet serialization is covered.

Build captured conditional palette permutations with `BlockStateCondition` and `BlockPermutation`:

```php
$palette = BlockPalette::fullCube("example:shelf")
    ->withPermutations(
        BlockPermutation::when(BlockStateCondition::allOf(
            BlockStateCondition::equals("growth", 0),
            BlockStateCondition::equals("minecraft:cardinal_direction", "south"),
        ))->withTransformation(new BlockTransformation(rotationY: 2)),
    );
```

The condition builder accepts captured integer and string equality terms plus boolean equality terms written as Molang `true` or `false`, as shown in [Microsoft's block state example](https://github.com/MicrosoftDocs/minecraft-creator/blob/main/creator/Reference/Content/BlockReference/Examples/BlockStatesAndPermutations.md). `allOf()` joins terms with `&&`. This builds the captured root-level permutation list shape, but does not verify how a client applies it. `BlockTransformation` writes the captured rotation fields as integers and pivot, scale, and translation fields as floats. Its version flag uses the only observed byte value, zero.

## State model

Generate every valid server state from the initial block with `generateStatePermutations()`. For boolean, integer, string, and backed-enum properties, use [`BlockStateSchema`](../reference/api.md#blockregistry) to build palette properties and state callbacks. Its `clientStateOrder()` remains explicit because it is protocol metadata and must list every state combination exactly once. See the [BlockPermutations registration](../../examples/plugins/BlockPermutations/src/ExampleContent.php) for a Boolean-state example. For a layout the schema cannot express, supply `serializeState`, `deserializeState`, and `clientStateOrder` directly to `BlockDefinition`, and define matching state names and values in the palette `properties` list. The block factory must return one of the generated states.

```mermaid
flowchart TD
    Factory["Default block factory"] --> Generate["Generate valid server states"]
    Generate --> Serialize["Serialize each state"]
    Serialize --> RoundTrip["Deserialize and verify state round trips"]
    Generate --> ClientOrder["Map states to client metadata order"]
    Palette["Palette properties and components"] --> Match["Check palette against generated states"]
    RoundTrip --> Register["Validate and register native block data"]
    ClientOrder --> Register
    Match --> Register
```

Client state order is protocol metadata. It does not by itself make block materials change when a state changes. The BlockPermutations example exposes a server Boolean and matching palette enum, but keeps the same face textures for both states. It demonstrates state serialization and static per-face materials, not state-dependent rendering.

## Archetype examples

Use the [API reference](../reference/api.md#blockregistry) for factory signatures and state ordering. Each example source shows registration; its README covers installation and pack assets.

| Workflow | Registration and setup | Native behavior and pack scope |
| --- | --- | --- |
| Slab | [Code](../../examples/plugins/SlabBlock/src/ExampleContent.php) · [README](../../examples/plugins/SlabBlock/README.md) | Axolotl-MP handles placement and merging. The pack supplies bottom, top, and double models. |
| Stair | [Code](../../examples/plugins/StairBlock/src/ExampleContent.php) · [README](../../examples/plugins/StairBlock/README.md) | Axolotl-MP handles placement and corner updates. The pack supplies state geometry. |
| Fence | [Code](../../examples/plugins/FenceBlock/src/ExampleContent.php) · [README](../../examples/plugins/FenceBlock/README.md) | Axolotl-MP handles connections and collision. The pack supplies connection geometry. |
| Thin connectable block | [Code](../../examples/plugins/GlassPaneBlock/src/ExampleContent.php) · [README](../../examples/plugins/GlassPaneBlock/README.md) | HorizontalConnectableBlockDefinitionFactory maps native flags. The pack supplies each connection model. |
| Fence gate | [Code](../../examples/plugins/FenceGateBlock/src/ExampleContent.php) · [README](../../examples/plugins/FenceGateBlock/README.md) | Axolotl-MP handles placement, interaction, wall checks, and collision. |
| Door | [Code](../../examples/plugins/DoorBlock/src/ExampleContent.php) · [README](../../examples/plugins/DoorBlock/README.md) | Axolotl-MP handles paired halves, placement, interaction, breaking, and collision. |
| Trapdoor | [Code](../../examples/plugins/TrapdoorBlock/src/ExampleContent.php) · [README](../../examples/plugins/TrapdoorBlock/README.md) | Axolotl-MP handles placement, interaction, support, and collision. |
| Horizontal facing | [Code](../../examples/plugins/LadderBlock/src/ExampleContent.php) · [README](../../examples/plugins/LadderBlock/README.md) | Maps native facing. The pack supplies four directional models. |
| Pillar axis | [Code](../../examples/plugins/PillarBlock/src/ExampleContent.php) · [README](../../examples/plugins/PillarBlock/README.md) | Maps native axis; this example keeps one fixed palette material. |
| Button | [Code](../../examples/plugins/ButtonBlock/src/ExampleContent.php) · [README](../../examples/plugins/ButtonBlock/README.md) | Native state mapping only. The example geometry is illustrative; custom client rendering and interaction are unverified. |
| Lever | [Code](../../examples/plugins/LeverBlock/src/ExampleContent.php) · [README](../../examples/plugins/LeverBlock/README.md) | Axolotl-MP handles placement and interaction. The example geometry is illustrative; custom client rendering and redstone behavior are unverified. |
| Lantern | [Code](../../examples/plugins/LanternBlock/src/ExampleContent.php) · [README](../../examples/plugins/LanternBlock/README.md) | Maps native floor and hanging states. The pack supplies conditional geometry. |
| Furnace | [Code](../../examples/plugins/FurnaceBlock/src/ExampleContent.php) · [README](../../examples/plugins/FurnaceBlock/README.md) | The example binds Axolotl-MP's native furnace tile for inventory and smelting. |
| Hopper | [Code](../../examples/plugins/HopperBlock/src/ExampleContent.php) · [README](../../examples/plugins/HopperBlock/README.md) | The native tile exposes an inventory; item transfer and redstone behavior are not implemented. |
| Crop and ageable | [Crop code](../../examples/plugins/CropBlock/src/ExampleContent.php) · [Crop README](../../examples/plugins/CropBlock/README.md); [Nether wart code](../../examples/plugins/NetherWartBlock/src/ExampleContent.php) · [README](../../examples/plugins/NetherWartBlock/README.md) | Axolotl-MP's native blocks own support, growth, and drops. Customies maps age state. |
| Sapling | [Code](../../examples/plugins/SaplingBlock/src/ExampleContent.php) · [README](../../examples/plugins/SaplingBlock/README.md) | The selected native SaplingType owns support, random growth, bonemeal, and structure growth. |
| Leaves | [Code](../../examples/plugins/LeavesBlock/src/ExampleContent.php) · [README](../../examples/plugins/LeavesBlock/README.md) | Axolotl-MP owns decay and the native oak drop table. Override drops for a custom sapling item. |
| Wall | [Code](../../examples/plugins/WallBlock/src/ExampleContent.php) · [README](../../examples/plugins/WallBlock/README.md) | The schema includes tall connections, but Axolotl-MP currently recalculates short only. The example geometry is illustrative. |
| Single-state geometry and lighting | [Flower](../../examples/plugins/FlowerBlock/src/ExampleContent.php) · [Grass path](../../examples/plugins/GrassPathBlock/src/ExampleContent.php) · [Lightable](../../examples/plugins/LightableBlock/src/ExampleContent.php) | BlockDefinition::customGeometry() builds simple visual palettes; native block classes own server behavior. |

The examples demonstrate server registration and package structure. They do not verify retail-client rendering or custom client interactions.
## Server-side block type tags

Axolotl-MP stores server block tags in `BlockTypeInfo`. `BlockTypeTagSet` validates namespaced tags, rejects duplicates, and returns values for the native constructor. Prefer Axolotl-MP's `BlockTypeTags` constants when available.

```php
$typeInfo = new BlockTypeInfo(
    new BlockBreakInfo(1.5),
    BlockTypeTagSet::of(BlockTypeTags::DIRT, "example:custom_soil")->toArray(),
);
```

These tags configure server behavior. They are separate from client palette NBT.

## Client palette components

`BlockPalette` builds client registry data. Its components do not configure Axolotl-MP collision, hardness, friction, or interactions. The [API reference](../reference/api.md#block-palette-components) lists typed helpers, accepted values, NBT types, and behavior limits. The [protocol 2225 component inventory](../maintenance/review-log.md#protocol-2225-block-palette-component-inventory) records the underlying captures and provenance.

The [CustomBlocks example](../../examples/plugins/CustomBlocks/README.md) uses a full cube and one official sample texture. The [BlockPermutations resource pack](../../examples/packs/BlockPermutations_RP/README.md) shows material instances for two server states. It does not implement state-dependent rendering.

## Persistence and lifecycle

Axolotl-MP's global block state serializer stores the custom identifier and state properties. Customies checks your callback round trips while registering the block. Test actual world save and restart in the server runtime when shipping a custom state. Register every permutation before worlds load and never change the state order after worlds have been saved.
