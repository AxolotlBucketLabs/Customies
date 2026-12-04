<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use InvalidArgumentException;
use pocketmine\block\Furnace;

/**
 * Builds a state schema for Axolotl-MP's native furnace facing and lit properties.
 * The caller supplies the client state order declared by the resource pack.
 *
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/block/Furnace.php
 * @see https://github.com/axolotl-pm/PocketMine-MP/blob/6726c0e7ce7d7162fd19a7a5c18b461690fb56dd/src/data/bedrock/block/convert/VanillaBlockMappings.php
 */
final class FurnaceBlockDefinitionFactory
{
    private function __construct() {}

    /**
     * @template TFurnace of Furnace
     * @param class-string<TFurnace> $className
     * @param \Closure(int): TFurnace $factory
     * @param list<FurnaceBlockState> $clientStateOrder
     * @return BlockDefinition<TFurnace>
     */
    public static function create(
        string $identifier,
        string $facingPropertyName,
        string $litPropertyName,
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
                static fn(Furnace $furnace): int => $furnace->getFacing(),
                static function (Furnace $furnace, int $facing): void {
                    $furnace->setFacing($facing);
                },
            )
            ->lightable($litPropertyName)
            ->clientStateOrder(array_map(
                static fn(FurnaceBlockState $state): array => [
                    $facingPropertyName => HorizontalFacingStateValue::fromNativeFacing($state->facing),
                    $litPropertyName => $state->lit,
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<FurnaceBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== 8) {
            throw new InvalidArgumentException("Furnace client state order must contain all eight facing and lit combinations");
        }

        $validated = [];
        $states = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof FurnaceBlockState) {
                throw new InvalidArgumentException("Furnace client state order must contain FurnaceBlockState values");
            }
            $key = $state->facing . ":" . (int) $state->lit;
            if (isset($states[$key])) {
                throw new InvalidArgumentException("Furnace client state order must contain each facing and lit combination exactly once");
            }
            $states[$key] = true;
            $validated[] = $state;
        }

        return $validated;
    }
}
