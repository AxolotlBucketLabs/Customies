<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomItems;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class ExampleContent
{
    public const ITEM_ID = "customitems:iron_key";

    public static function register(ItemRegistry $items): void
    {
        $items->register(ItemDefinition::simple(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): Item => new Item(new ItemIdentifier($typeId), "Iron Key"),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS),
        ));
    }
}
