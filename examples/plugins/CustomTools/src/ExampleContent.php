<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomTools;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Durable;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class ExampleContent{
	public const ITEM_ID = "customtools:iron_wrench";

	public static function register(ItemRegistry $items) : void{
		$items->register(new ItemDefinition(
			identifier: self::ITEM_ID,
			factory: static fn(int $typeId) : IronWrench => new IronWrench(new ItemIdentifier($typeId)),
			components: static fn(IronWrench $item) : ItemComponents => ItemComponents::create()
				->icon(self::ITEM_ID)
				->handEquipped()
				->maxDurability($item->getMaxDurability()),
			creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::EQUIPMENT)
		));
	}
}
