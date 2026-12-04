<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomFood;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Item\ItemUseAnimation;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\ItemIdentifier;

final class ExampleContent
{
    public const ITEM_ID = "customfood:hard_biscuit";

    public static function register(ItemRegistry $items): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): HardBiscuit => new HardBiscuit(new ItemIdentifier($typeId)),
            components: static fn(HardBiscuit $item): ItemComponents => ItemComponents::forFood($item)
                ->icon(self::ITEM_ID)
                ->useModifiers(duration: 1.6)
                ->useAnimation(ItemUseAnimation::EAT),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS, groupName: "itemGroup.name.miscFood"),
        ));
    }
}
