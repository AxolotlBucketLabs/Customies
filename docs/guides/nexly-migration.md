# Migrate from Nexly

Customies keeps server gameplay in Axolotl-MP block and item classes. Typed definitions describe registration and client data. Compare the APIs by workflow and behavior, not by the component totals reported in the Nexly README.

## Workflow mapping

| Nexly workflow | Customies API | Migration notes |
| --- | --- | --- |
| Register items and blocks from registry events. | `$customies->getItems()` and `$customies->getBlocks()` with `ItemDefinition` and `BlockDefinition`. | Register explicitly from the consumer plugin lifecycle. Axolotl-MP allocates numeric IDs. Customies does not add Nexly's global event manager or attribute discovery. |
| Create data-driven items and provide components. | `ItemDefinition` and `ItemComponents`. | Use typed methods for common verified fields and `component()` or `itemProperty()` for extension data. The generic methods preserve NBT types but do not validate every Bedrock schema. |
| Create legacy items for older client presentation. | `LegacyItemComponents` with `ItemDefinition`. | The local legacy packet path is implemented. Real-client animation and presentation remain unverified. |
| Register blocks with traits, tags, and state. | `BlockDefinition`, `BlockStateSchema`, `BlockTypeTagSet`, and `BlockPalette`. | Runtime block tags and client palette `blockTags` are different fields. Selected palette components have typed helpers. Other fields use `BlockPalette::fromNbt()`. |
| Register slabs and stairs without writing state callbacks. | `SlabBlockDefinitionFactory` and `StairBlockDefinitionFactory`. | Axolotl-MP supplies native slab and stair behavior. The factories map those server states into client palette states. The caller supplies matching client assets and state order. |
| Register shaped and shapeless recipes. | `ShapedRecipeFactory`, `ShapelessRecipeFactory`, `RecipeIngredientFactory`. | Ingredients use Axolotl-MP matching semantics. Arbitrary custom item NBT is not an ingredient key. |
| Register furnace and brewing recipes. | `FurnaceRecipeFactory`, `PotionTypeRecipeFactory`, and `PotionContainerChangeRecipeFactory`. | Server matching and packet serialization are tested. Retail-client display remains unverified. Custom station enforcement is unsupported by the pinned server API. |
| Add creative categories and find registered content. | `CreativeInventoryInfo` and registry `get()` or `tryGet()` methods. | Customies reuses Axolotl-MP's IDs and creative registry. It does not maintain a second ID allocator. |
| Register a custom entity. | `EntityDefinition`, `EntityRegistry`, and `EntitySpawnEggFactory`. | Customies adds these entity helpers beyond Nexly's README workflow. Behavior-pack properties, groups, events, filters, and AI are not implemented by the pinned Axolotl-MP API. |

MymaQc's README additionally advertises PHP attributes and automatic registration. The roadmap keeps one typed PHP authoring path with explicit registry calls. Root-Nexly's crop tags, connection rules, and interaction components remain candidates, not assumed protocol support. See the [capability reference](../reference/capabilities.md) for current limits.

## Registering a stair

Replace a Nexly `BlockRegistryEvent` callback with a Customies definition. Keep the same native `Stair` subclass for server placement and collision, then map its state for the client:

```php
$blocks->register(StairBlockDefinitionFactory::create(
	identifier: RubyStair::IDENTIFIER,
	facingPropertyName: RubyStair::FACING_PROPERTY,
	upsideDownPropertyName: RubyStair::UPSIDE_DOWN_PROPERTY,
	cornerPropertyName: RubyStair::CORNER_PROPERTY,
	className: RubyStair::class,
	factory: static fn(int $typeId): RubyStair => new RubyStair(new BlockIdentifier($typeId)),
	palette: BlockPalette::fullCube(RubyStair::IDENTIFIER),
	clientStateOrder: StairBlockState::all(),
));
```

`StairBlockState::all()` supplies 40 combinations in a documented order. Pass an explicit list when the client state layout uses a different order. Customies does not generate or install the client pack. Stair rendering and interaction have not been verified in a retail client.

## Sources reviewed

- [Nexly README at the reviewed source revision](https://github.com/Zwuiix-cmd/Nexly/blob/17d834d5673843abf0367645c0166aef5184d377/README.md).
- [MymaQc Nexly README at the reviewed source revision](https://github.com/MymaQc/Nexly/blob/83b6981694d51e1426fb1adc8da829df24ec598a/README.md).
- [Root-Nexly crop tag component at the reviewed source revision](https://github.com/Root-Studios/Root-Nexly/blob/61a05cbd210156a29363bd915f934bb68b410845/src/Blocks/Components/CropsComponent.php).
- [Root-Nexly connection rule component at the reviewed source revision](https://github.com/Root-Studios/Root-Nexly/blob/61a05cbd210156a29363bd915f934bb68b410845/src/Blocks/Components/ConnectionRuleComponent.php).
- [Root-Nexly interaction component at the reviewed source revision](https://github.com/Root-Studios/Root-Nexly/blob/61a05cbd210156a29363bd915f934bb68b410845/src/Blocks/Components/OnInteractComponent.php).
