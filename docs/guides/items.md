# Custom items

`ItemRegistry::register()` accepts an `ItemDefinition`. Customies allocates the item ID, registers parser and saved-data handlers, and optionally adds Bedrock component data. The factory receives the allocated ID and must always return the same item class.

Customies clones the factory result before retaining it. If an item stores mutable object properties, implement `__clone()` to copy them.

## Register an item

The previous API required consumers to build the entire item-registry NBT envelope. The definition API keeps the identifier, factory, components, creative placement, and persistence callbacks together.

```php
// Before: the consumer assembled registry metadata and nested icon NBT.
$items->register(
	"example:topaz",
	static fn(int $typeId) : Item => new Item(new ItemIdentifier($typeId), "Topaz"),
	static fn(int $typeId, Item $item) : CompoundTag => CompoundTag::create()
		->setTag("components", CompoundTag::create()
			->setTag("item_properties", CompoundTag::create()
				->setTag("minecraft:icon", CompoundTag::create()
					->setTag("textures", CompoundTag::create()->setString("default", "example:topaz")))))
		->setInt("id", $typeId)
		->setString("name", "example:topaz")
);

// Now: Customies assembles the registry envelope.
$items->register(new ItemDefinition(
	identifier: "example:topaz",
	factory: static fn(int $typeId) : Item => new Item(new ItemIdentifier($typeId), "Topaz"),
	components: ItemComponents::create()->icon("example:topaz"),
	creativeInfo: new CreativeInventoryInfo(CreativeCategory::NATURE)
));
```

`ItemComponents` provides typed helpers for icons, stack size, durability, food, use timing, use animation, glint, hand rendering, and wearable slots. Wearable slots use the `WearableSlot` enum because Bedrock defines a fixed set. `useAnimation()` remains a string because Bedrock defines its value as an open string. A component factory can derive values from the created item prototype, such as a tool's actual durability:

```php
$items->register(new ItemDefinition(
	identifier: "example:wrench",
	factory: static fn(int $typeId) : IronWrench => new IronWrench(new ItemIdentifier($typeId)),
	components: static fn(IronWrench $item) : ItemComponents => ItemComponents::create()
		->icon("example:wrench")
		->handEquipped()
		->maxDurability($item->getMaxDurability())
));
```

Use `component($identifier, $tag)` for other item components and `itemProperty($identifier, $tag)` for `item_properties` entries. These methods preserve the NBT tag type and reject duplicate keys. They do not validate every Bedrock component schema. Add-On JSON is not a substitute for the packet NBT schema.

Omit `components` to register an item without data-driven component data. When components are present, Customies builds the required `name`, `id`, and `components` envelope and enables the data-driven item experiment.

The component callback runs synchronously during startup, after the item factory. Customies closes registration when Axolotl-MP first sends a content initialization packet.

```mermaid
sequenceDiagram
    participant Consumer as Consumer plugin
    participant Registry as Customies ItemRegistry
    participant Native as Axolotl-MP item APIs
    participant Client as Bedrock client

    Consumer->>Registry: register(ItemDefinition)
    Registry->>Consumer: factory(typeId)
    Consumer-->>Registry: Item prototype
    opt Component data requested
        Registry->>Consumer: components(prototype)
        Consumer-->>Registry: ItemComponents
        Registry->>Registry: Build name, id, and components NBT
    end
    Registry->>Native: Validate and register item mappings
    Native->>Client: ItemRegistryPacket during startup
```

Use native Axolotl-MP item types such as `Food`, `Pickaxe`, or `Durable` for server behavior. A client component does not implement a server effect. For example, a cooldown component alone does not enforce a server cooldown.

## Lookup and creative inventory

`get($identifier, $amount)` throws for an unknown item. `tryGet()` returns `null`. Both methods return a clone, and the amount must be positive. Keep identifiers stable because saved items use them.

Pass `CreativeInventoryInfo` to add the item to creative inventory. Reuse a category and group identity to combine related items from independent plugins. Client localization or resource pack data may also be needed. See [creative groups and recipes](creative-and-crafting.md).

Start with the [CustomItems example](../../examples/plugins/CustomItems/README.md). Separate examples cover [components](../../examples/plugins/CustomComponents/README.md), [tools](../../examples/plugins/CustomTools/README.md), [weapons](../../examples/plugins/CustomWeapons/README.md), [armor](../../examples/plugins/CustomArmor/README.md), and [food](../../examples/plugins/CustomFood/README.md).
