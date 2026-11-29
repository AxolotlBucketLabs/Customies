<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomBlocks;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use pocketmine\block\Block;
use pocketmine\block\BlockIdentifier;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\inventory\CreativeCategory;
use pocketmine\nbt\tag\CompoundTag;

final class ExampleContent{
	public const BLOCK_ID = "customblocks:red_die";

	public static function register(BlockRegistry $blocks) : void{
		$state = BlockStateData::current(self::BLOCK_ID, []);
		$blocks->register(
			self::BLOCK_ID,
					static fn(int $typeId) : Block => new RedDieBlock(new BlockIdentifier($typeId)),
			static fn(Block $block) : BlockStateData => BlockStateData::current(self::BLOCK_ID, []),
					static fn(int $typeId, BlockStateReader $state) : Block => new RedDieBlock(new BlockIdentifier($typeId)),
			self::paletteData(),
			[$state],
			new CreativeInventoryInfo(CreativeCategory::NATURE)
		);
	}

	private static function paletteData() : CompoundTag{
		return CompoundTag::create()
			->setTag("components", CompoundTag::create()
				->setString("minecraft:geometry", "minecraft:geometry.full_block")
				->setTag("minecraft:material_instances", CompoundTag::create()
					->setTag("*", CompoundTag::create()
						->setString("texture", self::BLOCK_ID)
						->setString("render_method", "opaque"))));
	}
}
