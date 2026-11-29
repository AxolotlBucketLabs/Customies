# Block permutations

Registers `blockpermutations:numbered_die` with a Boolean `charged` state. The resource pack assigns a numbered texture to each block face.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesBlockPermutations.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/BlockPermutations_RP/README.md), then restart the server.

## Verify

Find Numbered Die in Nature creative inventory and place it. Both states use the same face textures.

## API

This example covers generated states, serialization, deserialization, client state order, and palette properties. It does not demonstrate state-dependent rendering. See the [block guide](../../../docs/guides/blocks.md).
