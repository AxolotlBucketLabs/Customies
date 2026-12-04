<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use InvalidArgumentException;
use pocketmine\block\Wall;
use pocketmine\block\utils\WallConnectionType;
use pocketmine\data\bedrock\block\BlockStateNames;
use pocketmine\data\bedrock\block\BlockStateStringValues;
use pocketmine\math\Facing;

/**
 * Builds a state schema for Axolotl-MP's native wall state.
 *
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/block/Wall.php
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/data/bedrock/block/convert/property/CommonProperties.php
 */
final class WallBlockDefinitionFactory
{
    public const VANILLA_STATE_WALL_POST_BIT = BlockStateNames::WALL_POST_BIT;
    public const VANILLA_STATE_CONNECTION_NORTH = BlockStateNames::WALL_CONNECTION_TYPE_NORTH;
    public const VANILLA_STATE_CONNECTION_SOUTH = BlockStateNames::WALL_CONNECTION_TYPE_SOUTH;
    public const VANILLA_STATE_CONNECTION_WEST = BlockStateNames::WALL_CONNECTION_TYPE_WEST;
    public const VANILLA_STATE_CONNECTION_EAST = BlockStateNames::WALL_CONNECTION_TYPE_EAST;

    public const CONNECTION_NONE = BlockStateStringValues::WALL_CONNECTION_TYPE_EAST_NONE;
    public const CONNECTION_SHORT = BlockStateStringValues::WALL_CONNECTION_TYPE_EAST_SHORT;
    public const CONNECTION_TALL = BlockStateStringValues::WALL_CONNECTION_TYPE_EAST_TALL;

    private const POST_VALUE_COUNT = 2;
    private const CONNECTION_VALUE_COUNT = 3;
    private const HORIZONTAL_CONNECTION_COUNT = 4;

    private function __construct() {}

    /**
     * @template TWall of Wall
     * @param class-string<TWall> $className
     * @param \Closure(int): TWall $factory
     * @param list<WallBlockState> $clientStateOrder
     * @return BlockDefinition<TWall>
     */
    public static function create(
        string $identifier,
        string $postPropertyName,
        string $northConnectionPropertyName,
        string $southConnectionPropertyName,
        string $westConnectionPropertyName,
        string $eastConnectionPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->boolean(
                $postPropertyName,
                static fn(Wall $wall): bool => $wall->isPost(),
                static function (Wall $wall, bool $post): void {
                    $wall->setPost($post);
                },
            );

        foreach ([
            Facing::NORTH => $northConnectionPropertyName,
            Facing::SOUTH => $southConnectionPropertyName,
            Facing::WEST => $westConnectionPropertyName,
            Facing::EAST => $eastConnectionPropertyName,
        ] as $facing => $propertyName) {
            $schema->string(
                $propertyName,
                [self::CONNECTION_NONE, self::CONNECTION_SHORT, self::CONNECTION_TALL],
                static fn(Wall $wall): string => self::serializeConnection($wall->getConnection($facing)),
                static function (Wall $wall, string $value) use ($facing): void {
                    $wall->setConnection($facing, self::deserializeConnection($value));
                },
            );
        }

        $schema->clientStateOrder(array_map(
            static fn(WallBlockState $state): array => [
                $postPropertyName => $state->post,
                $northConnectionPropertyName => self::serializeConnection($state->north),
                $southConnectionPropertyName => self::serializeConnection($state->south),
                $westConnectionPropertyName => self::serializeConnection($state->west),
                $eastConnectionPropertyName => self::serializeConnection($state->east),
            ],
            $clientStateOrder,
        ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<WallBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        $expectedStateCount = self::POST_VALUE_COUNT * (self::CONNECTION_VALUE_COUNT ** self::HORIZONTAL_CONNECTION_COUNT);
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== $expectedStateCount) {
            throw new InvalidArgumentException("Wall client state order must contain all $expectedStateCount post and connection combinations");
        }

        $validated = [];
        $states = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof WallBlockState) {
                throw new InvalidArgumentException("Wall client state order must contain WallBlockState values");
            }
            $key = implode(":", [
                (int) $state->post,
                self::serializeConnection($state->north),
                self::serializeConnection($state->south),
                self::serializeConnection($state->west),
                self::serializeConnection($state->east),
            ]);
            if (isset($states[$key])) {
                throw new InvalidArgumentException("Wall client state order must contain each post and connection combination exactly once");
            }
            $states[$key] = true;
            $validated[] = $state;
        }

        return $validated;
    }

    private static function serializeConnection(?WallConnectionType $connection): string
    {
        return match ($connection) {
            null => self::CONNECTION_NONE,
            WallConnectionType::SHORT => self::CONNECTION_SHORT,
            WallConnectionType::TALL => self::CONNECTION_TALL,
        };
    }

    private static function deserializeConnection(string $value): ?WallConnectionType
    {
        return match ($value) {
            self::CONNECTION_NONE => null,
            self::CONNECTION_SHORT => WallConnectionType::SHORT,
            self::CONNECTION_TALL => WallConnectionType::TALL,
            default => throw new InvalidArgumentException("Unsupported wall connection value $value"),
        };
    }
}
