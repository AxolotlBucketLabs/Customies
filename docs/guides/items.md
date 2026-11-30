# Custom items

`ItemRegistry::register()` assigns a server item type ID, registers a prototype, connects parser and saved-data handlers, and optionally sends component data to Bedrock. The prototype factory must return an `Item` with the assigned ID and a stable class.

Customies clones the factory result before using it as the internal prototype. If a custom item stores mutable object properties, implement `__clone()` to copy those properties when item instances are cloned.

## Component-based and legacy entries

Pass `componentDataFactory` to emit the registry entry as a data-driven item. The callback must return a compound containing the same `name` and `id` values plus a `components` compound. Without it, Customies emits a legacy item registry entry. Customies enables the data-driven item experiment at startup when a component item is registered.

Customies validates this outer packet shape. It does not implement or validate every Bedrock item component schema. Check component behavior against the Bedrock clients you support. Add-On component JSON cannot be copied wholesale into packet NBT.

Inside a helper that receives `ItemRegistry $items`, register an item as follows. `textures.default` must match a key in the resource pack's `textures/item_texture.json`. See the [complete CustomItems example](../../examples/plugins/CustomItems/src/ExampleContent.php) for startup wiring, imports, and the matching pack key.

```php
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
```

The registration callbacks run synchronously during plugin startup. Customies closes its registration window when Axolotl-MP first sends a content initialization packet. The server sends item entries later in the startup sequence.

```mermaid
sequenceDiagram
    participant Consumer as Consumer plugin
    participant Registry as Customies ItemRegistry
    participant Native as Axolotl-MP item APIs
    participant Client as Bedrock client

    Consumer->>Registry: register(identifier, factory, componentDataFactory, creativeInfo)
    Registry->>Consumer: factory(typeId)
    Consumer-->>Registry: Item prototype
    opt Data-driven item
        Registry->>Consumer: componentDataFactory(typeId, prototype)
        Consumer-->>Registry: name, id, and components NBT
    end
    Registry->>Native: validate entry and register native mappings
    Registry-->>Consumer: assigned type ID
    Native->>Client: ItemRegistryPacket during pre-spawn
```

Use native Axolotl item types such as `Food`, `Pickaxe`, or `Durable` for server behavior. A client item component does not implement a server effect. For example, a cooldown component alone does not enforce a server cooldown, and a food component alone does not update hunger on the server.

## Lookup and identity

`get($identifier, $amount)` throws for an unknown name. `tryGet()` returns `null`. Both return a fresh clone, and the amount must be positive. Keep identifiers stable because item saves are keyed by them.

Item identifiers must be lowercase namespaced identifiers. Let Axolotl-MP allocate the numeric type ID. Do not reserve or hard-code one.

## Creative inventory

Pass `CreativeInventoryInfo` to register the item in the server creative inventory. Reuse an existing category and group identity when you want multiple plugins' content together. The client may also require matching client component or localization data. See [creative groups and recipes](creative-and-crafting.md).

Start with the [CustomItems example](../../examples/plugins/CustomItems/README.md). Separate examples cover [components](../../examples/plugins/CustomComponents/README.md), [tools](../../examples/plugins/CustomTools/README.md), [weapons](../../examples/plugins/CustomWeapons/README.md), [armor](../../examples/plugins/CustomArmor/README.md), and [food](../../examples/plugins/CustomFood/README.md). Each page links to its matching resource pack.
