<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\WallBlock;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use AxolotlBucketLabs\Customies\Block\WallBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\WallBlockState;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\utils\WallConnectionType;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "wallblock:stone_wall";
    public const POST_PROPERTY = "wallblock:post";
    public const NORTH_PROPERTY = "wallblock:north";
    public const SOUTH_PROPERTY = "wallblock:south";
    public const WEST_PROPERTY = "wallblock:west";
    public const EAST_PROPERTY = "wallblock:east";
    public const TEXTURE = "wallblock:stone_wall";
    public const GEOMETRY_DEFAULT = "geometry.wallblock.stone_wall.none";

    private const GEOMETRY_PREFIX = "geometry.wallblock.stone_wall";

    public static function register(BlockRegistry $blocks): void
    {
        $permutations = [];
        $geometryIds = [];
        foreach (WallBlockState::all() as $state) {
            $connections = [$state->north, $state->south, $state->west, $state->east];
            if (in_array(WallConnectionType::TALL, $connections, true)) {
                continue;
            }

            $geometryId = self::geometryIdentifier($state);
            if (isset($geometryIds[$geometryId])) {
                continue;
            }
            $geometryIds[$geometryId] = true;
            $permutations[] = BlockPermutation::when(BlockStateCondition::allOf(
                BlockStateCondition::equals(self::NORTH_PROPERTY, self::connectionValue($state->north)),
                BlockStateCondition::equals(self::SOUTH_PROPERTY, self::connectionValue($state->south)),
                BlockStateCondition::equals(self::WEST_PROPERTY, self::connectionValue($state->west)),
                BlockStateCondition::equals(self::EAST_PROPERTY, self::connectionValue($state->east)),
            ))->withCustomGeometry($geometryId);
        }

        $palette = BlockPalette::fullCube(self::TEXTURE)
            ->withCustomGeometry(self::GEOMETRY_DEFAULT)
            ->withPermutations(...$permutations);

        $blocks->register(WallBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            postPropertyName: self::POST_PROPERTY,
            northConnectionPropertyName: self::NORTH_PROPERTY,
            southConnectionPropertyName: self::SOUTH_PROPERTY,
            westConnectionPropertyName: self::WEST_PROPERTY,
            eastConnectionPropertyName: self::EAST_PROPERTY,
            className: StoneWall::class,
            factory: static fn(int $typeId): StoneWall => new StoneWall(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: WallBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }

    private static function geometryIdentifier(WallBlockState $state): string
    {
        $parts = [];
        foreach ([
            "north" => $state->north,
            "south" => $state->south,
            "west" => $state->west,
            "east" => $state->east,
        ] as $direction => $connection) {
            if ($connection !== null) {
                $parts[] = $direction;
            }
        }

        return $parts === [] ? self::GEOMETRY_DEFAULT : self::GEOMETRY_PREFIX . "." . implode("_", $parts);
    }

    private static function connectionValue(?WallConnectionType $connection): string
    {
        return $connection === WallConnectionType::SHORT
            ? WallBlockDefinitionFactory::CONNECTION_SHORT
            : WallBlockDefinitionFactory::CONNECTION_NONE;
    }
}
