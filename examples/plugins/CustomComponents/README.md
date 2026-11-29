# Custom components example

This plugin registers `customcomponents:glinting_goo`. Adds the Bedrock glint and hand-equipped components to an item.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomComponents.phar` output in the server `plugins/` directory.
3. Install the matching [CustomComponents_RP resource pack](../../packs/CustomComponents_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Glinting Goo in Nature creative inventory. It uses Bedrock's glint component.

## What this demonstrates

ItemRegistry and minecraft:glint and minecraft:hand_equipped item components.

## Limits

Client rendering has not been tested with a real Bedrock client.

See the [custom components guide](../../../docs/guides/items.md).
