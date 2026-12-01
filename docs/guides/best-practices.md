# Best practices

Use Axolotl-MP's native item, block, recipe, and inventory APIs for server behavior. Use Customies definitions to register content and provide the Bedrock data that those APIs do not own.

## Register custom content with definitions

Keep each stable identifier next to its definition. Use named arguments when a definition has several optional fields. Omit fields that already have safe defaults.

```php
$items->register(new ItemDefinition(
	identifier: "example:topaz",
	factory: static fn(int $typeId) : Topaz => new Topaz(new ItemIdentifier($typeId)),
	components: ItemComponents::create()->icon("example:topaz"),
	creativeInfo: new CreativeInventoryInfo(CreativeCategory::NATURE)
));
```

Use `EntityDefinition`'s default factory and save name for the common entity constructor. Add a factory, save aliases, or a behavior identifier only when the entity needs them.

## Prefer static components when item data is static

AddFoods used a component callback even though each food's properties were already in its catalog entry. Pass an `ItemComponents` object when the components do not depend on the created item. Use a closure when values such as durability or tool damage must come from the actual item instance. See the [AddFoods catalog](https://github.com/NhanAZ-Plugins/AddFoods/blob/main/src/refaltor/addfoodsmods/FoodCatalog.php).

Before:

```php
$components = static function(AddFood $item) use ($food) : ItemComponents{
	$properties = $item->getFoodProperties();
	return ItemComponents::create()
		->icon($food->identifier)
	->food($properties->nutrition, $properties->getSaturationModifier());
};
```

After:

```php
$components = ItemComponents::create()
	->icon($food->identifier)
	->food($food->properties->nutrition, $food->properties->getSaturationModifier())
	->useModifiers(1.6)
	->useAnimation("eat");
```

Keep the authoritative gameplay behavior in the native item class. The Bedrock food component describes client behavior and does not replace `Food` methods.

## Use native vanilla objects

Use `VanillaItems::DIAMOND()` and `VanillaBlocks::STONE()` for fixed vanilla content. These methods return current server objects and avoid hand-maintained type IDs or name tables. CopperVanillaMods uses `VanillaBlocks::getAll()` when it needs to build tool components from the server's block registry. Axolotl-MP's `StringToItemParser` is appropriate when an operator chooses a vanilla item through configuration, as in Lifesteal.

```php
$ingredient = new ExactRecipeIngredient(VanillaItems::COPPER_INGOT());
$blockItem = VanillaBlocks::STONE()->asItem();
```

Use custom identifiers for persistent Customies content. Do not replace a saved identifier with a transient runtime ID.

## Keep shaped recipes aligned with Axolotl-MP

Axolotl-MP's `ShapedRecipe` API requires one-character symbols in the shape and a matching symbol-to-`RecipeIngredient` map. Keep those symbols limited to each recipe's actual ingredients. In [CopperVanillaMods](https://github.com/NhanAZ-Plugins/CopperVanillaMods/blob/main/src/refaltor/coppervanillamods/recipes/RecipesManager.php), an enum names the allowed recipe symbols and returns the matching native vanilla ingredient. This removes a separate string scan and makes the ingredient choices discoverable in the IDE.

Before, the manager inferred the ingredient map by searching each shape string:

```php
$pattern = "III";
$ingredients = [];
if(str_contains($pattern, "I")){
	$ingredients["I"] = $ingot;
}
```

After, each pattern lists its typed ingredients:

```php
$recipe = new CopperRecipePattern(
	outputIdentifier: IdsCustom::COPPER_PICKAXE,
	shape: ["III", " S ", " S "],
	ingredients: [CopperRecipeIngredient::COPPER_INGOT, CopperRecipeIngredient::STICK]
);
```

Keep the symbol map when calling `ShapedRecipe`. It is part of the native recipe API, not a Customies content registry. Prefer native `VanillaItems` and `VanillaBlocks` objects to string parsing or numeric IDs for fixed inputs.

## Keep open values open

Use enums for closed sets such as `WearableSlot`. Keep values such as Bedrock component identifiers, texture keys, persistent identifiers, and `useAnimation()` strings open where consumers or client versions may add values. Use `ItemComponents::component()` and `itemProperty()` for supported advanced data, and preserve the expected NBT tag type.

See [items and components](items.md), [entities](entities.md), and [creative inventory and crafting](creative-and-crafting.md) for full contracts.
