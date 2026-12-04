# LeavesBlock_RP

Provides an original alpha-cutout leaf texture for `leavesblock:oak_leaves`. The model uses the full-block geometry and stays visually static across the native decay states.

## Install

Run `composer run build:examples`. Copy `build/examples/LeavesBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/LeavesBlock/README.md) and restart.

## Assets

The 16x16 cutout leaf texture is an original asset authored for this example. The pack uses the captured `alpha_test_single_sided` material helper. Retail-client rendering is not verified.
