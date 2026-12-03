# Custom entities

Registers `customentities:robot` as a server entity, provides a command to spawn it, and restores a sample serial value through a custom NBT factory.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCustomEntities.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CustomEntities_RP/README.md), then restart the server.

## Verify

An operator can run `/customrobot` to spawn the server entity. The pack includes Microsoft's robot geometry and wheel animation.

## API

The example covers `EntityRegistry`, actor identifier synchronization, a custom creation factory, and entity save data. It does not provide behavior-pack AI, movement, or spawn eggs. See the [entity guide](../../../docs/guides/entities.md).
