# Creative inventory example

This plugin registers `creativeinventory:elixir`. Adds an item to a named creative group with a client translation.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCreativeInventory.phar` output in the server `plugins/` directory.
3. Install the matching [CreativeInventory_RP resource pack](../../packs/CreativeInventory_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Elixir in the Brews group under Nature.

## What this demonstrates

CreativeInventoryInfo and the shared Customies creative group registry.

## Limits

Client rendering has not been tested with a real Bedrock client.

See the [creative inventory guide](../../../docs/guides/creative-and-crafting.md).
