<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\LanternBlock;

use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\LanternBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\LanternBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "lanternblock:oak_lantern";
    public const HANGING_PROPERTY = "lanternblock:hanging";
    public const MATERIAL_FRAME = "frame";
    public const MATERIAL_CAP = "cap";
    public const TEXTURE_SIDE = "lanternblock:oak_lantern_side";
    public const TEXTURE_END = "lanternblock:oak_lantern_end";
    public const GEOMETRY_FLOOR = "geometry.lanternblock.oak_lantern_floor";
    public const GEOMETRY_HANGING = "geometry.lanternblock.oak_lantern_hanging";

    public static function register(BlockRegistry $blocks): void
    {
        $palette = BlockPalette::fullCube(self::TEXTURE_SIDE)
            ->withCustomGeometry(self::GEOMETRY_FLOOR)
            ->withMaterialInstances([
                self::MATERIAL_FRAME => BlockMaterialInstance::opaque(self::TEXTURE_SIDE),
                self::MATERIAL_CAP => BlockMaterialInstance::opaque(self::TEXTURE_END),
            ])
            ->withPermutations(
                BlockPermutation::when(BlockStateCondition::equals(self::HANGING_PROPERTY, true))
                    ->withCustomGeometry(self::GEOMETRY_HANGING),
            );

        $blocks->register(LanternBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            hangingPropertyName: self::HANGING_PROPERTY,
            className: OakLantern::class,
            factory: static fn(int $typeId): OakLantern => new OakLantern(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: LanternBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }
}
