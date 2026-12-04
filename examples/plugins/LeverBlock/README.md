# LeverBlock

Registers `leverblock:oak_lever` as an Axolotl-MP `Lever`. `LeverBlockDefinitionFactory` maps the eight native facing values and activation state to typed client properties.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesLeverBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/LeverBlock_RP/README.md), then restart the server.

## Verify

Place the lever on floors, ceilings, and walls, then activate it. Axolotl-MP owns support checks, interaction, and redstone state. The pack's lever geometry is illustrative. Retail-client rendering is not verified.

## API

The example uses `LeverBlockDefinitionFactory`, `LeverBlockState::all()`, and one geometry for each direction and activation state. See the [block archetype index](../../../docs/guides/blocks.md#archetype-examples).
