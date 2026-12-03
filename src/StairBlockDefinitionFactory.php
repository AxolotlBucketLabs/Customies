<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Stair;
use pocketmine\block\utils\StairShape;
use pocketmine\data\bedrock\block\BlockStateStringValues as StringValues;

/**
 * Builds a state schema for Axolotl-MP's native stair behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class StairBlockDefinitionFactory
{
    public const FACING_NORTH = HorizontalFacingStateValue::NORTH;
    public const FACING_EAST = HorizontalFacingStateValue::EAST;
    public const FACING_SOUTH = HorizontalFacingStateValue::SOUTH;
    public const FACING_WEST = HorizontalFacingStateValue::WEST;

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
            ->horizontalFacing(
                $facingPropertyName,
                static fn(Stair $stair): int => $stair->getFacing(),
                static function (Stair $stair, int $facing): void {
                    $stair->setFacing($facing);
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
                    $facingPropertyName => HorizontalFacingStateValue::fromNativeFacing($state->facing),
                    $upsideDownPropertyName => $state->upsideDown,
                    $cornerPropertyName => self::cornerValue($state->shape),
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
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
