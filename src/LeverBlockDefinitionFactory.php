<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Lever;
use pocketmine\block\utils\LeverFacing;
use pocketmine\data\bedrock\block\BlockStateStringValues;

/**
 * Builds a state schema for Axolotl-MP's native lever behavior.
 *
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/data/bedrock/block/convert/property/ValueMappings.php
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/data/bedrock/block/convert/VanillaBlockMappings.php
 */
final class LeverBlockDefinitionFactory
{
    public const DIRECTION_DOWN_EAST_WEST = BlockStateStringValues::LEVER_DIRECTION_DOWN_EAST_WEST;
    public const DIRECTION_DOWN_NORTH_SOUTH = BlockStateStringValues::LEVER_DIRECTION_DOWN_NORTH_SOUTH;
    public const DIRECTION_EAST = BlockStateStringValues::LEVER_DIRECTION_EAST;
    public const DIRECTION_NORTH = BlockStateStringValues::LEVER_DIRECTION_NORTH;
    public const DIRECTION_SOUTH = BlockStateStringValues::LEVER_DIRECTION_SOUTH;
    public const DIRECTION_UP_EAST_WEST = BlockStateStringValues::LEVER_DIRECTION_UP_EAST_WEST;
    public const DIRECTION_UP_NORTH_SOUTH = BlockStateStringValues::LEVER_DIRECTION_UP_NORTH_SOUTH;
    public const DIRECTION_WEST = BlockStateStringValues::LEVER_DIRECTION_WEST;

    private function __construct() {}

    /**
     * @template TLever of Lever
     * @param class-string<TLever> $className
     * @param \Closure(int): TLever $factory
     * @param list<LeverBlockState> $clientStateOrder
     * @return BlockDefinition<TLever>
     */
    public static function create(
        string $identifier,
        string $directionPropertyName,
        string $activatedPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->string(
                $directionPropertyName,
                [
                    self::DIRECTION_UP_EAST_WEST,
                    self::DIRECTION_UP_NORTH_SOUTH,
                    self::DIRECTION_DOWN_EAST_WEST,
                    self::DIRECTION_DOWN_NORTH_SOUTH,
                    self::DIRECTION_NORTH,
                    self::DIRECTION_EAST,
                    self::DIRECTION_SOUTH,
                    self::DIRECTION_WEST,
                ],
                static fn(Lever $lever): string => self::directionValue($lever->getFacing()),
                static function (Lever $lever, string $value): void {
                    $lever->setFacing(self::facing($value));
                },
            )
            ->boolean(
                $activatedPropertyName,
                static fn(Lever $lever): bool => $lever->isActivated(),
                static function (Lever $lever, bool $activated): void {
                    $lever->setActivated($activated);
                },
            )
            ->clientStateOrder(array_map(
                static fn(LeverBlockState $state): array => [
                    $directionPropertyName => self::directionValue($state->facing),
                    $activatedPropertyName => $state->activated,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    private static function directionValue(LeverFacing $facing): string
    {
        return match ($facing) {
            LeverFacing::UP_AXIS_X => self::DIRECTION_UP_EAST_WEST,
            LeverFacing::UP_AXIS_Z => self::DIRECTION_UP_NORTH_SOUTH,
            LeverFacing::DOWN_AXIS_X => self::DIRECTION_DOWN_EAST_WEST,
            LeverFacing::DOWN_AXIS_Z => self::DIRECTION_DOWN_NORTH_SOUTH,
            LeverFacing::NORTH => self::DIRECTION_NORTH,
            LeverFacing::EAST => self::DIRECTION_EAST,
            LeverFacing::SOUTH => self::DIRECTION_SOUTH,
            LeverFacing::WEST => self::DIRECTION_WEST,
        };
    }

    private static function facing(string $value): LeverFacing
    {
        return match ($value) {
            self::DIRECTION_UP_EAST_WEST => LeverFacing::UP_AXIS_X,
            self::DIRECTION_UP_NORTH_SOUTH => LeverFacing::UP_AXIS_Z,
            self::DIRECTION_DOWN_EAST_WEST => LeverFacing::DOWN_AXIS_X,
            self::DIRECTION_DOWN_NORTH_SOUTH => LeverFacing::DOWN_AXIS_Z,
            self::DIRECTION_NORTH => LeverFacing::NORTH,
            self::DIRECTION_EAST => LeverFacing::EAST,
            self::DIRECTION_SOUTH => LeverFacing::SOUTH,
            self::DIRECTION_WEST => LeverFacing::WEST,
            default => throw new InvalidArgumentException("Unknown lever direction $value"),
        };
    }

    /**
     * @return non-empty-list<LeverBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Lever client state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof LeverBlockState) {
                throw new InvalidArgumentException("Lever client state order must contain LeverBlockState values");
            }
            $validated[] = $state;
        }
        return $validated;
    }
}
