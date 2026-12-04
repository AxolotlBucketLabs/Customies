# LeavesBlock

Registers `leavesblock:oak_leaves` as Axolotl-MP `Leaves`. `LeavesBlockDefinitionFactory` maps the native no-decay and check-decay flags to two typed boolean client states.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesLeavesBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/LeavesBlock_RP/README.md), then restart the server.

## Verify

Place the leaves and inspect their persistent state. Axolotl-MP marks player-placed leaves as no-decay. If you enable native decay state through block logic, Axolotl-MP evaluates nearby logs and performs its native oak leaf drop behavior. That drop table produces vanilla oak saplings, apples, or sticks according to its native chance rules. It does not produce a custom sapling item.

## API

The example uses `LeavesBlockDefinitionFactory`, `LeavesBlockState::all()`, and `BlockMaterialInstance::alphaTestSingleSided()`. See the [leaves archetype guide](../../../docs/guides/blocks.md#archetype-examples).
