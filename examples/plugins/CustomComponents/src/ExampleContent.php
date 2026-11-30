<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomComponents;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;

final class ExampleContent{
	public const ITEM_ID = "customcomponents:glinting_goo";

	public static function register(ItemRegistry $items) : void{
		$items->register(
			self::ITEM_ID,
			static fn(int $typeId) : Item => new Item(new ItemIdentifier($typeId), "Glinting Goo"),
			static fn(int $typeId, Item $item) : CompoundTag => CompoundTag::create()
				->setTag("components", CompoundTag::create()
					->setTag("item_properties", CompoundTag::create()
						->setTag("minecraft:icon", CompoundTag::create()->setTag("textures", CompoundTag::create()->setString("default", self::ITEM_ID))))
					->setTag("minecraft:glint", new ByteTag(1))
					->setTag("minecraft:hand_equipped", new ByteTag(0)))
				->setInt("id", $typeId)
				->setString("name", self::ITEM_ID),
			new CreativeInventoryInfo(CreativeCategory::NATURE)
		);
	}
}
