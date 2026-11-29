# Custom item components

Registers `customcomponents:glinting_goo` with `minecraft:glint` and `minecraft:hand_equipped` component data.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCustomComponents.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CustomComponents_RP/README.md), then restart the server.

## Verify

Find Glinting Goo in Nature creative inventory. The example sends the component data, but its client effect is not verified.

## API

The component callback supplies client data. It does not add server gameplay behavior. See the [item guide](../../../docs/guides/items.md).
