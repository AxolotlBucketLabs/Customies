# FenceBlock

Registers `fenceblock:oak_fence` as an Axolotl-MP `Fence`. `FenceBlockDefinitionFactory` maps the native north, east, south, and west connections to typed boolean client states.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesFenceBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/FenceBlock_RP/README.md), then restart the server.

## Verify

Place the fence next to full support blocks or another matching fence and inspect its four connection states. Axolotl-MP owns native connection updates and collision. Retail-client geometry and rendering are not verified.

## API

The example uses `FenceBlockDefinitionFactory`, `FenceBlockState::all()`, and one conditional geometry for each connection combination. See the [fence archetype guide](../../../docs/guides/blocks.md#archetype-examples).
