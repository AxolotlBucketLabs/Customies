<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\GlassPaneBlock;

use AxolotlBucketLabs\Customies\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\BlockPaletteKey;
use AxolotlBucketLabs\Customies\BlockPermutation;
use AxolotlBucketLabs\Customies\BlockStateCondition;
use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\HorizontalConnectableBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\HorizontalConnectionBlockState;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "glasspaneblock:oak_glass_pane";
    public const NORTH_PROPERTY = "glasspaneblock:north";
    public const EAST_PROPERTY = "glasspaneblock:east";
    public const SOUTH_PROPERTY = "glasspaneblock:south";
    public const WEST_PROPERTY = "glasspaneblock:west";
    public const TEXTURE = "glasspaneblock:oak_glass_pane";
    public const GEOMETRY_ISOLATED = "geometry.glasspaneblock.oak_glass_pane.isolated";

    private const GEOMETRY_PREFIX = "geometry.glasspaneblock.oak_glass_pane";
    private const CONNECTION_NORTH = "north";
    private const CONNECTION_EAST = "east";
    private const CONNECTION_SOUTH = "south";
    private const CONNECTION_WEST = "west";

    public static function register(BlockRegistry $blocks): void
    {
        $permutations = [];
        foreach (HorizontalConnectionBlockState::all() as $state) {
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::NORTH_PROPERTY, $state->north),
                BlockStateCondition::equals(self::EAST_PROPERTY, $state->east),
                BlockStateCondition::equals(self::SOUTH_PROPERTY, $state->south),
                BlockStateCondition::equals(self::WEST_PROPERTY, $state->west),
            ))->withCustomGeometry(self::geometryIdentifier($state));
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::GEOMETRY_ISOLATED)
            ->withMaterialInstances([
                BlockPaletteKey::WILDCARD_FACE => BlockMaterialInstance::alphaTestSingleSided(self::TEXTURE),
            ])
            ->withPermutations(...$permutations);

        $blocks->register(HorizontalConnectableBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            northPropertyName: self::NORTH_PROPERTY,
            eastPropertyName: self::EAST_PROPERTY,
            southPropertyName: self::SOUTH_PROPERTY,
            westPropertyName: self::WEST_PROPERTY,
            className: OakGlassPane::class,
            factory: static fn(int $typeId): OakGlassPane => new OakGlassPane(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: HorizontalConnectionBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(HorizontalConnectionBlockState $state): string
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
