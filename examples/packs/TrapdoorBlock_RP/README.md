# TrapdoorBlock_RP

Provides an oak texture and 16 geometry models for the native facing, half, and open states of `trapdoorblock:oak_trapdoor`.

## Install

Run `composer run build:examples`. Copy `build/examples/TrapdoorBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/TrapdoorBlock/README.md) and restart.

## Assets

The side texture is copied without modification from the [PillarBlock example](../PillarBlock_RP/README.md). See [asset attribution](ASSET_ATTRIBUTION.md). Geometry boxes are derived from native Axolotl-MP trapdoor collision boxes. Retail-client rendering is not verified.
