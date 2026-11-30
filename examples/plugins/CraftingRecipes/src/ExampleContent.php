<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CraftingRecipes;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\crafting\CraftingManager;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\crafting\ShapedRecipe;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaItems;
use pocketmine\nbt\tag\CompoundTag;

final class ExampleContent{
	public const ITEM_ID = "craftingrecipes:custom_rod";

	public static function register(ItemRegistry $items, CraftingManager $craftingManager) : void{
		$items->register(
			self::ITEM_ID,
			static fn(int $typeId) : Item => new Item(new ItemIdentifier($typeId), "Custom Rod"),
			static fn(int $typeId, Item $item) : CompoundTag => CompoundTag::create()
				->setTag("components", CompoundTag::create()
					->setTag("item_properties", CompoundTag::create()
						->setTag("minecraft:icon", CompoundTag::create()->setTag("textures", CompoundTag::create()->setString("default", self::ITEM_ID)))))
				->setInt("id", $typeId)
				->setString("name", self::ITEM_ID),
			new CreativeInventoryInfo(CreativeCategory::NATURE)
		);
		$craftingManager->registerShapedRecipe(new ShapedRecipe(
			[" A ", " S ", " S "],
			[
				"A" => new ExactRecipeIngredient(VanillaItems::AMETHYST_SHARD()),
				"S" => new ExactRecipeIngredient(VanillaItems::STICK())
			],
			[$items->get(self::ITEM_ID)]
		));
	}
}
