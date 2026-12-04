# DoorBlock_RP

Provides an oak texture and 16 geometry models for the facing, hinge, and open states of `doorblock:oak_door`. Upper and lower block halves use the same geometry.

## Install

Run `composer run build:examples`. Copy `build/examples/DoorBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/DoorBlock/README.md) and restart.

## Assets

The side texture is copied without modification from the [PillarBlock example](../PillarBlock_RP/README.md). See [asset attribution](ASSET_ATTRIBUTION.md). Geometry boxes are derived from native Axolotl-MP door collision boxes. Retail-client rendering is not verified.
