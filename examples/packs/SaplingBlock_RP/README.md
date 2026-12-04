# SaplingBlock_RP

Provides a custom sapling model and alpha-cutout textures for the unready and ready states of `saplingblock:oak_sapling`.

## Install

Run `composer run build:examples`. Copy `build/examples/SaplingBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/SaplingBlock/README.md) and restart.

## Assets

The crossed-plane sapling model and two stage textures are original assets authored for this example. The material uses Customies' captured `alpha_test_single_sided` render method. The model is illustrative because Axolotl-MP's sapling has no collision geometry. Retail-client visuals are not verified.
