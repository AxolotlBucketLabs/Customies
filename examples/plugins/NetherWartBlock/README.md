# Nether wart block

Registers `netherwartblock:nether_wart` as an Axolotl-MP `NetherWartPlant`. `AgeableBlockDefinitionFactory` maps all four native ages. Axolotl-MP retains soul-sand support, random growth, and mature drops.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesNetherWartBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/NetherWartBlock_RP/README.md), then restart the server.

## Verify

Find Nether Wart in the Nature creative category and plant it on soul sand. Axolotl-MP owns support checks, growth ticks, and drops. The pack maps the four ages to illustrative custom geometry. Retail-client growth visuals are unverified.

## API

The example uses `AgeableBlockDefinitionFactory`, `AgeableBlockState::all()`, and `BlockPermutation` for age-specific geometry. See the [crop and ageable guide](../../../docs/guides/blocks.md#crop-and-ageable-blocks).
