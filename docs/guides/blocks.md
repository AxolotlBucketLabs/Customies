# Custom blocks and permutations

`BlockRegistry::register()` accepts a `BlockDefinition`. Customies connects the server block class to Axolotl-MP's runtime state registry, block item mapping, saved-state handlers, item parser, block palette, and block translator. The Bedrock palette and server `Block` must describe compatible states.

Customies clones the factory result before using it as the internal prototype. If a custom block stores mutable object properties, implement `__clone()` so cloned parser items and registry lookups do not share those values.

The factories below map native Axolotl-MP states into the client palette. They do not create resource-pack geometry or state permutations. Custom block rendering and interaction have not been verified in a retail client. See the [capability reference](../reference/capabilities.md) for the current limits.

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

The helper writes the captured geometry compound and accepts the resource-pack geometry identifier as caller-defined data. It does not create the model asset or establish that a client renders it. Use `withMaterialInstances()` for the captured named material form:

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

This writes the captured material component shape under the permutation's `components`. Packet serialization is covered. Whether a client applies the conditional material map is unverified.

Use `BlockPermutation::withCustomGeometry()` to select a geometry for one state:

```php
$bottomSlab = BlockPermutation::when(BlockStateCondition::equals("slab_type", "bottom"))
    ->withCustomGeometry("geometry.example.stone_slab_bottom", "example:culling.stone_slab_bottom");
```

This writes the captured `minecraft:geometry` compound inside the permutation. The geometry identifier is caller-defined. The optional culling value is empty or a namespaced identifier. BedrockData's [shelf mushroom capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.snbt) contains this component in both the root palette and state permutations. Packet serialization is covered, but client rendering is unverified.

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

Implement `generateStatePermutations()` so every valid server state is generated from the initial block. Your `serializeState` callback must return unique `BlockStateData` for each permutation. `deserializeState` must reconstruct the state using the assigned block type ID. The initial block factory must return one of the generated states.

The palette `properties` list must declare exactly the same properties and values as the generated server states. Each Cartesian combination must exist once. For a multi-state block, pass `serializeState`, `deserializeState`, and `clientStateOrder` to `BlockDefinition`. The order must include every serialized state exactly once. Customies validates uniqueness and order before changing native registries.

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

## Slab archetype

Use `SlabBlockDefinitionFactory` with an Axolotl-MP `Slab` subclass when the block should inherit native half-block collision, placement, merging, and drops. The factory maps `SlabType` to one caller-defined string state and generates the schema and callbacks:

```php
$blocks->register(SlabBlockDefinitionFactory::create(
	identifier: StoneSlab::IDENTIFIER,
	statePropertyName: StoneSlab::STATE_PROPERTY,
	className: StoneSlab::class,
	factory: static fn(int $typeId): StoneSlab => new StoneSlab(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(StoneSlab::IDENTIFIER)
		->withCustomGeometry(StoneSlab::GEOMETRY),
	clientStateOrder: [SlabType::BOTTOM, SlabType::TOP, SlabType::DOUBLE],
));
```

List `clientStateOrder` in the same order as the state values in the client pack. Customies validates that each slab type appears once. The pack still owns its slab geometry and state permutations.

The independent [SlabBlock example](../../examples/plugins/SlabBlock/README.md) connects this factory to `BlockPalette::withPermutations()` and `BlockPermutation::withCustomGeometry()` for bottom, top, and double models. Its plugin and resource pack are covered by Axolotl-MP integration and pack checks. Retail-client rendering remains unverified.

## Stair archetype

Use `StairBlockDefinitionFactory` with an Axolotl-MP `Stair` subclass to map native facing, half, and corner state to three typed client properties. Axolotl-MP's `Stair` supplies server placement, neighbor corner recalculation, collision, and support-face behavior.

```php
$blocks->register(StairBlockDefinitionFactory::create(
	identifier: StoneStair::IDENTIFIER,
	facingPropertyName: StoneStair::FACING_PROPERTY,
	upsideDownPropertyName: StoneStair::UPSIDE_DOWN_PROPERTY,
	cornerPropertyName: StoneStair::CORNER_PROPERTY,
	className: StoneStair::class,
	factory: static fn(int $typeId): StoneStair => new StoneStair(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(StoneStair::IDENTIFIER),
	clientStateOrder: StairBlockState::all(),
));
```

`StairBlockState::all()` returns all 40 combinations in a stable order: north, east, south, west, with lower halves before upper halves and shapes in straight, inner-left, inner-right, outer-left, outer-right order. Use the same order in the client block definition, or pass an explicit list of `StairBlockState` values when the pack uses a different order. `StairBlockDefinitionFactory` exposes constants for the mapped facing and corner strings.

