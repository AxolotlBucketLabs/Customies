# Custom armor example

This plugin registers `customarmor:amethyst_chestplate`. Registers chest armor with an inventory icon and client armor attachable.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomArmor.phar` output in the server `plugins/` directory.
3. Install the matching [CustomArmor_RP resource pack](../../packs/CustomArmor_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Amethyst Chestplate in Equipment creative inventory and equip it.

## What this demonstrates

ItemRegistry, native Armor and Durable behavior, wearable component, and armor attachable.

## Limits

The definition uses built-in player armor geometry. Client rendering and armor behavior have not been tested in game.

See the [custom armor guide](../../../docs/guides/items.md).
