<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\ButtonBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Block\ButtonBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\ButtonBlockState;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\utils\WoodType;
use pocketmine\inventory\CreativeCategory;
use pocketmine\math\Facing;

final class ExampleContent
{
    public const BLOCK_ID = "buttonblock:oak_button";
    public const FACING_PROPERTY = "buttonblock:facing";
    public const PRESSED_PROPERTY = "buttonblock:pressed";
    public const TEXTURE = "buttonblock:oak_button_side";
    public const GEOMETRY_PREFIX = "geometry.buttonblock.oak_button";

    private const GEOMETRY_FACING_DOWN = "down";
    private const GEOMETRY_FACING_UP = "up";
    private const GEOMETRY_FACING_NORTH = "north";
    private const GEOMETRY_FACING_SOUTH = "south";
    private const GEOMETRY_FACING_WEST = "west";
    private const GEOMETRY_FACING_EAST = "east";
    private const PRESSED = "pressed";
    private const UNPRESSED = "unpressed";

    public static function register(BlockRegistry $blocks): void
    {
        $states = ButtonBlockState::all();
        $permutations = [];
        foreach ($states as $state) {
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::FACING_PROPERTY, self::facingValue($state->facing)),
                BlockStateCondition::equals(self::PRESSED_PROPERTY, $state->pressed),
            ))->withCustomGeometry(self::geometryIdentifier($state));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::geometryIdentifier($states[0]))
            ->withPermutations(...$permutations);

        $blocks->register(ButtonBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            facingPropertyName: self::FACING_PROPERTY,
            pressedPropertyName: self::PRESSED_PROPERTY,
            className: OakButton::class,
            factory: static fn(int $typeId): OakButton => new OakButton(
                new BlockIdentifier($typeId),
                "Oak Button",
                new BlockTypeInfo(BlockBreakInfo::axe(0.4)),
                WoodType::OAK,
            ),
            palette: $palette,
            clientStateOrder: $states,
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(ButtonBlockState $state): string
    {
        $facing = self::geometryFacingName($state->facing);
        $pressed = $state->pressed ? self::PRESSED : self::UNPRESSED;

        return self::GEOMETRY_PREFIX . "." . $facing . "." . $pressed;
    }

    private static function geometryFacingName(int $facing): string
    {
        return match ($facing) {
            Facing::DOWN => self::GEOMETRY_FACING_DOWN,
            Facing::UP => self::GEOMETRY_FACING_UP,
            Facing::NORTH => self::GEOMETRY_FACING_NORTH,
            Facing::SOUTH => self::GEOMETRY_FACING_SOUTH,
            Facing::WEST => self::GEOMETRY_FACING_WEST,
            Facing::EAST => self::GEOMETRY_FACING_EAST,
            default => throw new \InvalidArgumentException("Button facing must be a supported native direction"),
        };
    }

    private static function facingValue(int $facing): int
    {
        return match ($facing) {
            Facing::DOWN => ButtonBlockDefinitionFactory::FACING_DOWN,
            Facing::UP => ButtonBlockDefinitionFactory::FACING_UP,
            Facing::NORTH => ButtonBlockDefinitionFactory::FACING_NORTH,
            Facing::SOUTH => ButtonBlockDefinitionFactory::FACING_SOUTH,
            Facing::WEST => ButtonBlockDefinitionFactory::FACING_WEST,
            Facing::EAST => ButtonBlockDefinitionFactory::FACING_EAST,
            default => throw new \InvalidArgumentException("Button facing must be a supported native direction"),
        };
    }
}
