<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\BlockPermutations;

use AxolotlBucketLabs\Customies\Block\BlockPalette;
use AxolotlBucketLabs\Customies\Block\BlockStateSchema;
use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Registry\BlockRegistry;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent
{
    public const BLOCK_ID = "blockpermutations:numbered_die";
    private const CHARGED_PROPERTY = "blockpermutations:charged";

    public static function register(BlockRegistry $blocks): void
    {
        $schema = BlockStateSchema::create(
            self::BLOCK_ID,
            NumberedDie::class,
            static fn(int $typeId): NumberedDie => new NumberedDie(new BlockIdentifier($typeId)),
        )->boolean(
            self::CHARGED_PROPERTY,
            static fn(NumberedDie $block): bool => $block->isCharged(),
            static function (NumberedDie $block, bool $charged): void {
                $block->setCharged($charged);
            },
        )->clientStateOrder([
            [self::CHARGED_PROPERTY => false],
            [self::CHARGED_PROPERTY => true],
        ]);

        $blocks->register($schema->definition(
            BlockPalette::fullCubeFaces(
                up: "blockpermutations:die_1",
                down: "blockpermutations:die_6",
                north: "blockpermutations:die_2",
                south: "blockpermutations:die_5",
                east: "blockpermutations:die_3",
                west: "blockpermutations:die_4",
            ),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION),
        ));
    }
}
