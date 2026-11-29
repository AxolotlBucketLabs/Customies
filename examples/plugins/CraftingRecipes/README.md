# Crafting recipes example

This plugin registers `craftingrecipes:custom_rod`. Registers a shaped recipe that produces a custom item.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCraftingRecipes.phar` output in the server `plugins/` directory.
3. Install the matching [CraftingRecipes_RP resource pack](../../packs/CraftingRecipes_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Craft one Amethyst Shard over two Sticks to make Custom Rod.

## What this demonstrates

CraftingManager, ShapedRecipe, ExactRecipeIngredient, and custom item registration.

## Limits

Recipe packet encoding is locally integration-tested. Recipe book and in-game UI remain unverified.

See the [crafting recipes guide](../../../docs/guides/creative-and-crafting.md).
