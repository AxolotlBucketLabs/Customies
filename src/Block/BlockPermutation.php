<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use AxolotlBucketLabs\Customies\Identifier;
use AxolotlBucketLabs\Customies\Internal\BlockGeometryComponent;
use AxolotlBucketLabs\Customies\Internal\BlockMaterialInstances;
use InvalidArgumentException;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\Tag;

/**
 * Builds one condition and component entry from captured custom block permutations.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/d718f59519ba9fc8e2264f4efebe91c696f52f8d/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.nbt
 */
final readonly class BlockPermutation
{
    private function __construct(
        private BlockStateCondition $condition,
        private CompoundTag $components,
    ) {}

    public static function when(BlockStateCondition $condition): self
    {
        return new self($condition, CompoundTag::create());
    }

    public function withComponent(string $identifier, Tag $value): self
    {
        Identifier::assertValid($identifier, allowVanillaNamespace: true);
        if ($this->components->getTag($identifier) !== null) {
            throw new InvalidArgumentException("Block permutation component $identifier is already defined");
        }

        $components = clone $this->components;
        $components->setTag($identifier, clone $value);

        return new self($this->condition, $components);
    }

    public function withTransformation(BlockTransformation $transformation): self
    {
        return $this->withComponent(BlockComponentId::TRANSFORMATION, $transformation->toNbt());
    }

    /**
     * Adds a captured custom geometry component to this permutation.
     * Client rendering is unverified.
     */
    public function withCustomGeometry(string $geometryIdentifier, string $culling = ""): self
    {
        return $this->withComponent(
            BlockComponentId::GEOMETRY,
            BlockGeometryComponent::toNbt($geometryIdentifier, $culling),
        );
    }

    /**
     * Adds captured material instances to this permutation.
     *
     * @param array<string, BlockMaterialInstance> $materials
     */
    public function withMaterialInstances(array $materials): self
    {
        return $this->withComponent(
            BlockComponentId::MATERIAL_INSTANCES,
            BlockMaterialInstances::toNbt($materials),
        );
    }

    public function toNbt(): CompoundTag
    {
        return CompoundTag::create()
            ->setString(BlockPaletteKey::CONDITION, $this->condition->toMolang())
            ->setTag(BlockPaletteKey::COMPONENTS, clone $this->components);
    }
}
