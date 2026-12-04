# FenceGateBlock

Registers `fencegateblock:oak_fence_gate` as an Axolotl-MP `FenceGate`. `FenceGateBlockDefinitionFactory` maps native facing, open, and in-wall state to typed client properties.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesFenceGateBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/FenceGateBlock_RP/README.md), then restart the server.

## Verify

Place and open fence gates beside walls. Axolotl-MP owns placement, interaction, wall checks, collision, and fuel behavior. Pack geometry is illustrative because the native class returns no collision boxes while open. Retail-client rendering is not verified.

## API

The example uses `FenceGateBlockDefinitionFactory`, `FenceGateBlockState::all()`, and one geometry for each facing, open, and in-wall state. See the [fence gate archetype guide](../../../docs/guides/blocks.md#fence-gate-archetype).
