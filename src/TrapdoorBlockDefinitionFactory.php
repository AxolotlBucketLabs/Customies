<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Trapdoor;

/**
 * Builds a state schema for Axolotl-MP's native trapdoor behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class TrapdoorBlockDefinitionFactory
{
    private function __construct() {}

    /**
     * @template TTrapdoor of Trapdoor
     * @param class-string<TTrapdoor> $className
     * @param \Closure(int): TTrapdoor $factory
     * @param list<TrapdoorBlockState> $clientStateOrder
     * @return BlockDefinition<TTrapdoor>
     */
    public static function create(
        string $identifier,
        string $facingPropertyName,
        string $topPropertyName,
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
                static fn(Trapdoor $trapdoor): int => $trapdoor->getFacing(),
                static function (Trapdoor $trapdoor, int $facing): void {
                    $trapdoor->setFacing($facing);
                },
            )
            ->boolean(
                $topPropertyName,
                static fn(Trapdoor $trapdoor): bool => $trapdoor->isTop(),
                static function (Trapdoor $trapdoor, bool $top): void {
                    $trapdoor->setTop($top);
                },
            )
            ->boolean(
                $openPropertyName,
                static fn(Trapdoor $trapdoor): bool => $trapdoor->isOpen(),
                static function (Trapdoor $trapdoor, bool $open): void {
                    $trapdoor->setOpen($open);
                },
            )
            ->clientStateOrder(array_map(
                static fn(TrapdoorBlockState $state): array => [
                    $facingPropertyName => HorizontalFacingStateValue::fromNativeFacing($state->facing),
                    $topPropertyName => $state->top,
                    $openPropertyName => $state->open,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<TrapdoorBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Trapdoor client state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof TrapdoorBlockState) {
                throw new InvalidArgumentException("Trapdoor client state order must contain TrapdoorBlockState values");
            }
            $validated[] = $state;
        }
        return $validated;
    }
}
