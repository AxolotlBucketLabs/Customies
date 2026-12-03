<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\block\utils\HorizontalConnectable;
use pocketmine\math\Facing;

/** Builds a state schema for Axolotl-MP blocks that expose native horizontal connections. */
final class HorizontalConnectableBlockDefinitionFactory
{
    private function __construct() {}

    /**
     * @template TBlock of Block&HorizontalConnectable
     * @param class-string<TBlock> $className
     * @param \Closure(int): TBlock $factory
     * @param list<HorizontalConnectionBlockState> $clientStateOrder
     * @return BlockDefinition<TBlock>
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
                static fn(HorizontalConnectable $block): bool => $block->isConnectedAt(Facing::NORTH),
                static function (HorizontalConnectable $block, bool $connected): void {
                    $block->setConnectedAt(Facing::NORTH, $connected);
                },
            )
            ->boolean(
                $eastPropertyName,
                static fn(HorizontalConnectable $block): bool => $block->isConnectedAt(Facing::EAST),
                static function (HorizontalConnectable $block, bool $connected): void {
                    $block->setConnectedAt(Facing::EAST, $connected);
                },
            )
            ->boolean(
                $southPropertyName,
                static fn(HorizontalConnectable $block): bool => $block->isConnectedAt(Facing::SOUTH),
                static function (HorizontalConnectable $block, bool $connected): void {
                    $block->setConnectedAt(Facing::SOUTH, $connected);
                },
            )
            ->boolean(
                $westPropertyName,
                static fn(HorizontalConnectable $block): bool => $block->isConnectedAt(Facing::WEST),
                static function (HorizontalConnectable $block, bool $connected): void {
                    $block->setConnectedAt(Facing::WEST, $connected);
                },
            )
            ->clientStateOrder(array_map(
                static fn(HorizontalConnectionBlockState $state): array => [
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
     * @return non-empty-list<HorizontalConnectionBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Horizontal connection state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof HorizontalConnectionBlockState) {
                throw new InvalidArgumentException("Horizontal connection state order must contain HorizontalConnectionBlockState values");
            }
            $validated[] = $state;
        }
        return $validated;
    }
}
