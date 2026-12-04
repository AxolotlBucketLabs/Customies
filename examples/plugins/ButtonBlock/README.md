# ButtonBlock

Registers `buttonblock:oak_button` as an Axolotl-MP `WoodenButton`. `ButtonBlockDefinitionFactory` maps native six-way facing and pressed state to typed client properties.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesButtonBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/ButtonBlock_RP/README.md), then restart the server.

## Verify

Place buttons on floor, ceiling, and walls, then activate them. Axolotl-MP owns support checks, interaction, and redstone timing. The pack's cuboid geometry demonstrates all facing and pressed permutations. Retail-client rendering is not verified.

## API

The example uses `ButtonBlockDefinitionFactory`, `ButtonBlockState::all()`, and one geometry per facing and pressed state. See the [button archetype guide](../../../docs/guides/blocks.md#archetype-examples).
