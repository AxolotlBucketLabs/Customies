# Custom entities

Registers `customentities:robot` as a server entity and provides a command to spawn it.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCustomEntities.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CustomEntities_RP/README.md), then restart the server.

## Verify

An operator can run `/customrobot` to spawn the server entity. The pack includes Microsoft's robot geometry and wheel animation.

## API

The example covers `EntityRegistry`, actor identifier synchronization, `EntityDataHelper`, and startup registration. Behavior pack AI, movement, spawn eggs, and client rendering are not verified. See the [entity guide](../../../docs/guides/entities.md).
