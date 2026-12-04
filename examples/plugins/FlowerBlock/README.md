# Flower block

Registers `flowerblock:dandelion` as an Axolotl-MP `Flower`. The native block stays flowable, non-solid, supported by dirt or mud, and flammable.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesFlowerBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/FlowerBlock_RP/README.md), then restart the server.

## Verify

Find Custom Dandelion in the Nature creative category. The plugin uses Axolotl-MP's native Flower server behavior. The pack supplies a custom cutout model and texture. Retail-client rendering is unverified.

## API

The example registers a stateless native block with `BlockDefinition`, `BlockPalette::withCustomGeometry()`, and `BlockMaterialInstance::alphaTestSingleSided()`. See the [block guide](../../../docs/guides/blocks.md).
