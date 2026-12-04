<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\block\utils\PillarRotation;
use pocketmine\data\bedrock\block\BlockStateNames;
use pocketmine\data\bedrock\block\BlockStateStringValues;
use pocketmine\math\Axis;

/** Builds a state schema for Axolotl-MP blocks that expose native pillar rotation. */
final class PillarBlockDefinitionFactory
{
    public const VANILLA_STATE_PILLAR_AXIS = BlockStateNames::PILLAR_AXIS;
    public const AXIS_X = BlockStateStringValues::PILLAR_AXIS_X;
    public const AXIS_Y = BlockStateStringValues::PILLAR_AXIS_Y;
    public const AXIS_Z = BlockStateStringValues::PILLAR_AXIS_Z;

    private function __construct() {}

    /**
     * @template TBlock of Block&PillarRotation
     * @param class-string<TBlock> $className
     * @param \Closure(int): TBlock $factory
     * @param list<PillarBlockState> $clientStateOrder
     * @return BlockDefinition<TBlock>
     */
    public static function create(
        string $identifier,
        string $axisPropertyName,
        string $className,
        \Closure $factory,
        BlockPalette $palette,
        array $clientStateOrder,
        ?CreativeInventoryInfo $creativeInfo = null,
    ): BlockDefinition {
        $clientStateOrder = self::validateClientStateOrder($clientStateOrder);

        $schema = BlockStateSchema::create($identifier, $className, $factory)
            ->string(
                $axisPropertyName,
                [self::AXIS_X, self::AXIS_Y, self::AXIS_Z],
                static fn(PillarRotation $block): string => self::serializeAxis($block->getAxis()),
                static function (PillarRotation $block, string $value): void {
                    $block->setAxis(self::deserializeAxis($value));
                },
            )
            ->clientStateOrder(array_map(
                static fn(PillarBlockState $state): array => [
                    $axisPropertyName => self::serializeAxis($state->axis),
                ],
                $clientStateOrder,
            ));

        return $schema->definition($palette, $creativeInfo);
    }

    /**
     * @return non-empty-list<PillarBlockState>
     */
    private static function validateClientStateOrder(mixed $clientStateOrder): array
    {
        if (!is_array($clientStateOrder) || !array_is_list($clientStateOrder) || count($clientStateOrder) !== 3) {
            throw new InvalidArgumentException("Pillar client state order must contain all three axes");
        }

        $validated = [];
        $axes = [];
        foreach ($clientStateOrder as $state) {
            if (!$state instanceof PillarBlockState) {
                throw new InvalidArgumentException("Pillar client state order must contain PillarBlockState values");
            }
            if (isset($axes[$state->axis])) {
                throw new InvalidArgumentException("Pillar client state order must contain each axis exactly once");
            }
            $axes[$state->axis] = true;
            $validated[] = $state;
        }

        return $validated;
    }

    private static function serializeAxis(int $axis): string
    {
        return match ($axis) {
            Axis::X => self::AXIS_X,
            Axis::Y => self::AXIS_Y,
            Axis::Z => self::AXIS_Z,
            default => throw new InvalidArgumentException("Unsupported pillar axis $axis"),
        };
    }

    private static function deserializeAxis(string $value): int
    {
        return match ($value) {
            self::AXIS_X => Axis::X,
            self::AXIS_Y => Axis::Y,
            self::AXIS_Z => Axis::Z,
            default => throw new InvalidArgumentException("Unsupported pillar axis value $value"),
        };
    }
}
