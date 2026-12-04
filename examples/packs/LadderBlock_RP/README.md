# LadderBlock_RP

Provides an oak texture and four thin geometry models for the native facing states of `ladderblock:oak_ladder`.

## Install

Run `composer run build:examples`. Copy `build/examples/LadderBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/LadderBlock/README.md) and restart.

## Assets

The side texture is copied without modification from the [PillarBlock example](../PillarBlock_RP/README.md). See [asset attribution](ASSET_ATTRIBUTION.md). Geometry planes match native Axolotl-MP ladder collision boxes. Retail-client rendering is not verified.
