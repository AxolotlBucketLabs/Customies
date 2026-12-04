<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomArmor;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class ExampleContent
{
    public const ITEM_ID = "customarmor:amethyst_chestplate";

    public static function register(ItemRegistry $items): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): AmethystChestplate => new AmethystChestplate(new ItemIdentifier($typeId)),
            components: static fn(AmethystChestplate $item): ItemComponents => ItemComponents::forArmor($item)
                ->icon(self::ITEM_ID),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::EQUIPMENT),
        ));
    }
}
