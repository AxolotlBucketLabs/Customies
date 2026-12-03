<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Farmland;

/**
 * Builds a state schema for Axolotl-MP's native farmland behavior.
 * The caller supplies the client state order declared by the resource pack.
 */
final class FarmlandBlockDefinitionFactory
{
    public const VANILLA_STATE_MOISTURIZED_AMOUNT = "moisturized_amount";

    private function __construct() {}

    /**
     * @template TFarmland of Farmland
     * @param class-string<TFarmland> $className
     * @param \Closure(int): TFarmland $factory
     * @param list<FarmlandBlockState> $clientStateOrder
     * @return BlockDefinition<TFarmland>
     */
    public static function create(
        string $identifier,
        string $wetnessPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->integer(
                $wetnessPropertyName,
                range(0, Farmland::MAX_WETNESS),
                static fn(Farmland $farmland): int => $farmland->getWetness(),
                static function (Farmland $farmland, int $wetness): void {
                    $farmland->setWetness($wetness);
                },
            )
            ->clientStateOrder(array_map(
                static fn(FarmlandBlockState $state): array => [$wetnessPropertyName => $state->wetness],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<FarmlandBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== Farmland::MAX_WETNESS + 1) {
            throw new InvalidArgumentException("Farmland client state order must list every wetness value from zero through the maximum exactly once");
        }

        $validated = [];
        $wetnessValues = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof FarmlandBlockState || isset($wetnessValues[$state->wetness])) {
                throw new InvalidArgumentException("Farmland client state order must list every wetness value from zero through the maximum exactly once");
            }
            $wetnessValues[$state->wetness] = true;
            $validated[] = $state;
        }

        return $validated;
    }
}
