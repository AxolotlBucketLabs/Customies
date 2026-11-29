# Custom tools example

This plugin registers `customtools:iron_wrench`. Implements an Iron Wrench using Axolotl-MP's native pickaxe behavior.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomTools.phar` output in the server `plugins/` directory.
3. Install the matching [CustomTools_RP resource pack](../../packs/CustomTools_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Iron Wrench in Equipment creative inventory. It has Iron-tier pickaxe behavior.

## What this demonstrates

ItemRegistry, Pickaxe subclass, durability, and icon component.

## Limits

Client rendering has not been tested with a real Bedrock client.

See the [custom tools guide](../../../docs/guides/items.md).
