<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LadderBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\HorizontalFacingBlockState;
use AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "ladderblock:oak_ladder";
    public const FACING_PROPERTY = "ladderblock:facing";
    public const TEXTURE = "ladderblock:oak_ladder_side";
    public const GEOMETRY_PREFIX = "geometry.ladderblock.oak_ladder";

    public static function register(BlockRegistry $blocks): void
    {
        $states = HorizontalFacingBlockState::all();
        $permutations = [];
        foreach ($states as $state) {
            $facing = HorizontalFacingStateValue::fromNativeFacing($state->facing);
            $permutations[] = BlockPermutation::when(BlockStateCondition::equals(self::FACING_PROPERTY, $facing))
                ->withCustomGeometry(self::GEOMETRY_PREFIX . "." . $facing);
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::GEOMETRY_PREFIX . ".north")
            ->withPermutations(...$permutations);

        $blocks->register(HorizontalFacingBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            propertyName: self::FACING_PROPERTY,
            className: OakLadder::class,
            factory: static fn(int $typeId): OakLadder => new OakLadder(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: $states,
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }
}
