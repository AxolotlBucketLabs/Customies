<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\FenceGate;
use pocketmine\data\bedrock\block\BlockStateStringValues;
use pocketmine\math\Facing;

/**
 * Builds a state schema for Axolotl-MP's native fence gate behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class FenceGateBlockDefinitionFactory
{
    public const FACING_NORTH = BlockStateStringValues::MC_CARDINAL_DIRECTION_NORTH;
    public const FACING_EAST = BlockStateStringValues::MC_CARDINAL_DIRECTION_EAST;
    public const FACING_SOUTH = BlockStateStringValues::MC_CARDINAL_DIRECTION_SOUTH;
    public const FACING_WEST = BlockStateStringValues::MC_CARDINAL_DIRECTION_WEST;

    private function __construct() {}

    /**
     * @template TGate of FenceGate
     * @param class-string<TGate> $className
     * @param \Closure(int): TGate $factory
     * @param list<FenceGateBlockState> $clientStateOrder
     * @return BlockDefinition<TGate>
     */
    public static function create(
        string $identifier,
        string $facingPropertyName,
        string $openPropertyName,
        string $inWallPropertyName,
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
                static fn(FenceGate $gate): string => self::facingValue($gate->getFacing()),
                static function (FenceGate $gate, string $value): void {
                    $gate->setFacing(self::facing($value));
                },
            )
            ->boolean(
                $openPropertyName,
                static fn(FenceGate $gate): bool => $gate->isOpen(),
                static function (FenceGate $gate, bool $open): void {
                    $gate->setOpen($open);
                },
            )
            ->boolean(
                $inWallPropertyName,
                static fn(FenceGate $gate): bool => $gate->isInWall(),
                static function (FenceGate $gate, bool $inWall): void {
                    $gate->setInWall($inWall);
                },
            )
            ->clientStateOrder(array_map(
                static fn(FenceGateBlockState $state): array => [
                    $facingPropertyName => self::facingValue($state->facing),
                    $openPropertyName => $state->open,
                    $inWallPropertyName => $state->inWall,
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
            default => throw new InvalidArgumentException("Fence gate facing must be horizontal"),
        };
    }

    private static function facing(string $value): int
    {
        return match ($value) {
            self::FACING_NORTH => Facing::NORTH,
            self::FACING_EAST => Facing::EAST,
            self::FACING_SOUTH => Facing::SOUTH,
            self::FACING_WEST => Facing::WEST,
            default => throw new InvalidArgumentException("Unknown fence gate facing $value"),
        };
    }

    /**
     * @return non-empty-list<FenceGateBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Fence gate client state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof FenceGateBlockState) {
                throw new InvalidArgumentException("Fence gate client state order must contain FenceGateBlockState values");
            }
            $validated[] = $state;
        }
        return $validated;
    }
}
