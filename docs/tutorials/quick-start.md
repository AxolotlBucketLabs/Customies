# Quick start

This tutorial uses the [CustomItems plugin](../../examples/plugins/CustomItems/README.md) and its [resource pack](../../examples/packs/CustomItems_RP/README.md). The complete, runnable source is in the example.

## Requirements

- Axolotl-MP with the native `DynamicContentRegistry` API.
- PHP 8.4 or 8.5.
- Customies installed as a plugin.
- A resource pack that defines the item's texture key.

Customies and its consumers load during `STARTUP`. The server closes the shared registry before worlds load.

## Register an item

1. Set `load: STARTUP` in the consumer's `plugin.yml` and add `Customies` to `depend`.
2. In `onEnable()`, get the shared plugin and pass its item registry to your registration method. The example entry point does this in [`CustomItemsPlugin.php`](../../examples/plugins/CustomItems/src/CustomItemsPlugin.php).
3. Call `ItemRegistry::register()` with a namespaced identifier, an item factory, and optional component data. See the exact item and icon data in [`ExampleContent.php`](../../examples/plugins/CustomItems/src/ExampleContent.php).
4. Add the matching texture key to the resource pack atlas. The [CustomItems_RP pack](../../examples/packs/CustomItems_RP/README.md) shows the client-side definition.

Axolotl-MP assigns the numeric type ID. Use the same namespaced identifier in the registration, item registry data, and resource definitions. Client components do not implement server gameplay behavior.

## Install and verify

Build the consumer plugin and pack using their READMEs. Install both with Customies and restart the server. Find Iron Key in Nature creative inventory.

Local integration checks cover server registration and packet data. The icon has not been tested in a real Bedrock client.
