<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\TrapdoorBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\HorizontalFacingStateValue;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use AxolotlBucketLabs\Customies\Block\TrapdoorBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\TrapdoorBlockState;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\utils\WoodType;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "trapdoorblock:oak_trapdoor";
    public const FACING_PROPERTY = "trapdoorblock:facing";
    public const TOP_PROPERTY = "trapdoorblock:top";
    public const OPEN_PROPERTY = "trapdoorblock:open";
    public const TEXTURE = "trapdoorblock:oak_trapdoor_side";
    public const GEOMETRY_PREFIX = "geometry.trapdoorblock.oak_trapdoor";

    private const HALF_BOTTOM = "bottom";
    private const HALF_TOP = "top";
    private const CLOSED = "closed";
    private const OPEN = "open";

    public static function register(BlockRegistry $blocks): void
    {
        $states = TrapdoorBlockState::all();
        $permutations = [];
        foreach ($states as $state) {
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::FACING_PROPERTY, HorizontalFacingStateValue::fromNativeFacing($state->facing)),
                BlockStateCondition::equals(self::TOP_PROPERTY, $state->top),
                BlockStateCondition::equals(self::OPEN_PROPERTY, $state->open),
            ))->withCustomGeometry(self::geometryIdentifier($state));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::geometryIdentifier($states[0]))
            ->withPermutations(...$permutations);

        $blocks->register(TrapdoorBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            facingPropertyName: self::FACING_PROPERTY,
            topPropertyName: self::TOP_PROPERTY,
            openPropertyName: self::OPEN_PROPERTY,
            className: OakTrapdoor::class,
            factory: static fn(int $typeId): OakTrapdoor => new OakTrapdoor(
                new BlockIdentifier($typeId),
                "Oak Trapdoor",
                new BlockTypeInfo(BlockBreakInfo::axe(3.0)),
                WoodType::OAK,
            ),
            palette: $palette,
            clientStateOrder: $states,
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(TrapdoorBlockState $state): string
    {
        $facing = HorizontalFacingStateValue::fromNativeFacing($state->facing);
        $half = $state->top ? self::HALF_TOP : self::HALF_BOTTOM;
        $open = $state->open ? self::OPEN : self::CLOSED;

        return self::GEOMETRY_PREFIX . "." . $facing . "." . $half . "." . $open;
    }
}
