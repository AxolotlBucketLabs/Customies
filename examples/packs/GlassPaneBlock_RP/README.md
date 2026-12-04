# GlassPaneBlock_RP

Provides an original cutout texture and geometry variants for the 16 native horizontal connection combinations of `glasspaneblock:oak_glass_pane`.

## Install

Run `composer run build:examples`. Copy `build/examples/GlassPaneBlock.mcpack` to the server's resource pack directory and add it to `resource_stack` in `resource_packs.yml`. Configure the pack on the server for multiplayer or import it into the client for local testing. Install the [plugin](../../plugins/GlassPaneBlock/README.md) and restart.

## Assets

The texture is an original alpha-cutout design authored for this example. Geometry bounds follow Axolotl-MP `Thin` collision boxes. The pack uses the captured `alpha_test_single_sided` material helper. Retail-client cutout and rendering are not verified.
