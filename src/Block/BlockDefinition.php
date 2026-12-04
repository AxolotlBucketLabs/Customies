<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use pocketmine\block\Block;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;

/**
 * @template TBlock of Block
 */
final class BlockDefinition
{
    /**
     * @param \Closure(int) : TBlock $factory
     * @param (\Closure(Block) : BlockStateData)|null $serializeState
     * @param (\Closure(int, BlockStateReader) : Block)|null $deserializeState
     * @param list<BlockStateData>|null $clientStateOrder
     */
    public function __construct(
        public readonly string $identifier,
        public readonly \Closure $factory,
        public readonly BlockPalette $palette,
        public readonly ?\Closure $serializeState = null,
        public readonly ?\Closure $deserializeState = null,
        public readonly ?array $clientStateOrder = null,
        public readonly ?CreativeInventoryInfo $creativeInfo = null,
    ) {
        if (($serializeState === null) !== ($deserializeState === null)) {
            throw new \InvalidArgumentException("Custom block state serialization requires both serializeState and deserializeState callbacks");
        }
        if ($serializeState === null && $clientStateOrder !== null) {
            throw new \InvalidArgumentException("A single-state block does not need a client state order");
        }
    }

    /**
     * @template TFullCube of Block
     * @param \Closure(int) : TFullCube $factory
     * @return self<TFullCube>
     */
    public static function fullCube(
        string $identifier,
        \Closure $factory,
        ?CreativeInventoryInfo $creativeInfo = null,
        ?string $textureKey = null,
    ): self {
        return new self(
            identifier: $identifier,
            factory: $factory,
            palette: BlockPalette::fullCube($textureKey ?? $identifier),
            creativeInfo: $creativeInfo,
        );
    }

    /**
     * @template TCustomGeometryBlock of Block
     * @param \Closure(int) : TCustomGeometryBlock $factory
     * @param array<string, BlockMaterialInstance> $materials
     * @return self<TCustomGeometryBlock>
     */
    public static function customGeometry(
        string $identifier,
        \Closure $factory,
        string $geometryIdentifier,
        array $materials,
        string $culling = "",
        ?CreativeInventoryInfo $creativeInfo = null,
    ): self {
        return new self(
            identifier: $identifier,
            factory: $factory,
            palette: BlockPalette::customGeometry($geometryIdentifier, $materials, $culling),
            creativeInfo: $creativeInfo,
        );
    }
}
