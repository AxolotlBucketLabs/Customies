<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomArmor;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\WearableSlot;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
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
            components: static fn(AmethystChestplate $item): ItemComponents => ItemComponents::create()
                ->icon(self::ITEM_ID)
                ->maxStackSize(1)
                ->maxDurability(durability: $item->getMaxDurability())
                ->wearable(WearableSlot::ARMOR_CHEST, $item->getDefensePoints()),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::EQUIPMENT),
        ));
    }
}
