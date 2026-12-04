# DoorBlock

Registers `doorblock:oak_door` as an Axolotl-MP `Door`. `DoorBlockDefinitionFactory` maps native facing, top-half, hinge, and open state to typed client properties.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesDoorBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/DoorBlock_RP/README.md), then restart the server.

## Verify

Place and use the door to check its two halves, facing, hinge, and open state. Axolotl-MP owns placement, interaction, support checks, and collision. Retail-client rendering is not verified.

## API

The example uses `DoorBlockDefinitionFactory`, `DoorBlockState::all()`, and one geometry per facing, hinge, and open combination. See the [block archetype index](../../../docs/guides/blocks.md#archetype-examples).
