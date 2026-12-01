# Custom tools

Registers `customtools:iron_wrench` as a native iron-tier pickaxe and sends a digger component for client-side block breaking.

## Install

Build the plugin with the [example build guide](../../../docs/guides/examples.md). Install Customies and `CustomiesCustomTools.phar` in Axolotl-MP's `plugins/` directory. Install the [matching pack](../../packs/CustomTools_RP/README.md), then restart the server.

## Verify

Find Iron Wrench in Equipment creative inventory. Axolotl-MP applies native pickaxe behavior. The item definition supplies client-side block tags and dig speeds.

## API

The example uses Axolotl-MP's `Pickaxe` item type and durability, then describes client block speeds with `DiggerComponent` and a list of block tags. See the [item guide](../../../docs/guides/items.md).
