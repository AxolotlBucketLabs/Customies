# Creative inventory

Registers an elixir item and herb planter block in one named creative group.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCreativeInventory.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CreativeInventory_RP/README.md), then restart the server.

## Verify

The server adds Elixir and Herb Planter to the Herbalism group under Nature. The group uses a honey bottle as its explicit icon.

## API

The example shares one `CreativeInventoryInfo` group identity across an item and a block. Its resource pack provides the group and block names. The [creative inventory guide](../../../docs/guides/creative-and-crafting.md) explains vanilla groups, custom groups, icons, and cross-plugin sharing.
