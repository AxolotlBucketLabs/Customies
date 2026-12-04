# Grass path block

Registers `grasspathblock:grass_path` as an Axolotl-MP `GrassPath`. The server class owns its lowered collision box, support faces, dirt drops, and conversion to vanilla dirt when a solid block is placed above it.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesGrassPathBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/GrassPathBlock_RP/README.md), then restart.

## Verify

Find Custom Grass Path in the Nature creative category. Place a solid block directly above it to observe Axolotl-MP's native conversion to dirt. The pack maps the server's lowered shape to custom geometry. Retail-client rendering is unverified.

## API

The example uses `BlockDefinition::customGeometry()` with separate top, side, and bottom materials. See the [block guide](../../../docs/guides/blocks.md).
