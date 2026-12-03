<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomWeapons;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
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
            components: static fn(AmethystSword $item): ItemComponents => ItemComponents::create()
                ->icon(self::ITEM_ID)
                ->handEquipped()
                ->attackDamage(damage: $item->getAttackPoints())
                ->maxDurability(durability: $item->getMaxDurability()),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::EQUIPMENT),
        ));
    }
}
