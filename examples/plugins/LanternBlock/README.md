# Lantern block

Registers `lanternblock:oak_lantern` as an Axolotl-MP `Lantern`. `LanternBlockDefinitionFactory` maps native floor and ceiling placement to a byte-backed client state.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesLanternBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/LanternBlock_RP/README.md), then restart the server.

## Verify

Place the lantern on the floor and under a supported block. Axolotl-MP supplies native support checks, hanging state, collision, and light level. Retail-client rendering is not verified.

## API

The example uses `LanternBlockDefinitionFactory`, `LanternBlockState::all()`, a typed block palette, and one conditional geometry permutation. See the [lantern archetype guide](../../../docs/guides/blocks.md#archetype-examples).
