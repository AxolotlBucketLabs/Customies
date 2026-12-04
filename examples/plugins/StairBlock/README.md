# StairBlock

Registers `stairblock:oak_stairs` as an Axolotl-MP `Stair`. `StairBlockDefinitionFactory` maps native facing, top-half, and corner state to typed client properties.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesStairBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/StairBlock_RP/README.md), then restart the server.

## Verify

Place stairs facing each horizontal direction, upside down, and next to other stairs to create inner and outer corners. Axolotl-MP owns native placement, corner updates, collision, and support checks. Retail-client geometry and rendering are not verified.

## API

The example uses `StairBlockDefinitionFactory`, `StairBlockState::all()`, and one custom geometry for each state. See the [stair archetype guide](../../../docs/guides/blocks.md#archetype-examples).
