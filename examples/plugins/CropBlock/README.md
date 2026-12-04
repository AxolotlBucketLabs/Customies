# Crop block

Registers `cropblock:wheat` as an Axolotl-MP crop. `CropBlockDefinitionFactory` maps its native age to the client state property, and the palette includes age-conditioned material entries for the stage textures.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCropBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CropBlock_RP/README.md), then restart the server.

## Verify

Find Custom Wheat in the Nature creative category. Place it on farmland, apply bone meal, and break crops at different ages. Axolotl-MP's `Crops` class supplies support checks, random growth, and fertilizer interaction. This example class defines the wheat and seed drops. The pack includes age texture mappings, but retail-client visuals are not verified.

## API

The example uses `CropBlockDefinitionFactory`, native `Crops` behavior, `BlockMaterialInstance`, and `BlockPermutation`. See the [block archetype index](../../../docs/guides/blocks.md#archetype-examples).
