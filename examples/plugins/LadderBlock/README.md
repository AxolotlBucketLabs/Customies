# LadderBlock

Registers `ladderblock:oak_ladder` as an Axolotl-MP `Ladder`. `HorizontalFacingBlockDefinitionFactory` maps native facing to a typed client property.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesLadderBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/LadderBlock_RP/README.md), then restart the server.

## Verify

Attach ladders to full support blocks facing each horizontal direction, then climb them. Axolotl-MP owns placement, support checks, climbing, and collision. Retail-client rendering is not verified.

## API

The example uses `HorizontalFacingBlockDefinitionFactory`, `HorizontalFacingBlockState::all()`, and one geometry for each facing. See the [horizontal-facing block guide](../../../docs/guides/blocks.md#horizontal-facing-blocks).
