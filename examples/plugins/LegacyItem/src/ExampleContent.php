<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LegacyItem;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\LegacyItemComponents;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class ExampleContent
{
    public const ITEM_ID = "legacyitem:river_token";

    public static function register(ItemRegistry $items): void
    {
        $items->register(ItemDefinition::legacy(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): Item => new Item(new ItemIdentifier($typeId), "River Token"),
            components: LegacyItemComponents::create()
                ->maxStackSize(16)
                ->stackedByData(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS),
        ));
    }
}
