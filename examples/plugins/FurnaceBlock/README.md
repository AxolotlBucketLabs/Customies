# Furnace block

Registers `furnaceblock:stone_furnace` as an Axolotl-MP `Furnace`. Its block identifier binds Axolotl-MP's registered `NormalFurnace` tile, which supplies the native inventory and smelting behavior.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesFurnaceBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/FurnaceBlock_RP/README.md), then restart the server.

## Verify

Find Stone Furnace in the Construction creative category. Place it, open its inventory, and try a supported vanilla smelting recipe. Axolotl-MP's `NormalFurnace` tile handles inventory, fuel, recipe matching, smelting, and lit-state changes. The example's full-cube texture is symmetric on all sides. Retail-client rendering is unverified.

## API

The example uses `FurnaceBlockDefinitionFactory`, `FurnaceBlockState::all()`, and Axolotl-MP's `BlockIdentifier` tile binding. Customies maps facing and lit state. See the [furnace archetype guide](../../../docs/guides/blocks.md#archetype-examples).
