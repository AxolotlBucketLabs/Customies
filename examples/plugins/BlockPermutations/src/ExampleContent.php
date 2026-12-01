<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\BlockPermutations;

use AxolotlBucketLabs\Customies\BlockDefinition;
use AxolotlBucketLabs\Customies\BlockPalette;
use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use LogicException;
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
		$blocks->register(new BlockDefinition(
			identifier: self::BLOCK_ID,
			factory: static fn(int $typeId) : NumberedDie => new NumberedDie(new BlockIdentifier($typeId)),
			serializeState: static function(Block $block) : BlockStateData{
				if(!$block instanceof NumberedDie){
					throw new LogicException("The numbered die serializer received the wrong block class");
				}
				return BlockStateData::current(self::BLOCK_ID, [
					self::CHARGED_PROPERTY => new ByteTag($block->isCharged() ? 1 : 0)
				]);
			},
			deserializeState: static fn(int $typeId, BlockStateReader $state) : NumberedDie => new NumberedDie(
				new BlockIdentifier($typeId),
				$state->readBool(self::CHARGED_PROPERTY)
			),
			palette: BlockPalette::fromNbt(self::paletteData()),
			clientStateOrder: $states,
			creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::CONSTRUCTION)
		));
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
