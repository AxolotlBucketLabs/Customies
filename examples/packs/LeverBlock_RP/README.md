# LeverBlock_RP

Provides an oak texture and 16 geometry models for the eight native lever directions and activation states of `leverblock:oak_lever`.

## Install

Run `composer run build:examples`. Copy `build/examples/LeverBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/LeverBlock/README.md) and restart.

## Assets

The side texture is copied without modification from the [PillarBlock example](../PillarBlock_RP/README.md). See [asset attribution](ASSET_ATTRIBUTION.md). The lever geometry is illustrative because Axolotl-MP does not expose collision boxes for deriving the client model. Retail-client rendering is not verified.
