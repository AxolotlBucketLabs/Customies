# Block permutations example

This plugin registers `blockpermutations:numbered_die`. Registers a Boolean charged state and six per-face textures.

## Install

1. Build Customies and this plugin from the repository root. See the [example build guide](../../../docs/guides/examples.md).
2. Install the Customies PHAR and the `CustomiesBlockPermutations.phar` output in the server `plugins/` directory.
3. Install the matching [BlockPermutations_RP resource pack](../../packs/BlockPermutations_RP/README.md) on the server and client.
4. Restart the server so registration runs during STARTUP.

## Expected behavior

Find Numbered Die in Nature creative inventory. Each block face uses a different numbered sample texture.

## What this demonstrates

Block state serialization, deserialization, client state order, palette properties, and material instances.

## Limits

Both charged states use the same face map. State-dependent texture changes are not demonstrated.

See the [block permutations guide](../../../docs/guides/blocks.md).