See the independent [StairBlock example](../../examples/plugins/StairBlock/README.md) for all 40 geometry permutations derived from native Axolotl-MP collision boxes. Axolotl-MP provides stair placement and corner updates. Retail-client rendering remains unverified.

## Fence archetype

Use `FenceBlockDefinitionFactory` with an Axolotl-MP `Fence` subclass to map native north, east, south, and west connections to four boolean client states. Axolotl-MP's `Fence` supplies server connection updates and collision boxes.

```php
$blocks->register(FenceBlockDefinitionFactory::create(
	identifier: WoodenFence::IDENTIFIER,
	northPropertyName: WoodenFence::NORTH_PROPERTY,
	eastPropertyName: WoodenFence::EAST_PROPERTY,
	southPropertyName: WoodenFence::SOUTH_PROPERTY,
	westPropertyName: WoodenFence::WEST_PROPERTY,
	className: WoodenFence::class,
	factory: static fn(int $typeId): WoodenFence => new WoodenFence(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(WoodenFence::IDENTIFIER),
	clientStateOrder: FenceBlockState::all(),
));
```

`FenceBlockState::all()` returns all 16 connection combinations in north, east, south, west property order, with `false` before `true` for each property. Keep the client block definition's state values and order identical. The factory builds server state callbacks and palette properties.

See the [FenceBlock example](../../examples/plugins/FenceBlock/README.md) for an independent plugin and matching pack with one geometry for each connection state. Retail-client rendering is not verified.

`HorizontalConnectableBlockDefinitionFactory` provides the same mapping for any Axolotl-MP block that implements `HorizontalConnectable`, including `GlassPane` through `Thin`. Use `HorizontalConnectionBlockState::all()` with its four caller-named connection properties. `FenceBlockDefinitionFactory` remains a fence-specific convenience wrapper. Both helpers map saved server connections and client state order.

## Horizontal-connectable archetype

Use `HorizontalConnectableBlockDefinitionFactory` for a `Thin` subclass such as `GlassPane`. The independent [GlassPaneBlock example](../../examples/plugins/GlassPaneBlock/README.md) maps all 16 connection combinations to custom geometry derived from Axolotl-MP collision boxes. Its original pane texture uses `BlockMaterialInstance::alphaTestSingleSided()`, which supplies a cutout material. It does not demonstrate translucent glass blending. Retail-client rendering remains unverified.

## Fence gate archetype

Use `FenceGateBlockDefinitionFactory` with an Axolotl-MP `FenceGate` subclass to map facing, open, and in-wall state to three typed client properties. Axolotl-MP's class supplies server placement, interaction, wall checks, and collision behavior.

```php
$blocks->register(FenceGateBlockDefinitionFactory::create(
	identifier: OakFenceGate::IDENTIFIER,
	facingPropertyName: OakFenceGate::FACING_PROPERTY,
	openPropertyName: OakFenceGate::OPEN_PROPERTY,
	inWallPropertyName: OakFenceGate::IN_WALL_PROPERTY,
	className: OakFenceGate::class,
	factory: static fn(int $typeId): OakFenceGate => new OakFenceGate(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(OakFenceGate::IDENTIFIER),
	clientStateOrder: FenceGateBlockState::all(),
));
```

`FenceGateBlockState::all()` returns all 16 combinations in north, east, south, west facing order. For each facing, the closed and out-of-wall states come first. Keep the client block definition's values and order identical.

See the independent [FenceGateBlock example](../../examples/plugins/FenceGateBlock/README.md) for all 16 state permutations. Its open geometry is illustrative because Axolotl-MP returns no collision boxes for open gates. Retail-client rendering remains unverified.

## Door archetype

Use `DoorBlockDefinitionFactory` with an Axolotl-MP `Door` subclass to map facing, upper half, hinge side, and open state. Axolotl-MP's `Door` supplies placement of both halves, interaction, collision, and breaking behavior.

```php
$blocks->register(DoorBlockDefinitionFactory::create(
	identifier: CopperDoor::IDENTIFIER,
	facingPropertyName: CopperDoor::FACING_PROPERTY,
	topPropertyName: CopperDoor::TOP_PROPERTY,
	hingeRightPropertyName: CopperDoor::HINGE_RIGHT_PROPERTY,
	openPropertyName: CopperDoor::OPEN_PROPERTY,
	className: CopperDoor::class,
	factory: static fn(int $typeId): CopperDoor => new CopperDoor(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(CopperDoor::IDENTIFIER),
	clientStateOrder: DoorBlockState::all(),
));
```

