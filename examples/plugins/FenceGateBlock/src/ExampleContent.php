<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\FenceGateBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\FenceGateBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\FenceGateBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\utils\WoodType;
use pocketmine\inventory\CreativeCategory;
use pocketmine\math\Facing;

final class ExampleContent
{
    public const BLOCK_ID = "fencegateblock:oak_fence_gate";
    public const FACING_PROPERTY = "fencegateblock:facing";
    public const OPEN_PROPERTY = "fencegateblock:open";
    public const IN_WALL_PROPERTY = "fencegateblock:in_wall";
    public const TEXTURE = "fencegateblock:oak_fence_gate_side";
    public const GEOMETRY_PREFIX = "geometry.fencegateblock.oak_fence_gate";

    private const CLOSED = "closed";
    private const OPEN = "open";
    private const CLEAR = "clear";
    private const IN_WALL = "in_wall";

    public static function register(BlockRegistry $blocks): void
    {
        $states = FenceGateBlockState::all();
        $permutations = [];
        foreach ($states as $state) {
            $facing = self::facingValue($state->facing);
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::FACING_PROPERTY, $facing),
                BlockStateCondition::equals(self::OPEN_PROPERTY, $state->open),
                BlockStateCondition::equals(self::IN_WALL_PROPERTY, $state->inWall),
            ))->withCustomGeometry(self::geometryIdentifier($state, $facing));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::geometryIdentifier($states[0], self::facingValue($states[0]->facing)))
            ->withPermutations(...$permutations);

        $blocks->register(FenceGateBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            facingPropertyName: self::FACING_PROPERTY,
            openPropertyName: self::OPEN_PROPERTY,
            inWallPropertyName: self::IN_WALL_PROPERTY,
            className: OakFenceGate::class,
            factory: static fn(int $typeId): OakFenceGate => new OakFenceGate(
                new BlockIdentifier($typeId),
                "Oak Fence Gate",
                new BlockTypeInfo(BlockBreakInfo::axe(2.0)),
                WoodType::OAK,
            ),
            palette: $palette,
            clientStateOrder: $states,
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(FenceGateBlockState $state, string $facing): string
    {
        $open = $state->open ? self::OPEN : self::CLOSED;
        $wall = $state->inWall ? self::IN_WALL : self::CLEAR;

        return self::GEOMETRY_PREFIX . "." . $facing . "." . $open . "." . $wall;
    }

    private static function facingValue(int $facing): string
    {
        return match ($facing) {
            Facing::NORTH => FenceGateBlockDefinitionFactory::FACING_NORTH,
            Facing::EAST => FenceGateBlockDefinitionFactory::FACING_EAST,
            Facing::SOUTH => FenceGateBlockDefinitionFactory::FACING_SOUTH,
            Facing::WEST => FenceGateBlockDefinitionFactory::FACING_WEST,
            default => throw new \InvalidArgumentException("Fence gate facing must be horizontal"),
        };
    }
}
