<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomFood;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;

final class ExampleContent{
	public const ITEM_ID = "customfood:hard_biscuit";

	public static function register(ItemRegistry $items) : void{
		$items->register(
			self::ITEM_ID,
			static fn(int $typeId) : Item => new HardBiscuit(new ItemIdentifier($typeId)),
			static fn(int $typeId, Item $item) : CompoundTag => CompoundTag::create()
				->setTag("components", CompoundTag::create()
					->setTag("item_properties", CompoundTag::create()
						->setTag("minecraft:icon", CompoundTag::create()->setTag("textures", CompoundTag::create()->setString("default", self::ITEM_ID))))
					->setTag("minecraft:food", CompoundTag::create()
						->setInt("nutrition", 5)
						->setFloat("saturation_modifier", 0.6)
						->setTag("can_always_eat", new ByteTag(0)))
					->setTag("minecraft:use_modifiers", CompoundTag::create()
						->setFloat("use_duration", 1.6)
						->setFloat("movement_modifier", 0.35))
					->setString("minecraft:use_animation", "eat"))
				->setInt("id", $typeId)
				->setString("name", self::ITEM_ID),
			new CreativeInventoryInfo(CreativeCategory::NATURE)
		);
	}
}
