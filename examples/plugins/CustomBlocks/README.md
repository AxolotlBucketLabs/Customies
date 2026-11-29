# Custom blocks example

This plugin registers `customblocks:red_die`. Registers a full cube block and block item with a sample texture.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomBlocks.phar` output in the server `plugins/` directory.
3. Install the matching [CustomBlocks_RP resource pack](../../packs/CustomBlocks_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Red Die in Nature creative inventory and place it.

## What this demonstrates

BlockRegistry, BlockStateData, full block geometry, and material instances.

## Limits

Client rendering has not been tested with a real Bedrock client.

See the [custom blocks guide](../../../docs/guides/blocks.md).
