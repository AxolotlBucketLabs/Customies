# Custom items example

This plugin registers `customitems:iron_key`. Registers a data-driven item with a 16×16 icon.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomItems.phar` output in the server `plugins/` directory.
3. Install the matching [CustomItems_RP resource pack](../../packs/CustomItems_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Iron Key in Nature creative inventory.

## What this demonstrates

ItemRegistry and the Bedrock icon component.

## Limits

Client rendering has not been tested with a real Bedrock client.

See the [custom items guide](../../../docs/guides/items.md).
