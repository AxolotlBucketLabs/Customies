# Custom entities example

This plugin registers `customentities:robot`. Registers a server entity and adapts Microsoft's sample robot model and wheel animation.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesCustomEntities.phar` output in the server `plugins/` directory.
3. Install the matching [CustomEntities_RP resource pack](../../packs/CustomEntities_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

An operator runs /customrobot in game to spawn a static server entity with the sample client geometry.

## What this demonstrates

EntityRegistry, actor identifier synchronization, EntityDataHelper, and STARTUP registration.

## Limits

The sample Behavior Pack is omitted. AI, movement, spawn eggs, and client rendering have not been tested in a real Bedrock client.

See the [custom entities guide](../../../docs/guides/entities.md).