`DoorBlockState::all()` returns all 32 combinations in facing, half, hinge, open order. Lower halves, left hinges, and closed states come first within each facing. Keep the client block definition's state values and order identical.

See the independent [DoorBlock example](../../examples/plugins/DoorBlock/README.md) for all 32 packet state permutations and 16 geometry variants derived from native door collision boxes. Upper and lower halves share each geometry. Retail-client rendering remains unverified.

## Horizontal-facing blocks

Use `HorizontalFacingBlockDefinitionFactory` for an Axolotl-MP block class that implements `HorizontalFacing`, such as `Ladder`. It maps the native direction to one caller-named string property.

```php
$blocks->register(HorizontalFacingBlockDefinitionFactory::create(
	identifier: CopperLadder::IDENTIFIER,
	propertyName: CopperLadder::FACING_PROPERTY,
	className: CopperLadder::class,
	factory: static fn(int $typeId): CopperLadder => new CopperLadder(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(CopperLadder::IDENTIFIER),
	clientStateOrder: HorizontalFacingBlockState::all(),
));
```

`HorizontalFacingBlockState::all()` returns north, east, south, west. Keep the client block definition's state values and order identical. Axolotl-MP's `Ladder` class supplies server placement, support checks, climbing, and collision behavior.

See the independent [LadderBlock example](../../examples/plugins/LadderBlock/README.md) for a native ladder plugin and four facing geometry variants derived from Axolotl-MP collision boxes. Retail-client rendering remains unverified.

For a custom class that exposes facing callbacks, use `BlockStateSchema::horizontalFacing()` to add the same validated direction mapping to a larger schema.

## Trapdoor archetype

Use `TrapdoorBlockDefinitionFactory` with an Axolotl-MP `Trapdoor` subclass to map facing, top half, and open state. Axolotl-MP supplies server placement, interaction, support, and collision behavior.

```php
$blocks->register(TrapdoorBlockDefinitionFactory::create(
	identifier: BrassTrapdoor::IDENTIFIER,
	facingPropertyName: BrassTrapdoor::FACING_PROPERTY,
	topPropertyName: BrassTrapdoor::TOP_PROPERTY,
	openPropertyName: BrassTrapdoor::OPEN_PROPERTY,
	className: BrassTrapdoor::class,
	factory: static fn(int $typeId): BrassTrapdoor => new BrassTrapdoor(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(BrassTrapdoor::IDENTIFIER),
	clientStateOrder: TrapdoorBlockState::all(),
));
```

`TrapdoorBlockState::all()` returns all 16 combinations in facing, half, open order. Bottom and closed states come first within each facing. Keep the client block definition's values and order identical.

See the independent [TrapdoorBlock example](../../examples/plugins/TrapdoorBlock/README.md) for the native wooden trapdoor, 16 state permutations, and geometry derived from Axolotl-MP collision boxes. Retail-client rendering remains unverified.

## Button archetype

Use `ButtonBlockDefinitionFactory` with an Axolotl-MP `Button` subclass to map six-way facing and pressed state. The facing values follow the pinned Axolotl-MP `AnyFacing` mapping. Define the two client property names in the matching resource-pack block definition.

```php
$blocks->register(ButtonBlockDefinitionFactory::create(
	identifier: CopperButton::IDENTIFIER,
	facingPropertyName: CopperButton::FACING_PROPERTY,
	pressedPropertyName: CopperButton::PRESSED_PROPERTY,
	className: CopperButton::class,
	factory: static fn(int $typeId): CopperButton => new CopperButton(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(CopperButton::IDENTIFIER),
	clientStateOrder: ButtonBlockState::all(),
));
```

`ButtonBlockState::all()` returns the 12 facing and pressed combinations in down, up, north, south, west, east order, with unpressed states first for each facing.

See the independent [ButtonBlock example](../../examples/plugins/ButtonBlock/README.md) for all 12 packet permutations. Its geometry is an illustrative cuboid because Axolotl-MP's native button exposes no collision boxes for deriving client models. Retail-client rendering remains unverified.

## Hopper archetype

Use `HopperBlockDefinitionFactory` with an Axolotl-MP `Hopper` subclass to map facing and powered state. The native mapping excludes upward facing and uses the classic Bedrock integer values for down and the four horizontal directions.

