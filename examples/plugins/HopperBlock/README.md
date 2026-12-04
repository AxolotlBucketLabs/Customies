# Hopper block

Registers `hopperblock:stone_hopper` as an Axolotl-MP `Hopper`. `HopperBlockDefinitionFactory` maps its facing and powered state. The block identifier binds Axolotl-MP's registered hopper tile, which provides a persistent inventory that players can open.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesHopperBlock.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/HopperBlock_RP/README.md), then restart the server.

## Verify

Find Stone Hopper in the Construction creative category. Place it, open its inventory, and move items manually. Axolotl-MP currently leaves hopper scheduled updates, redstone, sucking, and item transfer unimplemented. The pack maps five facing geometries, while powered state does not alter its shape. Retail-client rendering is unverified.

## API

The example uses `HopperBlockDefinitionFactory`, `HopperBlockState::all()`, and Axolotl-MP's `BlockIdentifier` tile binding. See the [hopper archetype guide](../../../docs/guides/blocks.md#archetype-examples).
