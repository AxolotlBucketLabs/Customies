<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomFood;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\ItemUseAnimation;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

final class ExampleContent
{
    public const ITEM_ID = "customfood:hard_biscuit";

    public static function register(ItemRegistry $items): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): Item => new HardBiscuit(new ItemIdentifier($typeId)),
            components: ItemComponents::create()
                ->icon(self::ITEM_ID)
                ->food(nutrition: 5, saturationModifier: 0.6)
                ->useModifiers(duration: 1.6)
                ->useAnimation(ItemUseAnimation::EAT),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS, groupName: "itemGroup.name.miscFood"),
        ));
    }
}