```php
$blocks->register(HopperBlockDefinitionFactory::create(
	identifier: CopperHopper::IDENTIFIER,
	facingPropertyName: CopperHopper::FACING_PROPERTY,
	poweredPropertyName: CopperHopper::POWERED_PROPERTY,
	className: CopperHopper::class,
	factory: static fn(int $typeId): CopperHopper => new CopperHopper(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(CopperHopper::IDENTIFIER),
	clientStateOrder: HopperBlockState::all(),
));
```

`HopperBlockState::all()` returns the ten legal combinations in down, north, south, west, east order, with unpowered states first for each facing. The factory maps state only. The independent [HopperBlock example](../../examples/plugins/HopperBlock/README.md) binds Axolotl-MP's registered hopper tile, which provides an openable inventory. Axolotl-MP currently leaves hopper scheduled updates, redstone, sucking, and item transfer unimplemented.

## Wall archetype

Use `WallBlockDefinitionFactory` to serialize the post flag and four horizontal connection values of an Axolotl-MP `Wall` subclass. `WallBlockState::all()` supplies the complete 162-state schema, including `tall` connection values. The pinned Axolotl-MP wall currently recalculates `none` and `short` connections only. The independent [WallBlock example](../../examples/plugins/WallBlock/README.md) maps those native connection combinations to custom geometry. Its center post and geometry are illustrative, and retail-client rendering remains unverified.

## Furnace archetype

Use `FurnaceBlockDefinitionFactory` to map the facing and lit state of an Axolotl-MP `Furnace` subclass:

```php
$blocks->register(FurnaceBlockDefinitionFactory::create(
    identifier: ExampleFurnace::IDENTIFIER,
    facingPropertyName: ExampleFurnace::FACING_PROPERTY,
    litPropertyName: ExampleFurnace::LIT_PROPERTY,
    className: ExampleFurnace::class,
    factory: static fn(int $typeId): ExampleFurnace => new ExampleFurnace(new BlockIdentifier($typeId)),
    palette: BlockPalette::fullCube(ExampleFurnace::IDENTIFIER),
    clientStateOrder: FurnaceBlockState::all(),
));
```

`FurnaceBlockState::all()` returns every horizontal direction with unlit before lit. The helper maps facing to a cardinal direction string and lit state to a byte-backed boolean property. The resource pack must declare matching properties and value order. The independent [FurnaceBlock example](../../examples/plugins/FurnaceBlock/README.md) binds Axolotl-MP's registered `NormalFurnace` tile through `BlockIdentifier`, so the server uses its existing inventory, fuel, recipe, and smelting logic. This uses a native tile and does not add a Customies tile registry. Retail-client rendering remains unverified.

## Lantern archetype

Use `LanternBlockDefinitionFactory` with an Axolotl-MP `Lantern` subclass to map its hanging state. The native block class supplies placement, support checks, light level, and collision behavior.

```php
$blocks->register(LanternBlockDefinitionFactory::create(
    identifier: CopperLantern::IDENTIFIER,
    hangingPropertyName: CopperLantern::HANGING_PROPERTY,
    className: CopperLantern::class,
    factory: static fn(int $typeId): CopperLantern => new CopperLantern(new BlockIdentifier($typeId)),
    palette: BlockPalette::fullCube(CopperLantern::IDENTIFIER),
    clientStateOrder: LanternBlockState::all(),
));
```

`LanternBlockState::all()` returns the floor and ceiling states in that order. Name the custom palette property with a namespaced identifier such as `example:copper_lantern_hanging`. Axolotl-MP's vanilla state mapping calls the property `hanging`, exposed as `LanternBlockDefinitionFactory::VANILLA_STATE_HANGING`. The factory maps server state to client metadata. The resource pack still defines the block model and its state permutations.

The independent [LanternBlock example](../../examples/plugins/LanternBlock/README.md) uses a captured material map and a conditional geometry permutation for the hanging state. Integration checks native placement state serialization and palette registration. Retail-client rendering remains unverified.

## Lever archetype

Use `LeverBlockDefinitionFactory` with an Axolotl-MP `Lever` subclass to map its facing and activated state. The factory uses the eight `LeverFacing` values and the cardinal direction strings from the pinned server mappings. Axolotl-MP supplies server placement, interaction, and activation state.

```php
$blocks->register(LeverBlockDefinitionFactory::create(
	identifier: BrassLever::IDENTIFIER,
	directionPropertyName: BrassLever::DIRECTION_PROPERTY,
	activatedPropertyName: BrassLever::ACTIVATED_PROPERTY,
	className: BrassLever::class,
	factory: static fn(int $typeId): BrassLever => new BrassLever(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(BrassLever::IDENTIFIER),
	clientStateOrder: LeverBlockState::all(),
));
```

