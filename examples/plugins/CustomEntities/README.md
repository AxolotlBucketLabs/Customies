# Custom entities

Registers `customentities:robot` as a server entity, restores a sample serial value through a custom NBT factory, and adds a matching `customentities:robot_spawn_egg` item.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCustomEntities.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CustomEntities_RP/README.md), then restart the server.

## Verify

An operator can run `/customrobot` to spawn the server entity. The robot spawn egg is registered in the Items creative category and uses the matching pack icon. Retail-client use of the custom spawn egg has not been verified.

## API

The example covers `EntityRegistry`, actor identifier synchronization, a custom creation factory, entity save data, and `EntitySpawnEggFactory`. It does not provide behavior-pack AI or movement. See the [entity guide](../../../docs/guides/entities.md).
