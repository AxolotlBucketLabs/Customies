<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomArmor;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Armor;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\nbt\tag\CompoundTag;

final class ExampleContent{
	public const ITEM_ID = "customarmor:amethyst_chestplate";

	public static function register(ItemRegistry $items) : void{
		$items->register(
			self::ITEM_ID,
			static fn(int $typeId) : Item => new AmethystChestplate(new ItemIdentifier($typeId)),
			static function(int $typeId, Item $item) : CompoundTag{
				if(!$item instanceof Armor){
					throw new \LogicException("The registered chestplate must implement armor behavior");
				}
				return CompoundTag::create()
					->setTag("components", CompoundTag::create()
						->setTag("item_properties", CompoundTag::create()
							->setTag("minecraft:icon", CompoundTag::create()->setTag("textures", CompoundTag::create()->setString("default", self::ITEM_ID))))
						->setTag("minecraft:max_stack_size", new \pocketmine\nbt\tag\IntTag(1))
						->setTag("minecraft:durability", CompoundTag::create()->setInt("max_durability", $item->getMaxDurability()))
						->setTag("minecraft:wearable", CompoundTag::create()
							->setInt("protection", $item->getDefensePoints())
							->setString("slot", "slot.armor.chest")))
					->setInt("id", $typeId)
					->setString("name", self::ITEM_ID);
			},
			new CreativeInventoryInfo(CreativeCategory::EQUIPMENT)
		);
	}
}
