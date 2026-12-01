# Crafting recipes

Registers a shaped recipe that produces `craftingrecipes:custom_rod`.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCraftingRecipes.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CraftingRecipes_RP/README.md), then restart the server.

## Verify

Craft one Amethyst Shard above two Sticks. The recipe creates Custom Rod.

## API

The recipe uses Axolotl-MP's `CraftingManager` and Customies' `ShapedRecipeFactory`. Its definition is a complete 3×3 grid with explicit `VanillaItems::AIR()` cells. The factory trims unused outer rows and columns before returning Axolotl-MP's native `ShapedRecipe`. See the [crafting guide](../../../docs/guides/creative-and-crafting.md).
