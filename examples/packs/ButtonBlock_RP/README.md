# ButtonBlock_RP

Provides an oak texture and 12 cuboid geometry models for the six native facing and pressed states of `buttonblock:oak_button`.

## Install

Run `composer run build:examples`. Copy `build/examples/ButtonBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/ButtonBlock/README.md) and restart.

## Assets

The side texture is copied without modification from the [PillarBlock example](../PillarBlock_RP/README.md). See [asset attribution](ASSET_ATTRIBUTION.md). The cuboid model is an example visual authored for this pack because Axolotl-MP's button has no collision boxes from which to derive a model. Retail-client rendering is not verified.
