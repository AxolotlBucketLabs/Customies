<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use InvalidArgumentException;
use pocketmine\block\Leaves;

/**
 * Maps Axolotl-MP leaf decay state to the matching Bedrock palette states.
 *
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/data/bedrock/block/convert/VanillaBlockMappings.php
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/block/Leaves.php
 */
final class LeavesBlockDefinitionFactory
{
    public const VANILLA_STATE_PERSISTENT_BIT = "persistent_bit";
    public const VANILLA_STATE_UPDATE_BIT = "update_bit";

    private function __construct() {}

    /**
     * @template TLeaves of Leaves
     * @param class-string<TLeaves> $className
     * @param \Closure(int): TLeaves $factory
     * @param list<LeavesBlockState> $clientStateOrder
     * @return BlockDefinition<TLeaves>
     */
    public static function create(
        string $identifier,
        string $persistentPropertyName,
        string $updatePropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->boolean(
                $persistentPropertyName,
                static fn(Leaves $leaves): bool => $leaves->isNoDecay(),
                static function (Leaves $leaves, bool $persistent): void {
                    $leaves->setNoDecay($persistent);
                },
            )
            ->boolean(
                $updatePropertyName,
                static fn(Leaves $leaves): bool => $leaves->isCheckDecay(),
                static function (Leaves $leaves, bool $update): void {
                    $leaves->setCheckDecay($update);
                },
            )
            ->clientStateOrder(array_map(
                static fn(LeavesBlockState $state): array => [
                    $persistentPropertyName => $state->persistent,
                    $updatePropertyName => $state->update,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<LeavesBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== 4) {
            throw new InvalidArgumentException("Leaves client state order must contain all four persistent and update combinations");
        }

        $validated = [];
        $states = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof LeavesBlockState) {
                throw new InvalidArgumentException("Leaves client state order must contain LeavesBlockState values");
            }
            $key = ($state->persistent ? "1" : "0") . ($state->update ? "1" : "0");
            if (isset($states[$key])) {
                throw new InvalidArgumentException("Leaves client state order must contain each persistent and update combination exactly once");
            }
            $states[$key] = true;
            $validated[] = $state;
        }

        return $validated;
    }
}
