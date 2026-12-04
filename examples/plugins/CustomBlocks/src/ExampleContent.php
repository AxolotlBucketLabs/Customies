<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomBlocks;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\BlockDefinition;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "customblocks:red_die";

    public static function register(BlockRegistry $blocks): void
    {
        $blocks->register(BlockDefinition::fullCube(
            identifier: self::BLOCK_ID,
            factory: static fn(int $typeId): RedDieBlock => new RedDieBlock(new BlockIdentifier($typeId)),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }
}
