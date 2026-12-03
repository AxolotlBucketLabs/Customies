# Legacy item

Registers `legacyitem:river_token` with `ItemDefinition::legacy()` and typed legacy item data. This example does not need a resource pack.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesLegacyItem.phar` in Axolotl-MP's `plugins/` directory, then restart the server.

## Verify

The example exercises the legacy item registry path and supplies creative inventory metadata. Whether a retail client displays or renders this custom legacy item has not been verified.

## API

The example uses `LegacyItemComponents` for the legacy stack-size and stacked-by-data fields. See the [item guide](../../../docs/guides/items.md#legacy-items).
