<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\QuickStart;

use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\nbt\tag\CompoundTag;

final class QuickStartContent{
	public const STAR_SHARD = "quickstart:star_shard";

	public static function register(ItemRegistry $items) : void{
		$items->register(
			self::STAR_SHARD,
			static fn(int $typeId) : Item => new Item(new ItemIdentifier($typeId), "Star Shard"),
			static fn(int $typeId, Item $item) : CompoundTag => CompoundTag::create()
				->setTag("components", CompoundTag::create()
					->setTag("minecraft:icon", CompoundTag::create()->setString("texture", "quickstart:star_shard")))
				->setInt("id", $typeId)
				->setString("name", self::STAR_SHARD)
		);
	}
}
