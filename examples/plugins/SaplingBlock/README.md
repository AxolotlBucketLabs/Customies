# SaplingBlock

Registers `saplingblock:oak_sapling` as an Axolotl-MP `Sapling`. `SaplingBlockDefinitionFactory` maps its native ready flag to a typed boolean client state.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesSaplingBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/SaplingBlock_RP/README.md), then restart the server.

## Verify

Place the sapling on dirt or mud and wait for native random ticks, or use fertilizer to trigger growth. Axolotl-MP handles readiness and generates a native oak tree. Client geometry and ready-stage visuals are supplied by the pack and have not been checked in a retail client.

## API

The example uses `SaplingBlockDefinitionFactory`, `SaplingBlockState::all()`, and alpha-tested material instances for the unready and ready stages. See the [sapling archetype guide](../../../docs/guides/blocks.md#sapling-archetype).
