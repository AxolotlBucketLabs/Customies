<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Internal\NonEmptyTypedList;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use pocketmine\block\Block;
use pocketmine\block\utils\HorizontalFacing;

/** Builds a state schema for Axolotl-MP blocks that expose native horizontal facing. */
final class HorizontalFacingBlockDefinitionFactory
{
    public const NORTH = HorizontalFacingStateValue::NORTH;
    public const EAST = HorizontalFacingStateValue::EAST;
    public const SOUTH = HorizontalFacingStateValue::SOUTH;
    public const WEST = HorizontalFacingStateValue::WEST;

    private function __construct() {}

    /**
     * @template TBlock of Block&HorizontalFacing
     * @param class-string<TBlock> $className
     * @param \Closure(int): TBlock $factory
     * @param list<HorizontalFacingBlockState> $clientStateOrder
     * @return BlockDefinition<TBlock>
     */
    public static function create(
        string $identifier,
        string $propertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->horizontalFacing(
                $propertyName,
                static fn(HorizontalFacing $block): int => $block->getFacing(),
                static function (HorizontalFacing $block, int $facing): void {
                    $block->setFacing($facing);
                },
            )
            ->clientStateOrder(array_map(
                static fn(HorizontalFacingBlockState $state): array => [
                    $propertyName => HorizontalFacingStateValue::fromNativeFacing($state->facing),
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<HorizontalFacingBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        return NonEmptyTypedList::validate($clientStateOrder, HorizontalFacingBlockState::class, "Horizontal-facing block state order");
    }
}
