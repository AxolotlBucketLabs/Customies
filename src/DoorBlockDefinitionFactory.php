<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Door;
use pocketmine\data\bedrock\block\BlockStateStringValues;
use pocketmine\math\Facing;

/**
 * Builds a state schema for Axolotl-MP's native door behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class DoorBlockDefinitionFactory
{
    public const FACING_NORTH = BlockStateStringValues::MC_CARDINAL_DIRECTION_NORTH;
    public const FACING_EAST = BlockStateStringValues::MC_CARDINAL_DIRECTION_EAST;
    public const FACING_SOUTH = BlockStateStringValues::MC_CARDINAL_DIRECTION_SOUTH;
    public const FACING_WEST = BlockStateStringValues::MC_CARDINAL_DIRECTION_WEST;

    private function __construct() {}

    /**
     * @template TDoor of Door
     * @param class-string<TDoor> $className
     * @param \Closure(int): TDoor $factory
     * @param list<DoorBlockState> $clientStateOrder
     * @return BlockDefinition<TDoor>
     */
    public static function create(
        string $identifier,
        string $facingPropertyName,
        string $topPropertyName,
        string $hingeRightPropertyName,
        string $openPropertyName,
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
                static fn(Door $door): string => self::facingValue($door->getFacing()),
                static function (Door $door, string $value): void {
                    $door->setFacing(self::facing($value));
                },
            )
            ->boolean(
                $topPropertyName,
                static fn(Door $door): bool => $door->isTop(),
                static function (Door $door, bool $top): void {
                    $door->setTop($top);
                },
            )
            ->boolean(
                $hingeRightPropertyName,
                static fn(Door $door): bool => $door->isHingeRight(),
                static function (Door $door, bool $hingeRight): void {
                    $door->setHingeRight($hingeRight);
                },
            )
            ->boolean(
                $openPropertyName,
                static fn(Door $door): bool => $door->isOpen(),
                static function (Door $door, bool $open): void {
                    $door->setOpen($open);
                },
            )
            ->clientStateOrder(array_map(
                static fn(DoorBlockState $state): array => [
                    $facingPropertyName => self::facingValue($state->facing),
                    $topPropertyName => $state->top,
                    $hingeRightPropertyName => $state->hingeRight,
                    $openPropertyName => $state->open,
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
            default => throw new InvalidArgumentException("Door facing must be horizontal"),
        };
    }

    private static function facing(string $value): int
    {
        return match ($value) {
            self::FACING_NORTH => Facing::NORTH,
            self::FACING_EAST => Facing::EAST,
            self::FACING_SOUTH => Facing::SOUTH,
            self::FACING_WEST => Facing::WEST,
            default => throw new InvalidArgumentException("Unknown door facing $value"),
        };
    }

    /**
     * @return non-empty-list<DoorBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Door client state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof DoorBlockState) {
                throw new InvalidArgumentException("Door client state order must contain DoorBlockState values");
            }
            $validated[] = $state;
        }
        return $validated;
    }
}
