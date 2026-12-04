# Custom blocks

Registers `customblocks:red_die` as a full-cube block and block item.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCustomBlocks.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CustomBlocks_RP/README.md), then restart the server.

## Verify

Find Red Die in the Construction creative category and place it. It remains ungrouped as a single example block.

## API

The example registers a single-state block with `BlockDefinition::fullCube()` and adds it through `BlockRegistry`. See the [block guide](../../../docs/guides/blocks.md).
