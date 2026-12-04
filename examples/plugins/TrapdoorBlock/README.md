# TrapdoorBlock

Registers `trapdoorblock:oak_trapdoor` as an Axolotl-MP `WoodenTrapdoor`. `TrapdoorBlockDefinitionFactory` maps native facing, top-half, and open state to typed client properties.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesTrapdoorBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/TrapdoorBlock_RP/README.md), then restart the server.

## Verify

Place the trapdoor on different faces, then open and close it. Axolotl-MP owns placement, interaction, support checks, and collision. Retail-client rendering is not verified.

## API

The example uses `TrapdoorBlockDefinitionFactory`, `TrapdoorBlockState::all()`, and one geometry for each native facing, half, and open state. See the [trapdoor archetype guide](../../../docs/guides/blocks.md#archetype-examples).
