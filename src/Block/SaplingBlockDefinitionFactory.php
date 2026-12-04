<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use InvalidArgumentException;
use pocketmine\block\Sapling;

/**
 * Builds a state schema for Axolotl-MP's native sapling behavior.
 *
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/data/bedrock/block/convert/VanillaBlockMappings.php
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/block/Sapling.php
 */
final class SaplingBlockDefinitionFactory
{
    public const VANILLA_STATE_AGE_BIT = "age_bit";

    private function __construct() {}

    /**
     * @template TSapling of Sapling
     * @param class-string<TSapling> $className
     * @param \Closure(int): TSapling $factory
     * @param list<SaplingBlockState> $clientStateOrder
     * @return BlockDefinition<TSapling>
     */
    public static function create(
        string $identifier,
        string $readyPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->boolean(
                $readyPropertyName,
                static fn(Sapling $sapling): bool => $sapling->isReady(),
                static function (Sapling $sapling, bool $ready): void {
                    $sapling->setReady($ready);
                },
            )
            ->clientStateOrder(array_map(
                static fn(SaplingBlockState $state): array => [$readyPropertyName => $state->ready],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<SaplingBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== 2) {
            throw new InvalidArgumentException("Sapling client state order must contain both unready and ready states");
        }

        $validated = [];
        $states = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof SaplingBlockState) {
                throw new InvalidArgumentException("Sapling client state order must contain SaplingBlockState values");
            }
            if (isset($states[$state->ready])) {
                throw new InvalidArgumentException("Sapling client state order must contain each ready state exactly once");
            }
            $states[$state->ready] = true;
            $validated[] = $state;
        }

        return $validated;
    }
}
