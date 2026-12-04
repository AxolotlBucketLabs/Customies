<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CreativeInventory;

use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaItems;

final class ExampleContent
{
    public const ITEM_ID = "creativeinventory:elixir";
    public const BLOCK_ID = "creativeinventory:herb_planter";
    private const GROUP_NAME = "itemGroup.name.customies_creativeinventory_herbalism";

    public static function register(ItemRegistry $items, BlockRegistry $blocks): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): Item => new Item(new ItemIdentifier($typeId), "Elixir"),
            components: ItemComponents::create()->icon(self::ITEM_ID),
            creativeInfo: new CreativeInventoryInfo(
                category: CreativeCategory::NATURE,
                groupName: self::GROUP_NAME,
                groupIcon: VanillaItems::HONEY_BOTTLE(),
            ),
        ));
        $blocks->register(BlockDefinition::fullCube(
            identifier: self::BLOCK_ID,
            factory: static fn(int $typeId): HerbPlanterBlock => new HerbPlanterBlock(new BlockIdentifier($typeId)),
            creativeInfo: new CreativeInventoryInfo(
                category: CreativeCategory::NATURE,
                groupName: self::GROUP_NAME,
                groupIcon: VanillaItems::HONEY_BOTTLE(),
            ),
            textureKey: "moss_block",
        ));
    }
}
