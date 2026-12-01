<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomItems;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class ExampleContent{
	public const ITEM_ID = "customitems:iron_key";

	public static function register(ItemRegistry $items) : void{
		$items->register(new ItemDefinition(
			identifier: self::ITEM_ID,
			factory: static fn(int $typeId) : Item => new Item(new ItemIdentifier($typeId), "Iron Key"),
			components: ItemComponents::create()->icon(self::ITEM_ID),
			creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS)
		));
	}
}
