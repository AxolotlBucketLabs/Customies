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

`ItemComponents` provides typed helpers for icons, stack size, mining speed, item tags, enchantability, cooldowns, display names, fuel, composting, dyeable items, projectiles, records, swing metadata, bundle interaction, storage rules and weights, repair rules, seed planting, fire resistance, durability, attack damage, creative destruction, digger behavior, throwable behavior, food, use timing, glint, hand rendering, and wearable slots. `attackDamage()` stores `minecraft:damage.value` as a network `ShortTag` from 0 through 32767 and keeps the parallel item property as an `IntTag`. `miningSpeed()` writes the captured `item_properties.mining_speed` field as a `FloatTag`. This registry value does not change Axolotl-MP's server-side tool behavior, and its client effect has not been verified. `itemTags()` writes both captured string-list locations. Tag identifiers are caller-defined, so use your plugin's namespace for custom tags. `enchantable()` writes `item_properties.enchantable_value` as an `IntTag` and the parallel `minecraft:enchantable.value` as a `ByteTag`, keeping `0` intact and accepting values from 0 through 127. `EnchantableSlot::NONE` and `EnchantableSlot::MELEE_SPEAR` are observed in the target capture but do not form an exhaustive list. Other syntactically valid slot names are caller-controlled and their client behavior remains unverified. `hammer` is not confirmed by the capture. The helper only writes registry data and does not implement server-side enchantment behavior. `cooldown()` writes string `category` and `type` fields and a float `duration`. Categories remain caller-defined and the observed type values are not an exhaustive list. `displayName()` writes `minecraft:display_name.value` as a `StringTag`. The captured vanilla `item.apple.name` value confirms its data shape but does not establish custom item rendering. `fuel()` writes `minecraft:fuel.duration` as a `FloatTag`. It does not change Axolotl-MP's server-side furnace behavior. Override `Item::getFuelTime()` to make a custom item burn as furnace fuel. `compostable()` accepts a whole percent from 1 to 100 and writes the captured `minecraft:compostable.composting_chance` field as a `ByteTag`. This registry component does not add composter behavior to Axolotl-MP. `dyeable(Color::fromRGB(...))` writes the captured `minecraft:dyeable.default_color` as three `IntTag` values in RGB order. This packet representation differs from the hex string in Add-On JSON. The registry field does not implement server-side dye handling or color persistence. `projectile()` writes the captured `projectile_entity` as a `StringTag` and `minimum_critical_power` as a `FloatTag`. It preserves finite negative values. `ProjectileEntityId` exposes observed vanilla values, including the unusual `<>` suffix. Custom values are accepted as strings because the server capture does not establish an exhaustive set or general identifier grammar. This registry component does not launch a projectile on the server. `record()` writes `comparator_signal` as an `IntTag`, `duration` as a `FloatTag`, and `sound_event` as a caller-defined `StringTag`. BDS records include comparator signal 15. This component does not make the built-in Jukebox play custom sounds because Axolotl-MP maps its closed `RecordType` enum to built-in sound events. `swingDuration()` writes the captured `minecraft:swing_duration.value` as a `FloatTag`. `swingSounds()` writes `attack_hit` and `attack_miss` as caller-defined `StringTag` values. These registry fields do not implement server-side attack behavior. `bundleInteraction()` writes `minecraft:bundle_interaction.num_viewable_slots` as an `IntTag`. This registry metadata does not add bundle storage behavior to Axolotl-MP. `storageWeightLimit()` writes `minecraft:storage_weight_limit.max_weight_limit` as an `IntTag`, and `storageWeightModifier()` writes `minecraft:storage_weight_modifier.weight_in_storage_item` as an `IntTag`. The BDS capture uses `64` and `4`. They remain registry metadata without server-side bundle behavior. `storageItem()` writes the captured allow-nested byte, max-slots integer, and allowed/banned item descriptor lists. Empty filters serialize as `TAG_End` lists. Non-empty filters contain compounds with `name` string identifiers. This registry component does not add bundle storage behavior to Axolotl-MP. `repairable()` builds the captured `minecraft:repairable.repair_items` list from `RepairItem` values. Each value accepts item identifiers and a caller-defined repair amount Molang query. `RepairAmountQuery` includes the two query strings observed on vanilla copper spears. This component does not implement server-side repair behavior. `seed()` writes `crop_result`, `plant_at`, `plant_at_any_solid_surface`, and `plant_at_face` using the captured string, string-list, byte, and string types. `SeedPlantingFace` exposes the observed `up` and `down` strings without rejecting future values. The registry data does not implement custom seed planting on the server. `handEquipped()` writes both the item property and the captured `minecraft:hand_equipped.value` byte component. `fireResistant()` writes the captured `minecraft:fire_resistant.value` as a `ByteTag`; this does not change Axolotl-MP's server-side fire behavior. `CreativeInventoryInfo` controls creative placement and group only. `WearableSlot` and `ItemUseAnimation` provide IDE-discoverable values for known Bedrock identifiers. Microsoft documents the animation field as a string, so use `component()` with a `StringTag` if a newer client value is missing from the enum. A component factory can derive values from the created item prototype, such as a tool's actual durability:

For custom armor, use an Axolotl-MP `Armor` subclass for server-side defense and durability, and `wearable()` for the client slot and protection value. A decoded ItemRegistry packet from Axolotl-PM 5.51.3 with Bedrock 1.26.60 (protocol 2225) contained `protection` and `slot` in the custom item's `minecraft:wearable` compound. That capture describes the encoded packet only. It does not establish whether a client accepts undocumented fields. Add-On component references describe pack JSON and are not proof of network NBT.

In Axolotl-PM 5.51.3, `ArmorTypeInfo` stores toughness, but `Living::applyDamageModifiers()` calculates armor reduction without reading it. `Living::knockBack()` reads the entity's knockback-resistance attribute rather than summing worn armor. Customies does not apply either gameplay stat. Consumers that need toughness or knockback resistance must implement that behavior server-side and verify the client-facing description separately.

Bedrock Wiki reports that `bow`, `block`, `camera`, `crossbow`, and `none` can show broken third-person animations. Prefer `eat`, `drink`, `brush`, `spear`, or `spyglass` when you need a visible animation.

```php
$items->register(new ItemDefinition(
	identifier: "example:wrench",
	factory: static fn(int $typeId) : IronWrench => new IronWrench(new ItemIdentifier($typeId)),
	components: static fn(IronWrench $item) : ItemComponents => ItemComponents::create()
		->icon("example:wrench")
		->handEquipped()
		->miningSpeed(1.0)
		->itemTags(["example:tools"])
		->maxDurability($item->getMaxDurability())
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
