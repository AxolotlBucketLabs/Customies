<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\DoorBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\DoorBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\DoorBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;
use pocketmine\math\Facing;

final class ExampleContent
{
    public const BLOCK_ID = "doorblock:oak_door";
    public const FACING_PROPERTY = "doorblock:facing";
    public const TOP_PROPERTY = "doorblock:top";
    public const HINGE_RIGHT_PROPERTY = "doorblock:hinge_right";
    public const OPEN_PROPERTY = "doorblock:open";
    public const TEXTURE = "doorblock:oak_door_side";
    public const GEOMETRY_PREFIX = "geometry.doorblock.oak_door";

    private const HINGE_LEFT = "left";
    private const HINGE_RIGHT = "right";
    private const CLOSED = "closed";
    private const OPEN = "open";

    public static function register(BlockRegistry $blocks): void
    {
        $states = DoorBlockState::all();
        $permutations = [];
        foreach ($states as $state) {
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::FACING_PROPERTY, self::facingValue($state->facing)),
                BlockStateCondition::equals(self::TOP_PROPERTY, $state->top),
                BlockStateCondition::equals(self::HINGE_RIGHT_PROPERTY, $state->hingeRight),
                BlockStateCondition::equals(self::OPEN_PROPERTY, $state->open),
            ))->withCustomGeometry(self::geometryIdentifier($state));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::geometryIdentifier($states[0]))
            ->withPermutations(...$permutations);

        $blocks->register(DoorBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            facingPropertyName: self::FACING_PROPERTY,
            topPropertyName: self::TOP_PROPERTY,
            hingeRightPropertyName: self::HINGE_RIGHT_PROPERTY,
            openPropertyName: self::OPEN_PROPERTY,
            className: OakDoor::class,
            factory: static fn(int $typeId): OakDoor => new OakDoor(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: $states,
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(DoorBlockState $state): string
    {
        $facing = self::facingValue($state->facing);
        $hinge = $state->hingeRight ? self::HINGE_RIGHT : self::HINGE_LEFT;
        $open = $state->open ? self::OPEN : self::CLOSED;

        return self::GEOMETRY_PREFIX . "." . $facing . "." . $hinge . "." . $open;
    }

    private static function facingValue(int $facing): string
    {
        return match ($facing) {
            Facing::NORTH => DoorBlockDefinitionFactory::FACING_NORTH,
            Facing::EAST => DoorBlockDefinitionFactory::FACING_EAST,
            Facing::SOUTH => DoorBlockDefinitionFactory::FACING_SOUTH,
            Facing::WEST => DoorBlockDefinitionFactory::FACING_WEST,
            default => throw new \InvalidArgumentException("Door facing must be horizontal"),
        };
    }
}
