<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomTools;

use AxolotlBucketLabs\Customies\Item\DiggerComponent;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\DiggerDestroySpeed;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\ItemIdentifier;

final class ExampleContent
{
    public const ITEM_ID = "customtools:iron_wrench";

    public static function register(ItemRegistry $items): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): IronWrench => new IronWrench(new ItemIdentifier($typeId)),
            components: static fn(IronWrench $item): ItemComponents => ItemComponents::forTool($item)
                ->icon(self::ITEM_ID)
                ->handEquipped()
                ->digger(new DiggerComponent(
                    destroySpeeds: [
                        DiggerDestroySpeed::matchingTags(
                            tags: ["stone", "metal", "cobblestone", "bricks", "iron_pick_diggable"],
                            speed: (int) $item->getMiningEfficiency(true),
                        ),
                    ],
                )),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::EQUIPMENT),
        ));
    }
}
