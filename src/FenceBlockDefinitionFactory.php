<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Fence;
use pocketmine\math\Facing;

/**
 * Builds a state schema for Axolotl-MP's native fence connections.
 * The caller supplies the client state order declared by the resource pack.
 */
final class FenceBlockDefinitionFactory
{
    private function __construct() {}

    /**
     * @template TFence of Fence
     * @param class-string<TFence> $className
     * @param \Closure(int): TFence $factory
     * @param list<FenceBlockState> $clientStateOrder
     * @return BlockDefinition<TFence>
     */
    public static function create(
        string $identifier,
        string $northPropertyName,
        string $eastPropertyName,
        string $southPropertyName,
        string $westPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->boolean(
                $northPropertyName,
                static fn(Fence $fence): bool => $fence->isConnectedAt(Facing::NORTH),
                static function (Fence $fence, bool $connected): void {
                    $fence->setConnectedAt(Facing::NORTH, $connected);
                },
            )
            ->boolean(
                $eastPropertyName,
                static fn(Fence $fence): bool => $fence->isConnectedAt(Facing::EAST),
                static function (Fence $fence, bool $connected): void {
                    $fence->setConnectedAt(Facing::EAST, $connected);
                },
            )
            ->boolean(
                $southPropertyName,
                static fn(Fence $fence): bool => $fence->isConnectedAt(Facing::SOUTH),
                static function (Fence $fence, bool $connected): void {
                    $fence->setConnectedAt(Facing::SOUTH, $connected);
                },
            )
            ->boolean(
                $westPropertyName,
                static fn(Fence $fence): bool => $fence->isConnectedAt(Facing::WEST),
                static function (Fence $fence, bool $connected): void {
                    $fence->setConnectedAt(Facing::WEST, $connected);
                },
            )
            ->clientStateOrder(array_map(
                static fn(FenceBlockState $state): array => [
                    $northPropertyName => $state->north,
                    $eastPropertyName => $state->east,
                    $southPropertyName => $state->south,
                    $westPropertyName => $state->west,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<FenceBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Fence client state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof FenceBlockState) {
                throw new InvalidArgumentException("Fence client state order must contain FenceBlockState values");
            }
            $validated[] = $state;
        }
        return $validated;
    }
}
