<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\FenceBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\FenceBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\FenceBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "fenceblock:oak_fence";
    public const NORTH_PROPERTY = "fenceblock:north";
    public const EAST_PROPERTY = "fenceblock:east";
    public const SOUTH_PROPERTY = "fenceblock:south";
    public const WEST_PROPERTY = "fenceblock:west";
    public const TEXTURE = "fenceblock:oak_fence_side";
    public const GEOMETRY_ISOLATED = "geometry.fenceblock.oak_fence.isolated";

    private const GEOMETRY_PREFIX = "geometry.fenceblock.oak_fence";
    private const CONNECTION_NORTH = "north";
    private const CONNECTION_EAST = "east";
    private const CONNECTION_SOUTH = "south";
    private const CONNECTION_WEST = "west";

    public static function register(BlockRegistry $blocks): void
    {
        $permutations = [];
        foreach (FenceBlockState::all() as $state) {
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::NORTH_PROPERTY, $state->north),
                BlockStateCondition::equals(self::EAST_PROPERTY, $state->east),
                BlockStateCondition::equals(self::SOUTH_PROPERTY, $state->south),
                BlockStateCondition::equals(self::WEST_PROPERTY, $state->west),
            ))->withCustomGeometry(self::geometryIdentifier($state));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::GEOMETRY_ISOLATED)
            ->withPermutations(...$permutations);

        $blocks->register(FenceBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            northPropertyName: self::NORTH_PROPERTY,
            eastPropertyName: self::EAST_PROPERTY,
            southPropertyName: self::SOUTH_PROPERTY,
            westPropertyName: self::WEST_PROPERTY,
            className: OakFence::class,
            factory: static fn(int $typeId): OakFence => new OakFence(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: FenceBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(FenceBlockState $state): string
    {
        $connections = [];
        if ($state->north) {
            $connections[] = self::CONNECTION_NORTH;
        }
        if ($state->east) {
            $connections[] = self::CONNECTION_EAST;
        }
        if ($state->south) {
            $connections[] = self::CONNECTION_SOUTH;
        }
        if ($state->west) {
            $connections[] = self::CONNECTION_WEST;
        }

        return $connections === []
            ? self::GEOMETRY_ISOLATED
            : self::GEOMETRY_PREFIX . "." . implode("_", $connections);
    }
}
