# Migrate from Nexly

Customies keeps server gameplay in Axolotl-MP block and item classes. Typed definitions describe registration and client data. Compare the APIs by workflow and behavior, not by the component totals reported in the Nexly README.

## Workflow mapping

The API status covers the server and packet path. Retail-client rendering, animation, interaction, and UI behavior are tracked separately and remain unverified unless stated.

| Nexly workflow | API status | Customies API | Remaining boundary |
| --- | --- | --- | --- |
| Register items and blocks from registry events. | Partial. | `$customies->getItems()` and `$customies->getBlocks()` with `ItemDefinition` and `BlockDefinition`. | Register explicitly during the consumer plugin lifecycle. Numeric IDs belong to Axolotl-MP. Nexly's global event manager and attribute discovery are intentionally not included. |
| Create data-driven items and provide components. | Partial. | `ItemDefinition` and `ItemComponents`. | Typed methods cover selected verified fields. Use `component()` or `itemProperty()` for extensions. Those methods preserve NBT types but do not validate every Bedrock schema. |
| Create legacy items. | Supported for packet registration. | `LegacyItemComponents` with `ItemDefinition`. | The legacy payload is built and sent through the native item packet path. Client presentation and animation remain unverified. |
| Register blocks with traits, tags, and state. | Partial. | `BlockDefinition`, `BlockStateSchema`, `BlockTypeTagSet`, and `BlockPalette`. | Only selected palette components are typed. Runtime block tags and client palette `blockTags` are different fields. Other palette data uses `BlockPalette::fromNbt()`. |
| Register slabs and stairs without writing state callbacks. | Partial. | `SlabBlockDefinitionFactory` and `StairBlockDefinitionFactory`. | The factories map native Axolotl-MP state into client palette state. Consumers still provide matching assets and state order. Standalone examples and retail-client checks remain open. |
| Register shaped and shapeless recipes. | Supported for server matching and packet descriptors. | `ShapedRecipeFactory`, `ShapelessRecipeFactory`, and `RecipeIngredientFactory`. | Ingredients use Axolotl-MP matching semantics. Arbitrary custom item NBT is not an ingredient key. Retail-client recipe display remains unverified. |
| Register furnace and brewing recipes. | Supported for server matching and packet serialization. | `FurnaceRecipeFactory`, `PotionTypeRecipeFactory`, and `PotionContainerChangeRecipeFactory`. | Retail-client display remains unverified. Custom station enforcement is blocked by the pinned Axolotl-MP API. |
| Add creative categories and find registered content. | Supported through the native registry. | `CreativeInventoryInfo` and registry `get()` or `tryGet()` methods. | Customies reuses Axolotl-MP IDs and creative groups instead of creating a second allocator. Custom group localization remains consumer resource-pack data. |

Custom entity registration and spawn egg creation are additional Customies workflows, not features advertised in the reviewed Nexly README. Behavior-pack properties, groups, events, filters, and AI remain blocked by the pinned Axolotl-MP API.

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
