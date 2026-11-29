# CustomEntities_RP

Provides the client entity definition, robot geometry, texture, and wheel animation for `customentities:robot`.

## Install

Run `composer run build:examples`. Copy `build/examples/CustomEntities.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/CustomEntities/README.md) and restart. See the [resource pack guide](../../../docs/guides/resource-packs.md).

## Assets and checks

See [asset attribution](ASSET_ATTRIBUTION.md) for sources and license terms. `composer run test:resource-pack` checks pack structure and references. It does not verify entity rendering or animation.
