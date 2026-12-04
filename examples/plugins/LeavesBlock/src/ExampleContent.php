<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LeavesBlock;

use AxolotlBucketLabs\Customies\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\BlockPaletteKey;
use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\LeavesBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\LeavesBlockState;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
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
