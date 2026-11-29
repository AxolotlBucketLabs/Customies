# Quick start

The [CustomItems example](../../examples/plugins/CustomItems/README.md) registers a data-driven item. Its [matching pack](../../examples/packs/CustomItems_RP/README.md) supplies the icon.

## Requirements

- Axolotl-MP containing the native `DynamicContentRegistry` API.
- PHP 8.4 or PHP 8.5.
- Customies installed as a plugin.
- A resource pack entry for the item's texture alias.

Customies and its consumers register during `STARTUP`. The shared registry closes before worlds load.

## Register an item

Use the server-assigned type ID in the item factory and Bedrock registry data. The item identifier, `name`, and resource pack key must agree.

```php
$items->register(
    "example:iron_key",
    static fn(int $typeId) => new Item(new ItemIdentifier($typeId), "Iron Key"),
    static fn(int $typeId, Item $item) => CompoundTag::create()
        ->setTag("components", CompoundTag::create()
            ->setTag("minecraft:icon", CompoundTag::create()->setString("texture", "example:iron_key")))
        ->setInt("id", $typeId)
        ->setString("name", "example:iron_key")
);
```

Inspect the complete [CustomItems plugin](../../examples/plugins/CustomItems/README.md) and its [resource pack](../../examples/packs/CustomItems_RP/README.md).

## Install and verify

Install Customies, the consumer PHAR, and the matching pack. Restart the server and find Iron Key in Nature creative inventory.

Local registration and packet behavior are integration-tested. Icon rendering has not been tested with a real Bedrock client.
