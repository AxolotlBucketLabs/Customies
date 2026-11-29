<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\Showcase;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use AxolotlBucketLabs\Customies\registry\EntityRegistry;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\block\Block;
use pocketmine\block\BlockIdentifier;
use pocketmine\crafting\CraftingManager;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\ShapedRecipe;
use pocketmine\data\bedrock\block\BlockStateData;
use pocketmine\data\bedrock\block\convert\BlockStateReader;
use pocketmine\entity\Entity;
use pocketmine\entity\EntityDataHelper;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\ByteTag;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;
use pocketmine\world\World;

final class ShowcaseContent{
	public const CRYSTAL_FRAGMENT = "showcase:crystal_fragment";
	public const BERRY_TART = "showcase:berry_tart";
	public const FIELD_PICKAXE = "showcase:field_pickaxe";
	public const CRYSTAL_ORE = "showcase:crystal_ore";
	public const GUIDE = "showcase:guide";
	private const CHARGED_PROPERTY = "showcase:charged";
	private const ORE_GROUP = "itemGroup.name.ore";
	private const FOOD_GROUP = "itemGroup.name.rawFood";

	public static function register(ItemRegistry $items, BlockRegistry $blocks, EntityRegistry $entities, CraftingManager $craftingManager) : void{
		$items->register(
			self::CRYSTAL_FRAGMENT,
			static fn(int $typeId) : Item => new Item(new ItemIdentifier($typeId), "Crystal Fragment"),
			static fn(int $typeId, Item $item) : CompoundTag => self::itemData($typeId, self::CRYSTAL_FRAGMENT, "showcase:crystal_fragment"),
			new CreativeInventoryInfo(CreativeCategory::NATURE, self::ORE_GROUP)
		);
		$items->register(
			self::BERRY_TART,
			static fn(int $typeId) : Item => new ShowcaseBerryTart(new ItemIdentifier($typeId)),
			static fn(int $typeId, Item $item) : CompoundTag => self::itemData($typeId, self::BERRY_TART, "showcase:berry_tart"),
			new CreativeInventoryInfo(CreativeCategory::NATURE, self::FOOD_GROUP)
		);
		$items->register(
			self::FIELD_PICKAXE,
			static fn(int $typeId) : Item => new ShowcasePickaxe(new ItemIdentifier($typeId)),
			static fn(int $typeId, Item $item) : CompoundTag => self::itemData($typeId, self::FIELD_PICKAXE, "showcase:field_pickaxe"),
			new CreativeInventoryInfo(CreativeCategory::EQUIPMENT)
		);

		$blocks->register(
			self::CRYSTAL_ORE,
			static fn(int $typeId) : Block => new ShowcaseCrystalOre(new BlockIdentifier($typeId)),
			static fn(Block $block) : BlockStateData => BlockStateData::current(self::CRYSTAL_ORE, [
				self::CHARGED_PROPERTY => new ByteTag($block instanceof ShowcaseCrystalOre && $block->isCharged() ? 1 : 0)
			]),
			static fn(int $typeId, BlockStateReader $state) : Block => new ShowcaseCrystalOre(
				new BlockIdentifier($typeId),
				$state->readBool(self::CHARGED_PROPERTY)
			),
			self::blockPaletteData(),
			[
				BlockStateData::current(self::CRYSTAL_ORE, [self::CHARGED_PROPERTY => new ByteTag(0)]),
				BlockStateData::current(self::CRYSTAL_ORE, [self::CHARGED_PROPERTY => new ByteTag(1)])
			],
			new CreativeInventoryInfo(CreativeCategory::NATURE, self::ORE_GROUP)
		);

		$entities->register(
			self::GUIDE,
			"",
			ShowcaseGuideEntity::class,
			static fn(World $world, CompoundTag $nbt) : Entity => new ShowcaseGuideEntity(EntityDataHelper::parseLocation($nbt, $world), $nbt),
			[self::GUIDE]
		);

		$craftingManager->registerShapedRecipe(new ShapedRecipe(
			["Q"],
			["Q" => new ExactRecipeIngredient(VanillaItems::AMETHYST_SHARD())],
			[$items->get(self::CRYSTAL_FRAGMENT)]
		));
	}

	private static function itemData(int $typeId, string $identifier, string $texture) : CompoundTag{
		return CompoundTag::create()
			->setTag("components", CompoundTag::create()
				->setTag("minecraft:icon", CompoundTag::create()->setString("texture", $texture)))
			->setInt("id", $typeId)
			->setString("name", $identifier);
	}

	private static function blockPaletteData() : CompoundTag{
		return CompoundTag::create()
			->setTag("components", CompoundTag::create()
				->setString("minecraft:geometry", "minecraft:geometry.full_block")
				->setTag("minecraft:material_instances", CompoundTag::create()
					->setTag("*", CompoundTag::create()
						->setString("texture", "showcase:crystal_ore")
						->setString("render_method", "opaque"))))
			->setTag("properties", new ListTag([
				CompoundTag::create()
					->setString("name", self::CHARGED_PROPERTY)
					->setTag("enum", new ListTag([new ByteTag(0), new ByteTag(1)]))
			]));
	}
}
