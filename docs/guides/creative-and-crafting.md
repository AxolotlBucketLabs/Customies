# Creative groups and crafting

## Creative inventory entries

`CreativeInventoryInfo` associates an item or block item with a native `CreativeCategory`, optional group name, and optional group icon. Omit `groupName` to list an entry without a group. Choose the category that matches the content: building blocks use `CONSTRUCTION`, natural blocks use `NATURE`, tools and armor use `EQUIPMENT`, and food or other items use `ITEMS`.

Use an existing Bedrock group when it fits, such as `itemGroup.name.miscFood` for custom food or `itemGroup.name.sword` for swords. Match the native category and exact localization key. These are Bedrock localization keys, not namespaced identifiers. For example, use `itemGroup.name.sword`, not `minecraft:itemGroup.name.sword`. A different category or key creates a separate group. Omit `groupIcon` to reuse the existing group and its icon.

Use a custom group for a coherent set that has no suitable vanilla group. Provide a localized group key in the resource pack. When `groupIcon` is omitted, the first item or block registered to that group supplies its icon. To share a custom group across items, blocks, or independent plugins, use the same category and exact group key everywhere. If you provide an icon, it must match the existing group's icon.

```php
$items->register(new ItemDefinition(
	identifier: "example:hard_biscuit",
	factory: static fn(int $typeId) : HardBiscuit => new HardBiscuit(new ItemIdentifier($typeId)),
	components: ItemComponents::create()->icon("example:hard_biscuit"),
	creativeInfo: new CreativeInventoryInfo(
		category: CreativeCategory::ITEMS,
		groupName: "itemGroup.name.miscFood"
	)
));
```

The [CustomFood example](../../examples/plugins/CustomFood/README.md) uses the vanilla food group. The [CreativeInventory example](../../examples/plugins/CreativeInventory/README.md) uses a localized custom group shared by an item and a block, with an explicit honey bottle icon.

The server sends creative categories and group keys separately from client localization. The client resolves item, block, and group labels from its active language and resource packs. Add translations for custom identifiers and group keys. Existing vanilla keys already have translations.

```mermaid
flowchart TB
    Plugin["Consumer plugin"] -->|CreativeInventoryInfo| Customies["Customies registries"]
    Customies --> Inventory["Axolotl-MP creative inventory"]
    Inventory -->|creative entries| Client["Bedrock client"]
    Plugin -->|register recipe| Manager["Axolotl-MP CraftingManager"]
    Manager --> Cache["CraftingDataCache"]
    Cache -->|CraftingDataPacket| Client
    Pack["Resource pack localization"] --> Client
```

## Recipes

Register recipes during startup with Axolotl-MP's `CraftingManager`, not through the Customies registry. For recipes that use Customies items, declare the consumer plugin with `load: STARTUP` and `depend: Customies`, then register items and recipes from `onEnable()` before startup content packets are sent. Use the actual shared manager from `$this->getServer()->getCraftingManager()`. See [registration lifecycle](../reference/api.md#registration-lifecycle) for the registration window. For a compact definition, use `ShapedRecipeFactory::fromPattern()` with one to three equal-width rows and a symbol-to-ingredient map:

```php
$craftingManager->registerShapedRecipe(ShapedRecipeFactory::fromPattern(
	[" A ", " S ", " S "],
	[
		"A" => VanillaItems::AMETHYST_SHARD(),
		"S" => VanillaItems::STICK(),
	],
	[$items->get("example:custom_rod")],
));
```

Symbols must be one printable ASCII character other than space. Use a space for an empty cell. Every symbol in the pattern needs exactly one mapping, and unused mappings are rejected. Values may be native `Item`, `Block`, or `RecipeIngredient` instances. Items and blocks become exact item ingredients. A supplied `RecipeIngredient` keeps its native matching behavior. Empty outer rows and columns are trimmed, then Axolotl-MP handles recipe matching and mirrored patterns.

Use `ShapedRecipeFactory::fromGrid()` when constructing the recipe from positions at runtime. Each cell accepts a native `Item`, `Block`, `RecipeIngredient`, or `null`. Items and blocks become exact item ingredients, while `VanillaItems::AIR()` and `null` represent empty slots. Both shaped factories reject empty result lists and air results. Items with named NBT are rejected because the Bedrock recipe descriptor does not transmit that tag. A caller-supplied native `RecipeIngredient` remains responsible for matching what the client can express. See the [CraftingRecipes example](../../examples/plugins/CraftingRecipes/README.md).

