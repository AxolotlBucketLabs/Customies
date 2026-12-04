<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\PillarBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\PillarBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\PillarBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "pillarblock:oak_pillar";
    public const AXIS_PROPERTY = "pillarblock:axis";
    public const SIDE_TEXTURE = "pillarblock:oak_pillar_side";
    public const END_TEXTURE = "pillarblock:oak_pillar_end";

    public static function register(BlockRegistry $blocks): void
    {
        $blocks->register(PillarBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            axisPropertyName: self::AXIS_PROPERTY,
            className: OakPillarBlock::class,
            factory: static fn(int $typeId): OakPillarBlock => new OakPillarBlock(new BlockIdentifier($typeId)),
            palette: BlockPalette::fullCubeFaces(
                up: self::END_TEXTURE,
                down: self::END_TEXTURE,
                north: self::SIDE_TEXTURE,
                south: self::SIDE_TEXTURE,
                east: self::SIDE_TEXTURE,
                west: self::SIDE_TEXTURE,
            ),
            clientStateOrder: PillarBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }
}