`LeverBlockState::all()` returns all 16 facing and activation combinations in Axolotl-MP's enum order, with inactive states first for each facing.

See the independent [LeverBlock example](../../examples/plugins/LeverBlock/README.md) for all 16 direction and activation permutations. The pack geometry is illustrative because Axolotl-MP exposes no lever collision boxes for deriving client models. Retail-client rendering remains unverified.

Palette state values must match Bedrock's typed state model. Use `ByteTag(0)` or `ByteTag(1)` for booleans, `IntTag` for integers, and `StringTag` for strings. Other numeric NBT tags and boolean byte values outside `0` and `1` are rejected during registration. Axolotl-MP's `BlockStateReader` uses these same types when consumers deserialize states.

Use `BlockStateSchema` to generate those tags, palette enums, and state callbacks from one typed declaration. It supports boolean, integer, string, and backed-enum properties and validates values before serialization. Backed enums serialize as `IntTag` or `StringTag` according to their declared backing type. Declare every client-visible combination in the exact client metadata order. The schema checks that the order contains each valid combination once.

```php
$schema = BlockStateSchema::create(
	ExampleBlock::IDENTIFIER,
	ExampleBlock::class,
	static fn(int $typeId): ExampleBlock => new ExampleBlock(new BlockIdentifier($typeId))
)->boolean(
	"example:charged",
	static fn(ExampleBlock $block): bool => $block->isCharged(),
	static function (ExampleBlock $block, bool $charged): void {
		$block->setCharged($charged);
	}
)->clientStateOrder([
	["example:charged" => false],
	["example:charged" => true]
]);

$blocks->register($schema->definition(BlockPalette::fullCube("example:die")));
```

Use a PHP backed enum when a state already has a finite set of cases. The enum values can also appear directly in `clientStateOrder()`:

```php
$schema->backedEnum(
	"example:mode",
	ExampleMode::cases(),
	static fn(ExampleBlock $block): ExampleMode => $block->getMode(),
	static function (ExampleBlock $block, ExampleMode $mode): void {
		$block->setMode($mode);
	},
);

$schema->clientStateOrder([
	["example:mode" => ExampleMode::CALM],
	["example:mode" => ExampleMode::CHARGED],
]);
```

The [BlockPermutations example](../../examples/plugins/BlockPermutations/README.md) uses this API. Keep `BlockStateSchema` for typed state mappings. Use `BlockDefinition` directly when state serialization needs custom logic.

## Ageable blocks

Use `CropBlockDefinitionFactory` for an Axolotl-MP `Crops` subclass. Pass a namespaced age property. The helper defaults the age limit and client state order to Axolotl-MP's native crop values. Override the state order when the resource pack declares a different layout.

```php
$blocks->register(CropBlockDefinitionFactory::create(
	identifier: ExampleCrop::IDENTIFIER,
	agePropertyName: ExampleCrop::AGE_PROPERTY,
	className: ExampleCrop::class,
	factory: static fn(int $typeId): ExampleCrop => new ExampleCrop(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(ExampleCrop::TEXTURE),
));
```

`AgeableBlockDefinitionFactory` remains available for non-crop `Ageable` blocks and custom maximum ages. Both factories require the maximum to match `Ageable::getMaxAge()` and serialize age as an integer NBT tag (`IntTag`). They map state only. Crop growth, drops, support, and client visuals remain the block class and resource pack's responsibility.

The independent [NetherWartBlock example](../../examples/plugins/NetherWartBlock/README.md) uses `AgeableBlockDefinitionFactory` with Axolotl-MP's `NetherWartPlant::MAX_AGE`. The native block retains soul-sand support, random growth, and drops.

The [CropBlock example](../../examples/plugins/CropBlock/README.md) combines the native crop class, age factory, and captured state material permutations. Customies unit and StartGame checks cover the age and permutation helpers. The example PHAR builds and its pack loads, but retail-client growth textures remain unverified.

The independent [FlowerBlock example](../../examples/plugins/FlowerBlock/README.md) registers a custom Axolotl-MP `Flower` with a cutout material and crossed-plane geometry. The native class retains its flowable, non-solid, support, and flammability behavior. Retail-client rendering remains unverified.

The [GrassPathBlock example](../../examples/plugins/GrassPathBlock/README.md) uses a custom geometry palette with separate top, side, and bottom materials. Its Axolotl-MP `GrassPath` class retains the lowered collision box, support faces, dirt drops, and conversion to vanilla dirt when a solid block is placed above. Retail-client rendering remains unverified.

