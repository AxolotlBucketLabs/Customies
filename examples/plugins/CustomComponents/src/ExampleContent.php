<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomComponents;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\EnchantableSlot;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class ExampleContent
{
    public const ITEM_ID = "customcomponents:glinting_goo";

    public static function register(ItemRegistry $items): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): Item => new Item(new ItemIdentifier($typeId), "Glinting Goo"),
            components: ItemComponents::create()
                ->icon(self::ITEM_ID)
                ->glint()
                ->handEquipped(false)
                ->enchantable(EnchantableSlot::SWORD, 12),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS),
        ));
    }
}
