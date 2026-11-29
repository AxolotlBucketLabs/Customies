<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\BlockPermutations;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use pocketmine\block\Block;
use pocketmine\block\BlockIdentifier;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\inventory\CreativeCategory;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;

final class ExampleContent{
	public const BLOCK_ID = "blockpermutations:numbered_die";
	private const CHARGED_PROPERTY = "blockpermutations:charged";

	public static function register(BlockRegistry $blocks) : void{
		$states = [
			BlockStateData::current(self::BLOCK_ID, [self::CHARGED_PROPERTY => new ByteTag(0)]),
			BlockStateData::current(self::BLOCK_ID, [self::CHARGED_PROPERTY => new ByteTag(1)])
		];
		$blocks->register(
			self::BLOCK_ID,
			static fn(int $typeId) : Block => new NumberedDie(new BlockIdentifier($typeId)),
			static function(Block $block) : BlockStateData{
				if(!$block instanceof NumberedDie){
					throw new \LogicException("The numbered die serializer received the wrong block class");
				}
				return BlockStateData::current(self::BLOCK_ID, [
					self::CHARGED_PROPERTY => new ByteTag($block->isCharged() ? 1 : 0)
				]);
			},
			static fn(int $typeId, BlockStateReader $state) : Block => new NumberedDie(
				new BlockIdentifier($typeId),
				$state->readBool(self::CHARGED_PROPERTY)
			),
			self::paletteData(),
			$states,
			new CreativeInventoryInfo(CreativeCategory::NATURE)
		);
	}

	private static function paletteData() : CompoundTag{
		return CompoundTag::create()
			->setTag("components", CompoundTag::create()
				->setString("minecraft:geometry", "minecraft:geometry.full_block")
				->setTag("minecraft:material_instances", CompoundTag::create()
					->setTag("up", self::face("blockpermutations:die_1"))
					->setTag("down", self::face("blockpermutations:die_6"))
					->setTag("north", self::face("blockpermutations:die_2"))
					->setTag("south", self::face("blockpermutations:die_5"))
					->setTag("east", self::face("blockpermutations:die_3"))
					->setTag("west", self::face("blockpermutations:die_4"))))
			->setTag("properties", new ListTag([
				CompoundTag::create()
					->setString("name", self::CHARGED_PROPERTY)
					->setTag("enum", new ListTag([new ByteTag(0), new ByteTag(1)]))
			]));
	}

	private static function face(string $texture) : CompoundTag{
		return CompoundTag::create()
			->setString("texture", $texture)
			->setString("render_method", "opaque");
	}
}
