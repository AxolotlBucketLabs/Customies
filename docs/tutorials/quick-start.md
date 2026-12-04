# Quick start

Install the bundled Iron Key example on Axolotl-MP, then see how its plugin registers the item.

## Install and verify Iron Key

Use an Axolotl-MP revision supported by Customies and PHP 8.4. Follow the [installation instructions](../../README.md#install) to download and extract the build artifact. Use these files from the same archive:

1. Copy `Customies.phar` and `examples/CustomItems/CustomiesCustomItems.phar` to the server's `plugins/` directory.
2. Copy `examples/CustomItems.mcpack` to the server's `resource_packs/` directory. In `resource_packs/resource_packs.yml`, add the filename to the existing `resource_stack` list:

   ```yaml
   resource_stack:
     - CustomItems.mcpack
   ```

3. Restart the server and join with a supported Bedrock client. Accept the server resource packs if prompted, then look for **Iron Key** in the **Items** category of the Creative inventory.

If the artifact is unavailable, [build the PHARs and pack locally](../guides/examples.md). If the item or icon is missing, see [troubleshooting](../guides/troubleshooting.md).

## Register your own item

1. Set `load: STARTUP` in the consumer's `plugin.yml` and add `Customies` to `depend`.
2. In `onEnable()`, get the shared plugin and pass its item registry to your registration method. The example entry point does this in [`CustomItemsPlugin.php`](../../examples/plugins/CustomItems/src/CustomItemsPlugin.php).
3. Call `ItemRegistry::register()` with `ItemDefinition::simple()`. It uses the item identifier as the icon texture key by default. See [`ExampleContent.php`](../../examples/plugins/CustomItems/src/ExampleContent.php).
4. Add that texture key to `textures/item_texture.json` in the resource pack. The [Iron Key atlas](../../examples/packs/CustomItems_RP/textures/item_texture.json) shows the mapping.

Axolotl-MP assigns the numeric type ID. Use the same namespaced identifier in the registration and any resource definitions that reference the item. Implement server gameplay in the PHP item class.
