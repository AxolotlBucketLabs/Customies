# Lightable block

Registers `lightableblock:redstone_lamp` as an Axolotl-MP `RedstoneLamp`. `BlockStateSchema::lightable()` maps the native lit state to a namespaced boolean client state.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesLightableBlock.phar` in Axolotl-MP's `plugins/` directory, then restart the server. No custom resource pack is needed because the palette uses the vanilla redstone lamp texture.

## Verify

Find Redstone Lamp in the Nature creative category and place it beside redstone power. Axolotl-MP supplies the native redstone behavior, and Customies serializes its lit state. The example uses one static vanilla texture, so the lit state does not switch its client visuals. Client rendering is unverified.

## API

The example uses `BlockStateSchema::lightable()` and declares the false and true client states explicitly. See the [block registry API reference](../../../docs/reference/api.md#blockregistry).