## Sapling blocks

Use `SaplingBlockDefinitionFactory` with an Axolotl-MP `Sapling` subclass to map the native ready flag. Select a `SaplingType` in the subclass constructor to use Axolotl-MP's matching server growth behavior.

```php
$blocks->register(SaplingBlockDefinitionFactory::create(
    identifier: OakSapling::IDENTIFIER,
    readyPropertyName: OakSapling::READY_PROPERTY,
    className: OakSapling::class,
    factory: static fn(int $typeId): OakSapling => new OakSapling(new BlockIdentifier($typeId)),
    palette: BlockPalette::fullCube(OakSapling::IDENTIFIER),
    clientStateOrder: SaplingBlockState::all(),
));
```

`SaplingBlockState::all()` returns unready then ready. The vanilla mapping calls this boolean property `age_bit`, exposed as `SaplingBlockDefinitionFactory::VANILLA_STATE_AGE_BIT`. A custom palette property must be namespaced, for example `example:oak_sapling_ready`. Axolotl-MP's `Sapling` class handles support checks, random ticks, bonemeal, and structure growth for its selected `SaplingType`. The resource pack still defines the model and state permutations.

The independent [SaplingBlock example](../../examples/plugins/SaplingBlock/README.md) changes its alpha-tested texture when ready. Its crossed-plane model is illustrative because native saplings have no collision geometry. Retail-client rendering remains unverified.

## Leaves archetype

Use `LeavesBlockDefinitionFactory` with an Axolotl-MP `Leaves` subclass to map native no-decay and check-decay flags to two boolean palette properties.

```php
$blocks->register(LeavesBlockDefinitionFactory::create(
    identifier: ExampleContent::BLOCK_ID,
    persistentPropertyName: ExampleContent::PERSISTENT_PROPERTY,
    updatePropertyName: ExampleContent::UPDATE_PROPERTY,
    className: OakLeaves::class,
    factory: static fn(int $typeId): OakLeaves => new OakLeaves(new BlockIdentifier($typeId)),
    palette: BlockPalette::fullCube(ExampleContent::TEXTURE)->withMaterialInstances([
        BlockPaletteKey::WILDCARD_FACE => BlockMaterialInstance::alphaTestSingleSided(ExampleContent::TEXTURE),
    ]),
    clientStateOrder: LeavesBlockState::all(),
));
```

`LeavesBlockState::all()` supplies the four persistent and update combinations. Axolotl-MP marks player-placed leaves persistent. The native oak drop table produces vanilla oak saplings, apples, or sticks according to its chance rules. Override drops when a custom leaves block must produce a custom sapling item.

See the independent [LeavesBlock example](../../examples/plugins/LeavesBlock/README.md) for registration and an alpha-tested pack texture. Retail-client rendering remains unverified.

## Pillar archetype

Use `PillarBlockDefinitionFactory` with an Axolotl-MP block implementing `PillarRotation`, such as a `SimplePillar` subclass, to map its native axis to a client string state.

```php
$blocks->register(PillarBlockDefinitionFactory::create(
    identifier: ExampleLog::IDENTIFIER,
    axisPropertyName: ExampleLog::AXIS_PROPERTY,
    className: ExampleLog::class,
    factory: static fn(int $typeId): ExampleLog => new ExampleLog(new BlockIdentifier($typeId)),
    palette: BlockPalette::fullCube(ExampleLog::IDENTIFIER),
    clientStateOrder: PillarBlockState::all(),
));
```

`PillarBlockState::all()` returns the X, Y, and Z axes in Bedrock value order. The vanilla state name and axis values are exposed as `PillarBlockDefinitionFactory::VANILLA_STATE_PILLAR_AXIS` and `AXIS_X`, `AXIS_Y`, and `AXIS_Z`. Name the custom palette property with a namespaced identifier such as `example:log_axis`. The factory maps the native `PillarRotation::getAxis()` and `setAxis()` state. The resource pack still defines the model and its axis permutations. The [PillarBlock example](../../examples/plugins/PillarBlock/README.md) shows the registration with a fixed full-cube palette and does not implement axis-aware client materials.

## Wall archetype

Use `WallBlockDefinitionFactory` with an Axolotl-MP `Wall` subclass to map the post flag and four horizontal connection types.

