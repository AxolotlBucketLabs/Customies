<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Stair;
use pocketmine\block\utils\StairShape;
use pocketmine\data\bedrock\block\BlockStateStringValues as StringValues;
use pocketmine\math\Facing;

/**
 * Builds a state schema for Axolotl-MP's native stair behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class StairBlockDefinitionFactory
{
    public const FACING_NORTH = StringValues::MC_CARDINAL_DIRECTION_NORTH;
    public const FACING_EAST = StringValues::MC_CARDINAL_DIRECTION_EAST;
    public const FACING_SOUTH = StringValues::MC_CARDINAL_DIRECTION_SOUTH;
    public const FACING_WEST = StringValues::MC_CARDINAL_DIRECTION_WEST;

    public const CORNER_NONE = StringValues::MC_CORNER_NONE;
    public const CORNER_INNER_LEFT = StringValues::MC_CORNER_INNER_LEFT;
    public const CORNER_INNER_RIGHT = StringValues::MC_CORNER_INNER_RIGHT;
    public const CORNER_OUTER_LEFT = StringValues::MC_CORNER_OUTER_LEFT;
    public const CORNER_OUTER_RIGHT = StringValues::MC_CORNER_OUTER_RIGHT;

    private function __construct() {}

    /**
     * @template TStair of Stair
     * @param class-string<TStair> $className
     * @param \Closure(int): TStair $factory
     * @param list<StairBlockState> $clientStateOrder
     * @return BlockDefinition<TStair>
     */
    public static function create(
        string $identifier,
        string $facingPropertyName,
        string $upsideDownPropertyName,
        string $cornerPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->string(
                $facingPropertyName,
                [self::FACING_NORTH, self::FACING_EAST, self::FACING_SOUTH, self::FACING_WEST],
                static fn(Stair $stair): string => self::facingValue($stair->getFacing()),
                static function (Stair $stair, string $value): void {
                    $stair->setFacing(self::facing($value));
                },
            )
            ->boolean(
                $upsideDownPropertyName,
                static fn(Stair $stair): bool => $stair->isUpsideDown(),
                static function (Stair $stair, bool $upsideDown): void {
                    $stair->setUpsideDown($upsideDown);
                },
            )
            ->string(
                $cornerPropertyName,
                [
                    self::CORNER_NONE,
                    self::CORNER_INNER_LEFT,
                    self::CORNER_INNER_RIGHT,
                    self::CORNER_OUTER_LEFT,
                    self::CORNER_OUTER_RIGHT,
                ],
                static fn(Stair $stair): string => self::cornerValue($stair->getShape()),
                static function (Stair $stair, string $value): void {
                    $stair->setShape(self::stairShape($value));
                },
            )
            ->clientStateOrder(array_map(
                static fn(StairBlockState $state): array => [
                    $facingPropertyName => self::facingValue($state->facing),
                    $upsideDownPropertyName => $state->upsideDown,
                    $cornerPropertyName => self::cornerValue($state->shape),
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    private static function facingValue(int $facing): string
    {
        return match ($facing) {
            Facing::NORTH => self::FACING_NORTH,
            Facing::EAST => self::FACING_EAST,
            Facing::SOUTH => self::FACING_SOUTH,
            Facing::WEST => self::FACING_WEST,
            default => throw new InvalidArgumentException("Stair facing must be horizontal"),
        };
    }

    private static function facing(string $value): int
    {
        return match ($value) {
            self::FACING_NORTH => Facing::NORTH,
            self::FACING_EAST => Facing::EAST,
            self::FACING_SOUTH => Facing::SOUTH,
            self::FACING_WEST => Facing::WEST,
            default => throw new InvalidArgumentException("Unknown stair facing $value"),
        };
    }

    private static function cornerValue(StairShape $shape): string
    {
        return match ($shape) {
            StairShape::STRAIGHT => self::CORNER_NONE,
            StairShape::INNER_LEFT => self::CORNER_INNER_LEFT,
            StairShape::INNER_RIGHT => self::CORNER_INNER_RIGHT,
            StairShape::OUTER_LEFT => self::CORNER_OUTER_LEFT,
            StairShape::OUTER_RIGHT => self::CORNER_OUTER_RIGHT,
        };
    }

    private static function stairShape(string $value): StairShape
    {
        return match ($value) {
            self::CORNER_NONE => StairShape::STRAIGHT,
            self::CORNER_INNER_LEFT => StairShape::INNER_LEFT,
            self::CORNER_INNER_RIGHT => StairShape::INNER_RIGHT,
            self::CORNER_OUTER_LEFT => StairShape::OUTER_LEFT,
            self::CORNER_OUTER_RIGHT => StairShape::OUTER_RIGHT,
            default => throw new InvalidArgumentException("Unknown stair corner $value"),
        };
    }

    /**
     * @return non-empty-list<StairBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Stair client state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof StairBlockState) {
                throw new InvalidArgumentException("Stair client state order must contain StairBlockState values");
            }
            $validated[] = $state;
        }
        return $validated;
    }
}
