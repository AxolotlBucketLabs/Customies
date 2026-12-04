<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SaplingBlock;

use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use AxolotlBucketLabs\Customies\Block\SaplingBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\SaplingBlockState;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = OakSapling::IDENTIFIER;
    public const READY_PROPERTY = OakSapling::READY_PROPERTY;
    public const TEXTURE_UNREADY = "saplingblock:oak_sapling_unready";
    public const TEXTURE_READY = "saplingblock:oak_sapling_ready";

    private const GEOMETRY = "geometry.saplingblock.oak_sapling";
    public const MATERIAL = "sapling";

    public static function register(BlockRegistry $blocks): void
    {
        $palette = BlockPalette::fullCube(self::TEXTURE_UNREADY)
            ->withCustomGeometry(self::GEOMETRY)
            ->withMaterialInstances([
                self::MATERIAL => BlockMaterialInstance::alphaTestSingleSided(self::TEXTURE_UNREADY),
            ])
            ->withPermutations(
                BlockPermutation::when(BlockStateCondition::equals(self::READY_PROPERTY, true))
                    ->withMaterialInstances([
                        self::MATERIAL => BlockMaterialInstance::alphaTestSingleSided(self::TEXTURE_READY),
                    ]),
            );

        $blocks->register(SaplingBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            readyPropertyName: self::READY_PROPERTY,
            className: OakSapling::class,
            factory: static fn(int $typeId): OakSapling => new OakSapling(new BlockIdentifier($typeId)),
            palette: $palette,
            clientStateOrder: SaplingBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::NATURE),
        ));
    }
}
