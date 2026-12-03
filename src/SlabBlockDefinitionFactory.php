<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use InvalidArgumentException;
use pocketmine\block\Slab;
use pocketmine\block\utils\SlabType;

/**
 * Builds a block definition that maps Axolotl-MP's native slab states to one client string property.
 * The caller supplies the client state order to match the resource-pack block definition.
 */
final class SlabBlockDefinitionFactory
{
    public const BOTTOM = "bottom";
    public const TOP = "top";
    public const DOUBLE = "double";

    private function __construct() {}

    /**
     * @template TSlab of Slab
     * @param class-string<TSlab> $className
     * @param \Closure(int): TSlab $factory
     * @param list<SlabType> $clientStateOrder
     * @return BlockDefinition<TSlab>
     */
    public static function create(
        string $identifier,
        string $statePropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->string(
                $statePropertyName,
                [self::BOTTOM, self::TOP, self::DOUBLE],
                static fn(Slab $slab): string => self::stateValue($slab->getSlabType()),
                static function (Slab $slab, string $value): void {
                    $slab->setSlabType(self::slabType($value));
                },
            )
            ->clientStateOrder(array_map(
                static function (SlabType $slabType) use ($statePropertyName): array {
                    return [$statePropertyName => self::stateValue($slabType)];
                },
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    private static function stateValue(SlabType $slabType): string
    {
        return match ($slabType) {
            SlabType::BOTTOM => self::BOTTOM,
            SlabType::TOP => self::TOP,
            SlabType::DOUBLE => self::DOUBLE,
        };
    }

    /**
     * @return non-empty-list<SlabType>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || $clientStateOrder === []) {
            throw new InvalidArgumentException("Slab client state order must be a nonempty list");
        }

        $validated = [];
        foreach ($clientStateOrder as $slabType) {
            if (!$slabType instanceof SlabType) {
                throw new InvalidArgumentException("Slab client state order must contain SlabType values");
            }
            $validated[] = $slabType;
        }
        return $validated;
    }

    private static function slabType(string $value): SlabType
    {
        return match ($value) {
            self::BOTTOM => SlabType::BOTTOM,
            self::TOP => SlabType::TOP,
            self::DOUBLE => SlabType::DOUBLE,
            default => throw new InvalidArgumentException("Unknown slab state value $value"),
        };
    }
}
