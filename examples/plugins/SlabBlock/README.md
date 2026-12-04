# Slab block

Registers `slabblock:oak_slab` as an Axolotl-MP `Slab`. `SlabBlockDefinitionFactory` maps native bottom, top, and double states to the resource pack's string state property.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesSlabBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/SlabBlock_RP/README.md), then restart the server.

## Verify

Place slabs from the Creative inventory, place a second slab into the open half, and inspect the server block state. Axolotl-MP handles native placement, merging, collision, and drops. Retail-client rendering is not verified.

## API

The example uses `SlabBlockDefinitionFactory`, `SlabType::BOTTOM`, `SlabType::TOP`, and `SlabType::DOUBLE`. The pack supplies a separate geometry identifier for each state. See the [block archetype index](../../../docs/guides/blocks.md#archetype-examples).
