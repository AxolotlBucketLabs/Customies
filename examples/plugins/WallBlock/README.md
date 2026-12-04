# Wall block

Registers `wallblock:stone_wall` as an Axolotl-MP `Wall`. `WallBlockDefinitionFactory` maps its post flag and four cardinal connection values. Axolotl-MP currently calculates `none` and `short` connections only. The palette still includes all 162 schema states, including `tall`, for the protocol mapping.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesWallBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/WallBlock_RP/README.md), then restart the server.

## Verify

Find Stone Wall in the Construction creative category and place it beside another Stone Wall and solid blocks. Axolotl-MP recalculates native connections. The pack includes a center post and short arms for all 16 native connection combinations. Taller connection values are present in the state schema but are not emitted by Axolotl-MP. Client rendering is unverified.

## API

The example uses `WallBlockDefinitionFactory`, `WallBlockState::all()`, and `BlockPermutation` to connect server states to pack geometry. See the [block archetype index](../../../docs/guides/blocks.md#archetype-examples).
