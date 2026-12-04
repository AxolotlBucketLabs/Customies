<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use pocketmine\block\Crops;

/**
 * Builds a typed definition for an Axolotl-MP crop block.
 */
final class CropBlockDefinitionFactory
{
    private function __construct() {}

    /**
     * @template TCrop of Crops
     * @param class-string<TCrop> $className
     * @param \Closure(int): TCrop $factory
     * @param list<AgeableBlockState>|null $clientStateOrder
     * @return BlockDefinition<TCrop>
     */
    public static function create(
        string $identifier,
        string $agePropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        ?array $clientStateOrder = null,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        return AgeableBlockDefinitionFactory::create(
            identifier: $identifier,
            agePropertyName: $agePropertyName,
            maxAge: Crops::MAX_AGE,
            className: $className,
            factory: $factory,
            palette: $palette,
            clientStateOrder: $clientStateOrder ?? AgeableBlockState::all(Crops::MAX_AGE),
            creativeInfo: $creativeInfo,
        );
    }
}
