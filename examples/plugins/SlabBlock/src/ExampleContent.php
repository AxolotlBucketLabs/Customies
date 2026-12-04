<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SlabBlock;

use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\SlabBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\utils\SlabType;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "slabblock:oak_slab";
    public const STATE_PROPERTY = "slabblock:slab_type";
    public const STATE_BOTTOM = SlabBlockDefinitionFactory::BOTTOM;
    public const STATE_TOP = SlabBlockDefinitionFactory::TOP;
    public const STATE_DOUBLE = SlabBlockDefinitionFactory::DOUBLE;
    public const MATERIAL_SIDE = "side";
    public const MATERIAL_TOP = "top";
    public const SIDE_TEXTURE = "slabblock:oak_slab_side";
    public const END_TEXTURE = "slabblock:oak_slab_end";
    public const GEOMETRY_BOTTOM = "geometry.slabblock.oak_slab_bottom";
    public const GEOMETRY_TOP = "geometry.slabblock.oak_slab_top";
    public const GEOMETRY_DOUBLE = "geometry.slabblock.oak_slab_double";

    public static function register(BlockRegistry $blocks): void
    {
        $materials = [
            self::MATERIAL_SIDE => BlockMaterialInstance::opaque(self::SIDE_TEXTURE),
            self::MATERIAL_TOP => BlockMaterialInstance::opaque(self::END_TEXTURE),
        ];

        $palette = BlockPalette::fullCube(self::SIDE_TEXTURE)
            ->withCustomGeometry(self::GEOMETRY_BOTTOM)
            ->withMaterialInstances($materials)
            ->withPermutations(
                BlockPermutation::when(BlockStateCondition::equals(self::STATE_PROPERTY, self::STATE_TOP))
                    ->withCustomGeometry(self::GEOMETRY_TOP),
                BlockPermutation::when(BlockStateCondition::equals(self::STATE_PROPERTY, self::STATE_DOUBLE))
                    ->withCustomGeometry(self::GEOMETRY_DOUBLE),
            );

        $blocks->register(SlabBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            statePropertyName: self::STATE_PROPERTY,
            className: OakSlab::class,
            factory: static fn(int $typeId): OakSlab => new OakSlab(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: [SlabType::BOTTOM, SlabType::TOP, SlabType::DOUBLE],
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }
}
