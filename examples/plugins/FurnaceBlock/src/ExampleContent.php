<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\FurnaceBlock;

use AxolotlBucketLabs\Customies\Block\BlockMaterialInstance;
use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockPaletteKey;
use AxolotlBucketLabs\Customies\Block\BlockPermutation;
use AxolotlBucketLabs\Customies\Block\BlockStateCondition;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Block\FurnaceBlockDefinitionFactory;
use AxolotlBucketLabs\Customies\Block\FurnaceBlockState;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\tile\NormalFurnace;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "furnaceblock:stone_furnace";
    public const FACING_PROPERTY = "furnaceblock:facing";
    public const LIT_PROPERTY = "furnaceblock:lit";
    public const TEXTURE_UNLIT = "furnaceblock:stone_furnace_unlit";
    public const TEXTURE_LIT = "furnaceblock:stone_furnace_lit";

    public static function register(BlockRegistry $blocks): void
    {
        $palette = BlockPalette::fullCube(self::TEXTURE_UNLIT)
            ->withPermutations(
                BlockPermutation::when(BlockStateCondition::equals(self::LIT_PROPERTY, true))
                    ->withMaterialInstances([
                        BlockPaletteKey::WILDCARD_FACE => BlockMaterialInstance::opaque(self::TEXTURE_LIT),
                    ]),
            );

        $blocks->register(FurnaceBlockDefinitionFactory::create(
            identifier: self::BLOCK_ID,
            facingPropertyName: self::FACING_PROPERTY,
            litPropertyName: self::LIT_PROPERTY,
            className: StoneFurnace::class,
            factory: static fn(int $typeId): StoneFurnace => new StoneFurnace(new BlockIdentifier($typeId, NormalFurnace::class)),
            palette: $palette,
            clientStateOrder: FurnaceBlockState::all(),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }
}
