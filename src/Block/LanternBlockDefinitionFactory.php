<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use InvalidArgumentException;
use pocketmine\block\Lantern;

/**
 * Builds a state schema for Axolotl-MP's native lantern behavior.
 *
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/data/bedrock/block/convert/VanillaBlockMappings.php
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/block/Lantern.php
 */
final class LanternBlockDefinitionFactory
{
    public const VANILLA_STATE_HANGING = "hanging";

    private function __construct() {}

    /**
     * @template TLantern of Lantern
     * @param class-string<TLantern> $className
     * @param \Closure(int): TLantern $factory
     * @param list<LanternBlockState> $clientStateOrder
     * @return BlockDefinition<TLantern>
     */
    public static function create(
        string $identifier,
        string $hangingPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->boolean(
                $hangingPropertyName,
                static fn(Lantern $lantern): bool => $lantern->isHanging(),
                static function (Lantern $lantern, bool $hanging): void {
                    $lantern->setHanging($hanging);
                },
            )
            ->clientStateOrder(array_map(
                static fn(LanternBlockState $state): array => [$hangingPropertyName => $state->hanging],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<LanternBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== 2) {
            throw new InvalidArgumentException("Lantern client state order must contain both floor and ceiling states");
        }

        $validated = [];
        $states = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof LanternBlockState) {
                throw new InvalidArgumentException("Lantern client state order must contain LanternBlockState values");
            }
            if (isset($states[$state->hanging])) {
                throw new InvalidArgumentException("Lantern client state order must contain each hanging state exactly once");
            }
            $states[$state->hanging] = true;
            $validated[] = $state;
        }

        return $validated;
    }
}
