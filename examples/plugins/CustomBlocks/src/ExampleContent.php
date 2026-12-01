<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomBlocks;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\BlockDefinition;
use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use pocketmine\block\Block;
use pocketmine\block\BlockIdentifier;
use pocketmine\inventory\CreativeCategory;

final class ExampleContent{
	public const BLOCK_ID = "customblocks:red_die";

	public static function register(BlockRegistry $blocks) : void{
		$blocks->register(new BlockDefinition(
			identifier: self::BLOCK_ID,
			factory: static fn(int $typeId) : RedDieBlock => new RedDieBlock(new BlockIdentifier($typeId)),
			palette: BlockPalette::fullCube(self::BLOCK_ID),
			creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION)
		));
	}
}
