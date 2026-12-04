<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\block\utils\Ageable;

/**
 * Builds a typed state schema for an Axolotl-MP block with a single age value.
 * The caller supplies the exact client state name and palette order.
 */
final class AgeableBlockDefinitionFactory
{
    public const VANILLA_STATE_AGE = "age";
    public const VANILLA_STATE_GROWTH = "growth";
    public const MAX_SUPPORTED_AGE = Block::INTERNAL_STATE_DATA_MASK;

    private function __construct() {}

    /**
     * @template TBlock of Block&Ageable
     * @param class-string<TBlock> $className
     * @param \Closure(int): TBlock $factory
     * @param list<AgeableBlockState> $clientStateOrder
     * @return BlockDefinition<TBlock>
     */
    public static function create(
        string $identifier,
        string $agePropertyName,
        int $maxAge,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder, $maxAge);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->integer(
                $agePropertyName,
                range(0, $maxAge),
                static function (Ageable $block) use ($maxAge): int {
                    self::assertMaximumAge($block, $maxAge);
                    return $block->getAge();
                },
                static function (Ageable $block, int $age) use ($maxAge): void {
                    self::assertMaximumAge($block, $maxAge);
                    $block->setAge($age);
                },
            )
            ->clientStateOrder(array_map(
                static fn(AgeableBlockState $state): array => [$agePropertyName => $state->age],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<AgeableBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder, int $maxAge): array
    {
        if ($maxAge < 0 || $maxAge > self::MAX_SUPPORTED_AGE) {
            throw new InvalidArgumentException("Maximum block age exceeds the runtime block state capacity");
        }
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== $maxAge + 1) {
            throw new InvalidArgumentException("Ageable client state order must list every age from zero through the maximum exactly once");
        }

        $validated = [];
        $ages = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof AgeableBlockState || $state->age > $maxAge || isset($ages[$state->age])) {
                throw new InvalidArgumentException("Ageable client state order must list every age from zero through the maximum exactly once");
            }
            $ages[$state->age] = true;
            $validated[] = $state;
        }

        return $validated;
    }

    private static function assertMaximumAge(Ageable $block, int $maxAge): void
    {
        if ($block->getMaxAge() !== $maxAge) {
            throw new InvalidArgumentException(
                "Configured maximum age $maxAge does not match block maximum age " . $block->getMaxAge(),
            );
        }
    }
}