```php
$blocks->register(WallBlockDefinitionFactory::create(
    identifier: StoneWall::IDENTIFIER,
    postPropertyName: StoneWall::POST_PROPERTY,
    northConnectionPropertyName: StoneWall::NORTH_CONNECTION_PROPERTY,
    southConnectionPropertyName: StoneWall::SOUTH_CONNECTION_PROPERTY,
    westConnectionPropertyName: StoneWall::WEST_CONNECTION_PROPERTY,
    eastConnectionPropertyName: StoneWall::EAST_CONNECTION_PROPERTY,
    className: StoneWall::class,
    factory: static fn(int $typeId): StoneWall => new StoneWall(new BlockIdentifier($typeId)),
    palette: BlockPalette::fullCube(StoneWall::IDENTIFIER),
    clientStateOrder: WallBlockState::all(),
));
```

`WallBlockState::all()` returns 162 combinations. It lists the post flag as false then true, and each direction as none, short, then tall, with east changing fastest. Each client palette property must use a namespaced identifier. The native mapping uses `wall_post_bit` and `wall_connection_type_north`, `wall_connection_type_south`, `wall_connection_type_west`, and `wall_connection_type_east`. The connection values are strings, exposed as `WallBlockDefinitionFactory::CONNECTION_NONE`, `CONNECTION_SHORT`, and `CONNECTION_TALL`.

The factory maps state data. Axolotl-MP recalculates wall connections as short and its source leaves tall-versus-short connection calculation unimplemented. Do not infer complete vanilla wall height behavior from the string mapping. The resource pack owns the wall model and state permutations.

## Server-side block type tags

Axolotl-MP stores server block type tags in `BlockTypeInfo`. `BlockTypeTagSet` validates namespaced tags, rejects duplicates, and returns the list accepted by the native constructor. Use Axolotl-MP's `BlockTypeTags` constants for tags it defines, and namespaced strings for custom tags.

```php
$typeInfo = new BlockTypeInfo(
	new BlockBreakInfo(1.5),
	BlockTypeTagSet::of(BlockTypeTags::DIRT, "example:custom_soil")->toArray(),
);
```

These tags configure Axolotl-MP server behavior. They are separate from the client block palette's `components` NBT and do not add palette components.

`BlockPalette::withBlockTags()` adds the captured client palette `blockTags` string list to the palette root. The [BedrockData 1.26.66.1 capture](https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/customies/blocks.json) stores this field separately from `components`. That capture is newer than the pinned server version.

`BlockPalette::supportShape(BlockSupportShape::STAIR)` writes the captured `minecraft:support.shape` string component. The same BedrockData capture contains 32 records with this component, all with the `stair` value. It does not contain a `fence` example, so Customies does not expose that value as a typed enum case. Configure server collision and interaction through the Axolotl-MP block class as needed.

`BlockPalette::withCustomGeometry()` replaces the palette's `minecraft:geometry` component with the compound captured for `minecraft:red_shrub` in the protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt). The helper preserves the palette's other components, including material instances. It writes an empty `bone_visibility` compound, four captured strings, and five zero-valued `ByteTag` flags. Only the geometry identifier comes from the caller.

`BlockPalette::destructibleByMining($value)` writes `minecraft:destructible_by_mining.value` as a `FloatTag`. All 98 entries with this component in the protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) use that tag type. This value does not set Axolotl-MP's server-side break time. Configure that through `BlockBreakInfo`.

Use `BlockPalette::redstoneConductivity()` to build the two captured fields without writing NBT keys or converting booleans manually:

```php
$palette = BlockPalette::fullCube("example:signal_block")
    ->redstoneConductivity(allowsWireToStepDown: true, redstoneConductor: false);
```

All 96 entries with `minecraft:redstone_conductivity` in the protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) use `ByteTag` for both fields, with values `0` or `1`. This palette component does not add redstone behavior to the Axolotl-MP block.

`BlockPalette::precipitationInteractions()` writes the captured `precipitation_behavior` string:

```php
$palette = BlockPalette::fullCube("example:snowlogging_block")
    ->precipitationInteractions(BlockPrecipitationBehavior::SNOWLOGGING);
```

The protocol 2225 capture contains the values `none` and `snowlogging`. `BlockPrecipitationBehavior` exposes those observed values without claiming the enum is exhaustive.

`BlockPalette::destructionParticles()` writes the captured integer and string fields with their observed NBT types:

```php
$palette = BlockPalette::fullCube("example:mushroom_block")
    ->destructionParticles(48, "shelf_mushroom_particle", BlockParticleTintMethod::NONE);
```

All 66 entries with `minecraft:destruction_particles` in the protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) use an `IntTag` for `particle_count` and `StringTag`s for `texture` and `tint_method`. The captured count is `48` for all 66 entries, the texture is empty for 65 and `shelf_mushroom_particle` for one, and the tint method is `none` for all 66.

