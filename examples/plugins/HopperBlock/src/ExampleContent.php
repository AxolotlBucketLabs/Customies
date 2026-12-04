<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\HopperBlock;

use AxolotlBucketLabs\Customies\AnyFacingStateValue;
use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\BlockPermutation;
use AxolotlBucketLabs\Customies\BlockStateCondition;
use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\HopperBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\HopperBlockState;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\tile\Hopper as TileHopper;
use pocketmine\inventory\CreativeCategory;
use pocketmine\math\Facing;

final class ExampleContent
{
    public const BLOCK_ID = "hopperblock:stone_hopper";
    public const FACING_PROPERTY = "hopperblock:facing";
    public const POWERED_PROPERTY = "hopperblock:powered";
    public const TEXTURE = "hopperblock:stone_hopper";
    public const GEOMETRY_DOWN = "geometry.hopperblock.stone_hopper.down";

    private const GEOMETRY_PREFIX = "geometry.hopperblock.stone_hopper";

    public static function register(BlockRegistry $blocks): void
    {
        $permutations = [];
        $registeredFacings = [];
        foreach (HopperBlockState::all() as $state) {
            if (isset($registeredFacings[$state->facing])) {
                continue;
            }
            $registeredFacings[$state->facing] = true;
            $permutations[] = BlockPermutation::when(BlockStateCondition::equals(
                self::FACING_PROPERTY,
                AnyFacingStateValue::fromNativeFacing($state->facing),
            ))->withCustomGeometry(self::geometryIdentifier($state->facing));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::GEOMETRY_DOWN)
            ->withPermutations(...$permutations);

        $blocks->register(HopperBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            facingPropertyName: self::FACING_PROPERTY,
            poweredPropertyName: self::POWERED_PROPERTY,
            className: StoneHopper::class,
            factory: static fn(int $typeId): StoneHopper => new StoneHopper(new BlockIdentifier($typeId, TileHopper::class)),
            palette: $palette,
            clientStateOrder: HopperBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(int $facing): string
    {
        return match ($facing) {
            Facing::DOWN => self::GEOMETRY_DOWN,
            Facing::NORTH => self::GEOMETRY_PREFIX . ".north",
            Facing::SOUTH => self::GEOMETRY_PREFIX . ".south",
            Facing::WEST => self::GEOMETRY_PREFIX . ".west",
            Facing::EAST => self::GEOMETRY_PREFIX . ".east",
            default => throw new \InvalidArgumentException("Unsupported hopper facing $facing"),
        };
    }
}
