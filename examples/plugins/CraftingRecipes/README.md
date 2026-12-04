# Crafting recipes

Registers shaped and shapeless recipes that produce `craftingrecipes:custom_rod`.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCraftingRecipes.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CraftingRecipes_RP/README.md), then restart the server.

## Verify

Craft one Amethyst Shard above two Sticks, combine one Amethyst Shard and one Stick, or combine one Amethyst Shard with any plank. Each recipe creates Custom Rod.

## API

The example uses Axolotl-MP's `CraftingManager` with Customies' shaped and shapeless recipe factories. The shaped definition uses a short pattern and a typed symbol-to-ingredient map. The third recipe uses `RecipeIngredientFactory::byItemTag()` with the verified `ItemTagId::PLANKS` value. All factories return Axolotl-MP's native recipe classes. See the [crafting guide](../../../docs/guides/creative-and-crafting.md) for tag limitations and packet coverage.
