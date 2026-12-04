<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\StairBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\StairBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\StairBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\utils\StairShape;
use pocketmine\inventory\CreativeCategory;
use pocketmine\math\Facing;

final class ExampleContent
{
    public const BLOCK_ID = "stairblock:oak_stairs";
    public const FACING_PROPERTY = "stairblock:facing";
    public const UPSIDE_DOWN_PROPERTY = "stairblock:upside_down";
    public const CORNER_PROPERTY = "stairblock:corner";
    public const TEXTURE = "stairblock:oak_stairs_side";
    public const GEOMETRY_PREFIX = "geometry.stairblock.oak_stairs";

    private const HALF_BOTTOM = "bottom";
    private const HALF_TOP = "top";
    private const SHAPE_STRAIGHT = "straight";
    private const SHAPE_INNER_LEFT = "inner_left";
    private const SHAPE_INNER_RIGHT = "inner_right";
    private const SHAPE_OUTER_LEFT = "outer_left";
    private const SHAPE_OUTER_RIGHT = "outer_right";

    public static function register(BlockRegistry $blocks): void
    {
        $states = StairBlockState::all();
        $permutations = [];
        foreach ($states as $state) {
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::FACING_PROPERTY, self::facingValue($state->facing)),
                BlockStateCondition::equals(self::UPSIDE_DOWN_PROPERTY, $state->upsideDown),
                BlockStateCondition::equals(self::CORNER_PROPERTY, self::cornerValue($state->shape)),
            ))->withCustomGeometry(self::geometryIdentifier($state));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::geometryIdentifier($states[0]))
            ->withPermutations(...$permutations);

        $blocks->register(StairBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            facingPropertyName: self::FACING_PROPERTY,
            upsideDownPropertyName: self::UPSIDE_DOWN_PROPERTY,
            cornerPropertyName: self::CORNER_PROPERTY,
            className: OakStair::class,
            factory: static fn(int $typeId): OakStair => new OakStair(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: $states,
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(StairBlockState $state): string
    {
        $facing = match ($state->facing) {
            Facing::NORTH => StairBlockDefinitionFactory::FACING_NORTH,
            Facing::EAST => StairBlockDefinitionFactory::FACING_EAST,
            Facing::SOUTH => StairBlockDefinitionFactory::FACING_SOUTH,
            Facing::WEST => StairBlockDefinitionFactory::FACING_WEST,
            default => throw new \InvalidArgumentException("Stair facing must be horizontal"),
        };
        $half = $state->upsideDown ? self::HALF_TOP : self::HALF_BOTTOM;
        $shape = match ($state->shape) {
            StairShape::STRAIGHT => self::SHAPE_STRAIGHT,
            StairShape::INNER_LEFT => self::SHAPE_INNER_LEFT,
            StairShape::INNER_RIGHT => self::SHAPE_INNER_RIGHT,
            StairShape::OUTER_LEFT => self::SHAPE_OUTER_LEFT,
            StairShape::OUTER_RIGHT => self::SHAPE_OUTER_RIGHT,
        };

        return self::GEOMETRY_PREFIX . "." . $facing . "." . $half . "." . $shape;
    }

    private static function facingValue(int $facing): string
    {
        return match ($facing) {
            Facing::NORTH => StairBlockDefinitionFactory::FACING_NORTH,
            Facing::EAST => StairBlockDefinitionFactory::FACING_EAST,
            Facing::SOUTH => StairBlockDefinitionFactory::FACING_SOUTH,
            Facing::WEST => StairBlockDefinitionFactory::FACING_WEST,
            default => throw new \InvalidArgumentException("Stair facing must be horizontal"),
        };
    }

    private static function cornerValue(StairShape $shape): string
    {
        return match ($shape) {
            StairShape::STRAIGHT => StairBlockDefinitionFactory::CORNER_NONE,
            StairShape::INNER_LEFT => StairBlockDefinitionFactory::CORNER_INNER_LEFT,
            StairShape::INNER_RIGHT => StairBlockDefinitionFactory::CORNER_INNER_RIGHT,
            StairShape::OUTER_LEFT => StairBlockDefinitionFactory::CORNER_OUTER_LEFT,
            StairShape::OUTER_RIGHT => StairBlockDefinitionFactory::CORNER_OUTER_RIGHT,
        };
    }
}
