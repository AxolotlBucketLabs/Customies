<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LegacyItem;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Item\LegacyItemComponents;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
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
