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

Pass an `ItemComponents` object when its values already exist in the consumer's catalog. Use a closure when a value such as durability must come from the created item instance. The [AddFoods catalog](https://github.com/NhanAZ-Plugins/AddFoods/blob/main/src/refaltor/addfoodsmods/FoodCatalog.php) keeps native food properties and client component data together in each typed catalog entry.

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
	->useAnimation(ItemUseAnimation::EAT);
```

Keep the authoritative gameplay behavior in the native item class. The Bedrock food component describes client behavior and does not replace `Food` methods.

## Use native vanilla objects

Use `VanillaItems::DIAMOND()` and `VanillaBlocks::STONE()` for fixed vanilla content. These methods return current server objects and avoid hand-maintained type IDs or name tables. CopperVanillaMods uses `VanillaBlocks::getAll()` when it needs to build tool components from the server's block registry. Axolotl-MP's `StringToItemParser` is appropriate when an operator chooses a vanilla item through configuration, as in Lifesteal.

```php
$ingredient = VanillaItems::COPPER_INGOT();
$block = VanillaBlocks::STONE();
```

Use custom identifiers for persistent Customies content. Do not replace a saved identifier with a transient runtime ID.

## Let ResourcePackManager own pack compilation

Keep each plugin's pack source in `resources/<PluginName>/`, where `<PluginName>` matches the `name` in `plugin.yml`. Put `manifest.json` at the folder root and follow Bedrock's standard subfolders such as `textures/items/` and `attachables/`. Declare ResourcePackManager in `devtools.yml` and use its lifecycle methods instead of copying pack files or building a ZIP in plugin code.

```php
protected function onEnable() : void{
	if(!ResourcePackManager::compileAndRegister(
		$this,
		forceRequired: $this->getServer()->getResourcePackManager()->resourcePacksRequired()
	)){
		throw new \pocketmine\plugin\DisablePluginException();
	}
}

protected function onDisable() : void{
	ResourcePackManager::unregister($this);
}
```

Pass `forceRequired: true` when clients must accept the pack. Use the server's current setting when the plugin should preserve it. The default pack folder and output name use the plugin name.

`compileAndRegister()` returns `false` when compilation or registration fails. In `onEnable()`, throw `DisablePluginException` on `false` so Axolotl-MP stops initialization before pack-dependent content or listeners are registered. ResourcePackManager checks UUID, version, and content hash before sharing an existing pack. Use `compile()` when code must inspect a pack before registering it or offer it to selected players, as CustomJoinSound does with Axolotl-MP's per-player resource-pack event.

## Define recipes as ingredient grids

Use `ShapedRecipeFactory::fromGrid()` to pass ingredients directly. Write each standard recipe as a complete 3×3 grid, including rows and columns that contain only empty slots. Use `VanillaItems::AIR()` in every empty cell. The factory also accepts vanilla or custom `Item` and `Block` objects, native `RecipeIngredient` values, and `null`. It trims empty outer rows and columns before creating Axolotl-MP's native `ShapedRecipe`, preserving recipe placement and mirroring behavior.

CopperVanillaMods now describes its copper axe recipe directly with vanilla objects:

```php
$craftingManager->registerShapedRecipe(ShapedRecipeFactory::fromGrid([
	[VanillaItems::COPPER_INGOT(), VanillaItems::COPPER_INGOT(), VanillaItems::AIR()],
	[VanillaItems::STICK(), VanillaItems::COPPER_INGOT(), VanillaItems::AIR()],
	[VanillaItems::STICK(), VanillaItems::AIR(), VanillaItems::AIR()]
], [$items->get(IdsCustom::COPPER_AXE)]));
```

Use a native `RecipeIngredient` when the recipe needs matching behavior beyond an exact item. Keep ingredient grids with the consumer recipe. Customies handles the native shape representation without a symbol enum or a second recipe API.

## Keep open values open

Use enums for known Bedrock values such as `WearableSlot` and `ItemUseAnimation`. Keep extension values such as custom identifiers, texture keys, and creative group keys as strings. Vanilla creative group names such as `itemGroup.name.sword` are Bedrock localization keys. Pass the exact key as a string. Define a consumer constant only when that consumer reuses the key. `ItemUseAnimation` covers known identifiers. Use `component()` with a `StringTag` if a newer Bedrock client introduces another animation value.

Use typed helpers for common item components. `attackDamage()`, `canDestroyInCreative()`, `throwable()`, `maxDurability()`, and `digger()` encode the known component names and field structure. Pass a list of block tags to `DiggerDestroySpeed::matchingTags()` instead of writing a Molang string. Use `matchingQuery()` only for custom query logic and `component()` for schemas without a typed helper. Preserve the protocol's NBT tag types.

Use named arguments for native constructors whose numeric values have different meanings. Axolotl-MP's `ArmorTypeInfo` names them `defensePoints`, `maxDurability`, `armorSlot`, `toughness`, and `fireProof`:

```php
new ArmorTypeInfo(
	defensePoints: 1,
	maxDurability: 130,
	armorSlot: ArmorInventory::SLOT_FEET
);
```

See [items and components](items.md), [entities](entities.md), and [creative inventory and crafting](creative-and-crafting.md) for full contracts.

## Use creative groups deliberately

Choose the native category that matches the entry. Reuse a vanilla group when it fits, such as `itemGroup.name.miscFood` for food. Leave unique entries ungrouped. Group related items and blocks with the same category and exact key. Vanilla keys are Bedrock localization keys, so do not add a `minecraft:` prefix. Localize custom group keys in the resource pack, and use one consistent icon when a group is shared.

```php
new CreativeInventoryInfo(
	category: CreativeCategory::ITEMS,
	groupName: "itemGroup.name.miscFood"
);
```
