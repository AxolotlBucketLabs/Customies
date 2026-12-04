<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LeverBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\LeverBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\LeverBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\utils\LeverFacing;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "leverblock:oak_lever";
    public const DIRECTION_PROPERTY = "leverblock:direction";
    public const ACTIVATED_PROPERTY = "leverblock:activated";
    public const TEXTURE = "leverblock:oak_lever_side";
    public const GEOMETRY_PREFIX = "geometry.leverblock.oak_lever";

    private const INACTIVE = "inactive";
    private const ACTIVATED = "activated";

    public static function register(BlockRegistry $blocks): void
    {
        $states = LeverBlockState::all();
        $permutations = [];
        foreach ($states as $state) {
            $direction = self::directionValue($state);
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::DIRECTION_PROPERTY, $direction),
                BlockStateCondition::equals(self::ACTIVATED_PROPERTY, $state->activated),
            ))->withCustomGeometry(self::geometryIdentifier($state, $direction));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::geometryIdentifier($states[0], self::directionValue($states[0])))
            ->withPermutations(...$permutations);

        $blocks->register(LeverBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            directionPropertyName: self::DIRECTION_PROPERTY,
            activatedPropertyName: self::ACTIVATED_PROPERTY,
            className: OakLever::class,
            factory: static fn(int $typeId): OakLever => new OakLever(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: $states,
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(LeverBlockState $state, string $direction): string
    {
        $activation = $state->activated ? self::ACTIVATED : self::INACTIVE;

        return self::GEOMETRY_PREFIX . "." . $direction . "." . $activation;
    }

    private static function directionValue(LeverBlockState $state): string
    {
        return match ($state->facing) {
            LeverFacing::UP_AXIS_X => LeverBlockDefinitionFactory::DIRECTION_UP_EAST_WEST,
            LeverFacing::UP_AXIS_Z => LeverBlockDefinitionFactory::DIRECTION_UP_NORTH_SOUTH,
            LeverFacing::DOWN_AXIS_X => LeverBlockDefinitionFactory::DIRECTION_DOWN_EAST_WEST,
            LeverFacing::DOWN_AXIS_Z => LeverBlockDefinitionFactory::DIRECTION_DOWN_NORTH_SOUTH,
            LeverFacing::NORTH => LeverBlockDefinitionFactory::DIRECTION_NORTH,
            LeverFacing::EAST => LeverBlockDefinitionFactory::DIRECTION_EAST,
            LeverFacing::SOUTH => LeverBlockDefinitionFactory::DIRECTION_SOUTH,
            LeverFacing::WEST => LeverBlockDefinitionFactory::DIRECTION_WEST,
        };
    }
}
