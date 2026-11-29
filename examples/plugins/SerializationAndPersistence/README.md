# Serialization and persistence example

This plugin registers `serialization:marked_pear`. Stores a custom quality value in SavedItemData and restores it during item deserialization.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesSerializationAndPersistence.phar` output in the server `plugins/` directory.
3. Install the matching [SerializationAndPersistence_RP resource pack](../../packs/SerializationAndPersistence_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Marked Pear in Nature creative inventory. Default quality is three. Values from zero through five are supported.

## What this demonstrates

ItemRegistry serialization callbacks with SavedItemData.

## Limits

Client rendering has not been tested with a real Bedrock client.

See the [serialization and persistence guide](../../../docs/guides/persistence.md).
