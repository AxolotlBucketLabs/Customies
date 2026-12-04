# StairBlock_RP

Provides an oak texture and 40 geometry models for the native facing, half, and corner states of `stairblock:oak_stairs`.

## Install

Run `composer run build:examples`. Copy `build/examples/StairBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/StairBlock/README.md) and restart.

## Assets

The side texture is copied without modification from the [PillarBlock example](../PillarBlock_RP/README.md). See [asset attribution](ASSET_ATTRIBUTION.md). Geometry boxes are derived from the native Axolotl-MP stair collision boxes. Retail-client rendering is not verified.
