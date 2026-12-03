<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Door;

/**
 * Builds a state schema for Axolotl-MP's native door behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class DoorBlockDefinitionFactory
{
    public const FACING_NORTH = HorizontalFacingStateValue::NORTH;
    public const FACING_EAST = HorizontalFacingStateValue::EAST;
    public const FACING_SOUTH = HorizontalFacingStateValue::SOUTH;
    public const FACING_WEST = HorizontalFacingStateValue::WEST;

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
            ->horizontalFacing(
                $facingPropertyName,
                static fn(Door $door): int => $door->getFacing(),
                static function (Door $door, int $facing): void {
                    $door->setFacing($facing);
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
                    $facingPropertyName => HorizontalFacingStateValue::fromNativeFacing($state->facing),
                    $topPropertyName => $state->top,
                    $hingeRightPropertyName => $state->hingeRight,
                    $openPropertyName => $state->open,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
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
