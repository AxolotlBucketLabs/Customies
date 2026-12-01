# Creative groups and crafting

## Creative inventory entries

`CreativeInventoryInfo` associates an item or block item with a native `CreativeCategory`, optional group name, and optional group icon. The shared `CreativeGroupRegistry` reuses an existing group with the same category and exact group name. If the existing inventory has multiple group objects with that same identity, registration fails because the intended icon and group identity are ambiguous.

A supplied group icon must match the existing group icon. For a new group, the first registered item's icon is the default. Register items that should share a group through the same Customies instance. For a group spanning multiple independent plugins, give them the same category and group name and do not supply conflicting icons.

The server creative inventory data is not the same thing as client localization. Resource pack text can name custom items and entities. A custom group name may be a vanilla localization key or a key recognized by the client. Check the finished creative UI with the target client.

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

Register recipes with Axolotl-MP's `CraftingManager`, not through the Customies registry. Use the actual shared manager from `$this->getServer()->getCraftingManager()`. `ShapedRecipeFactory::fromGrid()` converts a rectangular ingredient grid into Axolotl-MP's native `ShapedRecipe`:

```php
$craftingManager->registerShapedRecipe(ShapedRecipeFactory::fromGrid([
	[VanillaItems::AIR(), VanillaItems::AMETHYST_SHARD(), VanillaItems::AIR()],
	[VanillaItems::AIR(), VanillaItems::STICK(), VanillaItems::AIR()],
	[VanillaItems::AIR(), VanillaItems::STICK(), VanillaItems::AIR()]
], [$items->get("example:custom_rod")]));
```

Each cell accepts a native `Item`, `Block`, `RecipeIngredient`, or `null`. Items and blocks become exact item ingredients. Existing `RecipeIngredient` objects keep their matching behavior. `VanillaItems::AIR()` and `null` represent empty slots. The factory trims empty outer rows and columns, then lets Axolotl-MP handle recipe matching and mirrored patterns. See the [CraftingRecipes example](../../examples/plugins/CraftingRecipes/README.md).

The server recipe registration and client recipe packet are separate integration points. Recipes that require exact custom item NBT cannot be faithfully expressed in Bedrock's client recipe input model. Keep recipe matching rules that are supported by both client and server.

Custom crafting stations are not supported on official Axolotl-MP. Bedrock recipe packets carry a station tag, but Axolotl-MP currently sends shaped recipes as `crafting_table` recipes and does not validate the open station when processing a craft request. Registering a custom block with a `minecraft:crafting_table` client component does not add server-side station handling.

The [CreativeInventory example](../../examples/plugins/CreativeInventory/README.md) adds an item to a named group. The [CraftingRecipes example](../../examples/plugins/CraftingRecipes/README.md) registers a shaped recipe with a custom output.
