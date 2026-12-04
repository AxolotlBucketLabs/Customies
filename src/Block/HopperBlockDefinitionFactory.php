<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use InvalidArgumentException;
use pocketmine\block\Hopper;

/**
 * Builds a state schema for Axolotl-MP's native hopper block behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class HopperBlockDefinitionFactory
{
    public const VANILLA_STATE_FACING_DIRECTION = "facing_direction";
    public const VANILLA_STATE_TOGGLE_BIT = "toggle_bit";

    public const FACING_DOWN = AnyFacingStateValue::DOWN;
    public const FACING_NORTH = AnyFacingStateValue::NORTH;
    public const FACING_SOUTH = AnyFacingStateValue::SOUTH;
    public const FACING_WEST = AnyFacingStateValue::WEST;
    public const FACING_EAST = AnyFacingStateValue::EAST;

    private function __construct() {}

    /**
     * @template THopper of Hopper
     * @param class-string<THopper> $className
     * @param \Closure(int): THopper $factory
     * @param list<HopperBlockState> $clientStateOrder
     * @return BlockDefinition<THopper>
     */
    public static function create(
        string $identifier,
        string $facingPropertyName,
        string $poweredPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->anyFacingExceptUp(
                $facingPropertyName,
                static fn(Hopper $hopper): int => $hopper->getFacing(),
                static function (Hopper $hopper, int $facing): void {
                    $hopper->setFacing($facing);
                },
            )
            ->boolean(
                $poweredPropertyName,
                static fn(Hopper $hopper): bool => $hopper->isPowered(),
                static function (Hopper $hopper, bool $powered): void {
                    $hopper->setPowered($powered);
                },
            )
            ->clientStateOrder(array_map(
                static fn(HopperBlockState $state): array => [
                    $facingPropertyName => AnyFacingStateValue::fromNativeFacing($state->facing),
                    $poweredPropertyName => $state->powered,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<HopperBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== 10) {
            throw new InvalidArgumentException("Hopper client state order must contain all ten facing and powered combinations");
        }

        $validated = [];
        $states = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof HopperBlockState) {
                throw new InvalidArgumentException("Hopper client state order must contain HopperBlockState values");
            }
            $key = $state->facing . ":" . (int) $state->powered;
            if (isset($states[$key])) {
                throw new InvalidArgumentException("Hopper client state order must contain each combination exactly once");
            }
            $states[$key] = true;
            $validated[] = $state;
        }

        return $validated;
    }
}
