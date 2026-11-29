# Custom food example

This plugin registers `customfood:hard_biscuit`. Registers a food item with a sample icon and server food values.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomFood.phar` output in the server `plugins/` directory.
3. Install the matching [CustomFood_RP resource pack](../../packs/CustomFood_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Hard Biscuit in Nature creative inventory. It restores five food points and six saturation points.

## What this demonstrates

ItemRegistry, native Food subclass, food and use modifier components.

## Limits

Client rendering has not been tested with a real Bedrock client.

See the [custom food guide](../../../docs/guides/items.md).
