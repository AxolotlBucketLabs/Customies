<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomWeapons;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\ItemIdentifier;

final class ExampleContent
{
    public const ITEM_ID = "customweapons:amethyst_sword";

    public static function register(ItemRegistry $items): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): AmethystSword => new AmethystSword(new ItemIdentifier($typeId)),
            components: static fn(AmethystSword $item): ItemComponents => ItemComponents::forTool($item)
                ->icon(self::ITEM_ID)
                ->handEquipped(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::EQUIPMENT),
        ));
    }
}
