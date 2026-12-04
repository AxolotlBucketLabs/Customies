# GlassPaneBlock

Registers `glasspaneblock:oak_glass_pane` as an Axolotl-MP `GlassPane`. `HorizontalConnectableBlockDefinitionFactory` maps its four native connection flags to typed boolean client states.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesGlassPaneBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/GlassPaneBlock_RP/README.md), then restart the server.

## Verify

Place the pane beside full support blocks or another matching thin block and inspect its connection states. Axolotl-MP supplies native connection and collision behavior. The pack uses an original alpha-tested glass-like texture. Retail-client geometry, cutout, and rendering are not verified.

## API

The example uses `HorizontalConnectableBlockDefinitionFactory`, `HorizontalConnectionBlockState::all()`, `BlockMaterialInstance::alphaTestSingleSided()`, and one geometry for each of the 16 connection combinations. See the [horizontal-connectable guide](../../../docs/guides/blocks.md#horizontal-connectable-archetype).