`BlockPalette::connectionRule()` builds the target string and typed direction list:

```php
$palette = BlockPalette::fullCube("example:side_connected_block")
    ->connectionRule(
        BlockConnectionTarget::NONE,
        BlockConnectionDirection::SOUTH,
        BlockConnectionDirection::NORTH,
        BlockConnectionDirection::EAST,
        BlockConnectionDirection::WEST,
    );
```

Both `minecraft:connection_rule` entries in the protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) use the target `none` and the ordered direction list shown above. `BlockConnectionTarget::NONE` names the captured value. The target stays caller-controlled for future values.

`BlockPalette::replaceable()` adds the empty `minecraft:replaceable` compound captured for `minecraft:red_shrub`:

```php
$palette = BlockPalette::fullCube("example:shrub")->replaceable();
```

The protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) contains one such component, with no child tags.

`BlockPalette::selectionBox()` accepts Axolotl-MP `Vector3` values and writes the captured enabled flag and coordinate lists:

```php
$palette = BlockPalette::fullCube("example:shelf_mushroom")
    ->selectionBox(
        enabled: true,
        origin: new Vector3(-5.0, 8.0, 1.0),
        size: new Vector3(10.0, 3.0, 7.0),
    );
```

Both `minecraft:selection_box` entries in the protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) use a `ByteTag` for `enabled` and three `FloatTag`s each for `origin` and `size`. The helper serializes coordinates without scaling. Its unit and client targeting effect are not inferred from the field names.

`BlockPalette::collisionBox()` accepts one or more `BlockPaletteCollisionBox` values:

```php
$palette = BlockPalette::fullCube("example:shelf_mushroom")
    ->collisionBox(
        enabled: true,
        boxes: new BlockPaletteCollisionBox(
            new Vector3(3.0, 4.0, 9.0),
            new Vector3(13.0, 11.0, 16.0),
        ),
    );
```

Each box uses minimum and maximum `Vector3` values. Customies stores finite bounds as six `FloatTag`s and rejects reversed bounds. It does not apply unit scaling. The protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) has one disabled empty `boxes` list and one enabled list containing a compound. The empty list uses `TAG_End`, while the populated list uses `TAG_Compound`.

`BlockPalette::liquidDetection()` builds the captured nested rule fields with enums for observed strings:

```php
$palette = BlockPalette::fullCube("example:water_permeable_block")
    ->liquidDetection(new BlockLiquidDetectionRule(
        canContainLiquid: true,
        liquidType: BlockLiquidType::WATER,
        onLiquidTouches: BlockLiquidTouchBehavior::BLOCKING,
        stopsLiquidFromDirection: false,
        useLiquidClipping: false,
    ));
```

All 66 `minecraft:liquid_detection` entries in the protocol 2225 [block definition capture](https://github.com/Falcon-MC/BedrockData/blob/e3b35bcf5853a1f6def4d4f2aa661e20c8af1849/data/2225/block_definitions.nbt) contain one `detectionRules` compound. Each has `ByteTag` values for `canContainLiquid`, `stopsLiquidFromDirection`, and `use_liquid_clipping`, plus `StringTag` values for `liquidType` and `onLiquidTouches`. The observed combinations are water/blocking with `canContainLiquid` set, and water/popped with it unset. Other captured flags are zero. The component only adds palette NBT.

Use `BlockPalette::withComponent($identifier, $tag)` to add one caller-verified component value without rebuilding the outer palette compound. It validates the namespaced identifier, clones the supplied NBT tag, and rejects duplicate component IDs. It does not validate the component schema or client effect. Use `fromNbt()` when constructing the complete palette from captured data.

## Client palette components

Pass a `CompoundTag` with a `components` compound for the block palette entry. This NBT is sent in Axolotl-MP's block palette data. It is not an Add-On block JSON object. Only use network fields confirmed by the server's packet and client behavior. Keep server collision, hardness, friction, and interaction behavior aligned with what the client is told where both affect a feature.

The [CustomBlocks example](../../examples/plugins/CustomBlocks/README.md) uses a full cube and one official sample texture. The [BlockPermutations resource pack](../../examples/packs/BlockPermutations_RP/README.md) shows six static material instances for two server states. It does not implement state-dependent rendering.

## Persistence and lifecycle

Axolotl-MP's global block state serializer stores the custom identifier and state properties. Customies checks your callback round trips while registering the block. Test actual world save and restart in the server runtime when shipping a custom state. Register every permutation before worlds load and never change the state order after worlds have been saved.