Use `ShapelessRecipeFactory::fromIngredients()` when ingredient order does not matter. It accepts a nonempty list of up to nine `Item`, `Block`, or `RecipeIngredient` values, converts items and blocks to exact native ingredients, and returns Axolotl-MP's `ShapelessRecipe`:

```php
$craftingManager->registerShapelessRecipe(ShapelessRecipeFactory::fromIngredients(
	[VanillaItems::AMETHYST_SHARD(), VanillaItems::STICK()],
	[$customOutput],
));
```

Use `ShapelessRecipeType` to select a native recipe type such as `CRAFTING` or `STONECUTTER`. Each input requires one item in a separate slot. Air items, empty lists, sparse lists, and more than nine ingredients are rejected. The native recipe matcher remains responsible for matching and recipe registration.

Use `RecipeIngredientFactory::byItemTag()` when the ingredient should match one of Axolotl-MP's item tags. `ItemTagId::PLANKS` is a verified vanilla tag, and Customies checks that it matches oak planks through the native matcher:

```php
$recipe = ShapelessRecipeFactory::fromIngredients(
	[RecipeIngredientFactory::byItemTag(ItemTagId::PLANKS)],
	[$customOutput],
);
$craftingManager->registerShapelessRecipe($recipe);
```

Tag membership comes from Axolotl-MP's item tag map. Customies does not add custom items to that server map, so passing a custom tag name does not register its members for server matching. Packet tests verify that known tags use Bedrock's tag descriptor and survive encoding and decoding. Retail-client recipe display remains unverified.

`RecipeIngredientFactory::metadataWildcard()` matches by item ID and ignores metadata. Use it only when that broad match is intentional. Axolotl-MP labels the underlying wildcard matcher an internal compatibility hack, so this helper may need to change with the server. Integration coverage checks matching and the wildcard descriptor in the encoded and decoded packet. Retail-client matching remains unverified.

For furnace recipes, use the same `CraftingManager` and choose its native furnace manager. `FurnaceRecipeFactory` converts item or block inputs to exact ingredients and preserves a supplied native `RecipeIngredient`:

```php
$recipe = FurnaceRecipeFactory::fromIngredient(VanillaItems::RAW_COPPER(), $customOutput);
$craftingManager->getFurnaceRecipeManager(FurnaceType::FURNACE)->register($recipe);
```

Integration coverage verifies server matching and the furnace recipe data in an encoded and decoded `CraftingDataPacket`. Retail-client recipe display remains unverified.

For potion type recipes, provide exact non-air item values for the input, ingredient, and output. The exact ingredient form matches the item descriptor shape supported by Axolotl-MP's potion recipe packet:

```php
$recipe = PotionTypeRecipeFactory::fromItems($potion, $ingredient, $customOutput);
$craftingManager->registerPotionTypeRecipe($recipe);
```

Integration coverage verifies the server brewing matcher and the encoded and decoded packet data. Retail-client brewing behavior remains unverified.

For container changes, `PotionContainerChangeRecipeFactory` derives the item IDs from Axolotl-MP's item serializer and uses an exact ingredient:

```php
$recipe = PotionContainerChangeRecipeFactory::fromItems(
	VanillaItems::SPLASH_POTION(),
	VanillaItems::DRAGON_BREATH(),
	VanillaItems::LINGERING_POTION(),
);
$craftingManager->registerPotionContainerChangeRecipe($recipe);
```

Axolotl-MP creates the result by preserving the serialized input metadata and NBT while replacing its item ID. Choose input and output types that can safely share that data. Integration coverage verifies the native matcher and the encoded and decoded packet IDs. Retail-client brewing behavior remains unverified.

The server recipe registration and client recipe packet are separate integration points. `RecipeIngredientFactory::exact()` rejects items with named NBT because the Bedrock recipe input descriptor contains an item ID and metadata, not an NBT predicate. The native exact matcher can compare named NBT on the server, but that constraint is absent from the packet. Integration coverage checks this mismatch. Keep recipe matching rules aligned with the fields the client can send.

Custom crafting stations are not supported on official Axolotl-MP. Bedrock recipe packets carry a station tag, but Axolotl-MP currently sends shaped recipes as `crafting_table` recipes and does not validate the open station when processing a craft request. Registering a custom block with a `minecraft:crafting_table` client component does not add server-side station handling.
