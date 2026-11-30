<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomTools;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Durable;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;

final class ExampleContent{
	public const ITEM_ID = "customtools:iron_wrench";

	public static function register(ItemRegistry $items) : void{
		$items->register(
			self::ITEM_ID,
			static fn(int $typeId) : Item => new IronWrench(new ItemIdentifier($typeId)),
			static function(int $typeId, Item $item) : CompoundTag{
				if(!$item instanceof Durable){
					throw new \LogicException("The registered wrench must be durable");
				}
				return CompoundTag::create()
					->setTag("components", CompoundTag::create()
						->setTag("item_properties", CompoundTag::create()
							->setTag("minecraft:icon", CompoundTag::create()->setTag("textures", CompoundTag::create()->setString("default", self::ITEM_ID))))
						->setTag("minecraft:hand_equipped", new ByteTag(1))
						->setTag("minecraft:durability", CompoundTag::create()->setInt("max_durability", $item->getMaxDurability())))
					->setInt("id", $typeId)
					->setString("name", self::ITEM_ID);
			},
			new CreativeInventoryInfo(CreativeCategory::EQUIPMENT)
		);
	}
}
