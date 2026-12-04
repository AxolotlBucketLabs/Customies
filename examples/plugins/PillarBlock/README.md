# Pillar block

Registers `pillarblock:oak_pillar` as an Axolotl-MP `PillarRotation` block. `PillarBlockDefinitionFactory` maps native placement axis state to the client string property.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesPillarBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/PillarBlock_RP/README.md), then restart the server.

## Verify

Find Oak Pillar in the Nature creative category and place it against each face. Axolotl-MP stores the corresponding X, Y, or Z axis. The palette uses fixed full-cube face materials, so this example does not rotate its client visuals with the axis state. Retail-client rendering is not verified.

## API

The example uses `PillarBlockDefinitionFactory`, `PillarBlockState::all()`, and a native `PillarRotationTrait`. See the [block archetype index](../../../docs/guides/blocks.md#archetype-examples).
