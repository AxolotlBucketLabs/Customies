<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CraftingRecipes;

use AxolotlBucketLabs\Customies\Item\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\Item\ItemComponents;
use AxolotlBucketLabs\Customies\Item\ItemDefinition;
use AxolotlBucketLabs\Customies\Item\ItemTagId;
use AxolotlBucketLabs\Customies\Crafting\RecipeIngredientFactory;
use AxolotlBucketLabs\Customies\Crafting\ShapedRecipeFactory;
use AxolotlBucketLabs\Customies\Crafting\ShapelessRecipeFactory;
use AxolotlBucketLabs\Customies\Registry\ItemRegistry;
use pocketmine\crafting\CraftingManager;
use pocketmine\inventory\CreativeCategory;
use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;
use pocketmine\item\VanillaItems;

final class ExampleContent
{
    public const ITEM_ID = "craftingrecipes:custom_rod";

    public static function register(ItemRegistry $items, CraftingManager $craftingManager): void
    {
        $items->register(new ItemDefinition(
            identifier: self::ITEM_ID,
            factory: static fn(int $typeId): Item => new Item(new ItemIdentifier($typeId), "Custom Rod"),
            components: ItemComponents::create()->icon(self::ITEM_ID),
            creativeInfo: new CreativeInventoryInfo(category: CreativeCategory::ITEMS),
        ));
        $craftingManager->registerShapedRecipe(ShapedRecipeFactory::fromPattern(
            [" A ", " S ", " S "],
            [
                "A" => VanillaItems::AMETHYST_SHARD(),
                "S" => VanillaItems::STICK(),
            ],
            [$items->get(self::ITEM_ID)],
        ));
        $craftingManager->registerShapelessRecipe(ShapelessRecipeFactory::fromIngredients(
            [VanillaItems::AMETHYST_SHARD(), VanillaItems::STICK()],
            [$items->get(self::ITEM_ID)],
        ));
        $craftingManager->registerShapelessRecipe(ShapelessRecipeFactory::fromIngredients(
            [RecipeIngredientFactory::byItemTag(ItemTagId::PLANKS), VanillaItems::AMETHYST_SHARD()],
            [$items->get(self::ITEM_ID)],
        ));
    }
}
