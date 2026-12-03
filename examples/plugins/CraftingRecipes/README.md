# Crafting recipes

Registers shaped and shapeless recipes that produce `craftingrecipes:custom_rod`.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCraftingRecipes.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CraftingRecipes_RP/README.md), then restart the server.

## Verify

Craft one Amethyst Shard above two Sticks, or combine one Amethyst Shard and one Stick in any order. Either recipe creates Custom Rod.

## API

The example uses Axolotl-MP's `CraftingManager` with Customies' shaped and shapeless recipe factories. The shaped definition is a complete 3×3 grid with explicit `VanillaItems::AIR()` cells. Both factories return Axolotl-MP's native recipe classes. See the [crafting guide](../../../docs/guides/creative-and-crafting.md).
