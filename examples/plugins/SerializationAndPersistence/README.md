# Item serialization and persistence

Registers `serialization:marked_pear` with a custom quality value stored through `SavedItemData` callbacks.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesSerializationAndPersistence.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/SerializationAndPersistence_RP/README.md), then restart the server.

## Verify

Find Marked Pear in Nature creative inventory. New items start at quality three. Values from zero through five are supported.

## API

The example pairs serialization and deserialization callbacks. It does not replace a full save and restart test with persistent world data. See the [persistence guide](../../../docs/guides/persistence.md).
