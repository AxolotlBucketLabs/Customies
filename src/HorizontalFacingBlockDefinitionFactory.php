<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\block\utils\HorizontalFacing;
use pocketmine\data\bedrock\block\BlockStateStringValues;
use pocketmine\math\Facing;

/** Builds a state schema for Axolotl-MP blocks that expose native horizontal facing. */
final class HorizontalFacingBlockDefinitionFactory
{
    public const NORTH = BlockStateStringValues::MC_CARDINAL_DIRECTION_NORTH;
    public const EAST = BlockStateStringValues::MC_CARDINAL_DIRECTION_EAST;
    public const SOUTH = BlockStateStringValues::MC_CARDINAL_DIRECTION_SOUTH;
    public const WEST = BlockStateStringValues::MC_CARDINAL_DIRECTION_WEST;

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
            ->string(
                $propertyName,
                [self::NORTH, self::EAST, self::SOUTH, self::WEST],
                static fn(HorizontalFacing $block): string => self::value($block->getFacing()),
                static function (HorizontalFacing $block, string $value): void {
                    $block->setFacing(self::facing($value));
                },
            )
            ->clientStateOrder(array_map(
                static fn(HorizontalFacingBlockState $state): array => [$propertyName => self::value($state->facing)],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    private static function value(int $facing): string
    {
        return match ($facing) {
            Facing::NORTH => self::NORTH,
            Facing::EAST => self::EAST,
            Facing::SOUTH => self::SOUTH,
            Facing::WEST => self::WEST,
            default => throw new InvalidArgumentException("Block facing must be horizontal"),
        };
    }

    private static function facing(string $value): int
    {
        return match ($value) {
            self::NORTH => Facing::NORTH,
            self::EAST => Facing::EAST,
            self::SOUTH => Facing::SOUTH,
            self::WEST => Facing::WEST,
            default => throw new InvalidArgumentException("Unknown block facing $value"),
        };
    }

    /**
     * @return non-empty-list<HorizontalFacingBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Horizontal-facing block state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof HorizontalFacingBlockState) {
                throw new InvalidArgumentException("Horizontal-facing block state order must contain HorizontalFacingBlockState values");
            }
            $validated[] = $state;
        }
        return $validated;
    }
}
