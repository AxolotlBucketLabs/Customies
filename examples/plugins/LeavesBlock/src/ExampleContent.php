<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LeavesBlock;

use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\LeavesBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\LeavesBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "leavesblock:oak_leaves";
    public const PERSISTENT_PROPERTY = "leavesblock:persistent";
    public const UPDATE_PROPERTY = "leavesblock:update";
    public const TEXTURE = "leavesblock:oak_leaves";

    public static function register(BlockRegistry $blocks): void
    {
        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withMaterialInstances([
                BlockPaletteKey::WILDCARD_FACE => BlockMaterialInstance::alphaTestSingleSided(self::TEXTURE),
            ]);

        $blocks->register(LeavesBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            persistentPropertyName: self::PERSISTENT_PROPERTY,
            updatePropertyName: self::UPDATE_PROPERTY,
            className: OakLeaves::class,
            factory: static fn(int $typeId): OakLeaves => new OakLeaves(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: LeavesBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }
}
