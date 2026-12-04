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

Use `ItemComponents` to build common registry data such as damage, durability, tags, and wearable slots. The [API reference](../reference/api.md#typed-item-components) lists the available helpers, encoded fields, and validation rules. Registry data does not automatically add matching Axolotl-MP gameplay.

For custom armor, use an Axolotl-MP `Armor` subclass for server-side defense and durability. `ItemComponents::forArmor($item)` derives its durability, wearable slot, protection, stack size, and fire resistance for the client registry. It supports Axolotl-MP's head, chest, legs, and feet slots. Use `ItemComponents::forTool($item)` for a native tool's attack damage, durability, and fire resistance. The tool preset does not choose client hand rendering or infer digger rules. Axolotl-MP's `Bow` and `Trident` extend `Tool`, so this preset covers their native attack and durability values. `ItemComponents::forDurable($item)` derives durability and native fire resistance for other durable items, including `FishingRod`. Use `wearable()` directly for other client wearable slots. `ProjectileItem::getThrowForce()` is a server launch value and does not establish the Bedrock projectile identifier or `throwable` component fields. Configure `projectile()` and `throwable()` from verified registry data, and implement server launch behavior in the item class. A decoded ItemRegistry packet from Axolotl-PM 5.51.3 with Bedrock 1.26.60 (protocol 2225) contained `protection` and `slot` in the custom item's `minecraft:wearable` compound. That capture describes the encoded packet only. It does not establish whether a client accepts undocumented fields. Add-On component references describe pack JSON and are not proof of network NBT.

In Axolotl-PM 5.51.3, `ArmorTypeInfo` stores toughness, but `Living::applyDamageModifiers()` calculates armor reduction without reading it. `Living::knockBack()` reads the entity's knockback-resistance attribute rather than summing worn armor. Customies does not apply either gameplay stat. Consumers that need toughness or knockback resistance must implement that behavior server-side and verify the client-facing description separately.

Bedrock Wiki reports that `bow`, `block`, `camera`, `crossbow`, and `none` can show broken third-person animations. Prefer `eat`, `drink`, `brush`, `spear`, or `spyglass` when you need a visible animation.

```php
$items->register(new ItemDefinition(
	identifier: "example:wrench",
	factory: static fn(int $typeId) : IronWrench => new IronWrench(new ItemIdentifier($typeId)),
	components: static fn(IronWrench $item) : ItemComponents => ItemComponents::forTool($item)
		->icon("example:wrench")
		->handEquipped()
		->miningSpeed(1.0)
		->itemTags(["example:tools"])
));
```

Use the typed helpers for common item data. `maxDurability()` accepts optional damage-chance bounds, and `DiggerComponent` describes block speeds without hand-building Bedrock NBT keys:

```php
$components = ItemComponents::create()
	->attackDamage(7)
	->enchantable(slot: EnchantableSlot::MELEE_SPEAR, value: 13)
	->canDestroyInCreative()
	->maxDurability(130, damageChanceMin: 80, damageChanceMax: 100)
	->digger(new DiggerComponent(
		destroySpeeds: [
			DiggerDestroySpeed::forBlock("minecraft:stone", 12),
			DiggerDestroySpeed::matchingTags(["stone", "metal"], 8)
		]
	));
```

`matchingTags()` builds the Bedrock Molang tag query from the tag list. Use `matchingQuery()` only when a custom query needs logic beyond `query.any_tag()`.
`forBlock()` accepts a namespaced block identifier, including vanilla identifiers such as `minecraft:stone`.

For placeable items, pass block identifiers directly for the common name-only form. Use `BlockPlacerTarget` when a descriptor needs state or tag filters:

```php
use AxolotlBucketLabs\Customies\BlockPlacerTarget;
use AxolotlBucketLabs\Customies\ItemComponents;

enum GraniteType: int
{
	case GRANITE = 0;
}

$components = ItemComponents::create()->blockPlacer(
	"example:granite_placer",
	useOn: [
		"minecraft:iron_block",
		BlockPlacerTarget::withStates("minecraft:granite", ["stone_type" => GraniteType::GRANITE]),
		BlockPlacerTarget::matchingTags("q.any_tag('stone')"),
	],
);
```

`BlockPlacerTarget::block()` is the explicit factory equivalent of a string identifier. `withStates()` maps booleans, integers, strings, and backed enums to `ByteTag`, `IntTag`, or `StringTag` state values. The exact-target BDS capture normalized granite's `stone_type` to integer `0`; using a backed enum gives that value a project-owned name. `matchingTags()` accepts a caller-authored Molang expression. BDS requires tag filters to stand alone, so Customies serializes them with an empty name and state compound.

The probe and protocol tests verify descriptor encoding, not whether a particular query matches blocks or changes item placement. BDS rejected tag expressions combined with a block name or state filter. Block identifiers, state property names, state values, and Molang expressions are caller data; define project-owned constants or enums for repeated values instead of scattering literals.

`throwable()` exposes the client component's swing, launch power, and draw duration fields:

```php
$components = ItemComponents::create()->throwable(
	doSwingAnimation: true,
	launchPowerScale: 1.5,
	maxLaunchPower: 1.5
);
```

The component does not create a projectile on the server. Bedrock's Add-On schema also needs `minecraft:projectile` and a client entity definition for a thrown entity. See the [Bedrock throwable component reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_throwable?view=minecraft-bedrock-stable) and [digger component reference](https://learn.microsoft.com/en-us/minecraft/creator/reference/content/itemreference/examples/itemcomponents/minecraft_digger?view=minecraft-bedrock-stable).

Use `cooldown()` to build the captured category, duration, and type fields without hand-writing NBT. The component is registry data and does not change Axolotl-MP's server-side cooldown logic. The category is caller-defined. `ItemCooldownType::ATTACK` and `ItemCooldownType::USE` are observed protocol 2225 values, not a complete allowlist:

```php
$components = ItemComponents::create()->cooldown(
	category: "spear",
	duration: 0.85,
	type: ItemCooldownType::ATTACK
);
```

Use `component($identifier, $tag)` for schemas without a typed helper and `itemProperty($name, $tag)` for `item_properties` entries. Component names are namespaced identifiers. Network property names such as `max_stack_size` and `hand_equipped` are unnamespaced. Both methods preserve the NBT tag type and reject duplicate keys, but they do not validate every Bedrock schema. Add-On JSON is not a substitute for the packet NBT schema.

`maxStackSize()` accepts a value from 1 through 99. When omitted, Customies derives it from the native item. A declared value can lower the native maximum but cannot exceed it.

Use `maxStackSize()` instead of adding `minecraft:max_stack_size` manually. If you provide that low-level component, Customies validates its compound-byte value and requires it to match the `max_stack_size` item property.

Omit `components` to register an item without data-driven component data. When components are present, Customies builds the required `name`, `id`, and `components` envelope and enables the data-driven item experiment.

The component callback runs synchronously during startup, after the item factory. Customies closes registration when Axolotl-MP first sends a content initialization packet.

## Legacy items

Use `ItemDefinition::legacy()` when a workflow specifically needs the protocol's legacy item version. `LegacyItemComponents` builds its separate root payload with typed helpers. For a complete registration example, see [LegacyItem](../../examples/plugins/LegacyItem/README.md). This path sends legacy registry data only. It does not establish whether a retail client displays or renders the custom item.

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

Use native Axolotl-MP item types such as `Food`, `Pickaxe`, or `Durable` for server behavior. A client component does not implement a server effect. `throwable()` describes client launch behavior, but does not register a projectile entity or implement server-side projectile behavior. The consumer must provide those separately.

## Lookup and creative inventory

`get($identifier, $amount)` throws for an unknown item. `tryGet()` returns `null`. Both methods return a clone, and the amount must be positive. Keep identifiers stable because saved items use them.

Pass `CreativeInventoryInfo` to add the item to creative inventory. Reuse a category and group identity to combine related items from independent plugins. Client localization or resource pack data may also be needed. See [creative groups and recipes](creative-and-crafting.md).

Start with the [CustomItems example](../../examples/plugins/CustomItems/README.md). Separate examples cover [components](../../examples/plugins/CustomComponents/README.md), [tools](../../examples/plugins/CustomTools/README.md), [weapons](../../examples/plugins/CustomWeapons/README.md), [armor](../../examples/plugins/CustomArmor/README.md), and [food](../../examples/plugins/CustomFood/README.md).
