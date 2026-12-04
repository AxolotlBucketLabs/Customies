<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Internal\NonEmptyTypedList;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use pocketmine\block\FenceGate;

/**
 * Builds a state schema for Axolotl-MP's native fence gate behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class FenceGateBlockDefinitionFactory
{
    public const FACING_NORTH = HorizontalFacingStateValue::NORTH;
    public const FACING_EAST = HorizontalFacingStateValue::EAST;
    public const FACING_SOUTH = HorizontalFacingStateValue::SOUTH;
    public const FACING_WEST = HorizontalFacingStateValue::WEST;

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
            ->horizontalFacing(
                $facingPropertyName,
                static fn(FenceGate $gate): int => $gate->getFacing(),
                static function (FenceGate $gate, int $facing): void {
                    $gate->setFacing($facing);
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
                    $facingPropertyName => HorizontalFacingStateValue::fromNativeFacing($state->facing),
                    $openPropertyName => $state->open,
                    $inWallPropertyName => $state->inWall,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<FenceGateBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        return NonEmptyTypedList::validate($clientStateOrder, FenceGateBlockState::class, "Fence gate client state order");
    }
}
