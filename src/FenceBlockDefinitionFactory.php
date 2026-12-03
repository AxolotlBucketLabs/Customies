<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Fence;

/** Convenience wrapper for the native fence connection definition. */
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
        $connectionStates = [];
        foreach (self::validateClientStateOrder($clientStateOrder) as $state) {
            $connectionStates[] = new HorizontalConnectionBlockState(
                $state->north,
                $state->east,
                $state->south,
                $state->west,
            );
        }

        return HorizontalConnectableBlockDefinitionFactory::create(
            identifier: $identifier,
            northPropertyName: $northPropertyName,
            eastPropertyName: $eastPropertyName,
            southPropertyName: $southPropertyName,
            westPropertyName: $westPropertyName,
            className: $className,
            factory: $factory,
            palette: $palette,
            clientStateOrder: $connectionStates,
            creativeInfo: $creativeInfo,
        );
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
