# Custom weapons example

This plugin registers `customweapons:amethyst_sword`. Registers an Amethyst Sword with server-side sword behavior.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomWeapons.phar` output in the server `plugins/` directory.
3. Install the matching [CustomWeapons_RP resource pack](../../packs/CustomWeapons_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Amethyst Sword in Equipment creative inventory.

## What this demonstrates

ItemRegistry, Sword subclass, durability, and icon component.

## Limits

Client rendering has not been tested with a real Bedrock client.

See the [custom weapons guide](../../../docs/guides/items.md).
