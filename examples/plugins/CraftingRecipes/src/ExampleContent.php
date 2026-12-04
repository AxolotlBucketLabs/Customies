<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CraftingRecipes;

use AxolotlBucketLabs\Customies\CreativeInventoryInfo;
use AxolotlBucketLabs\Customies\ItemComponents;
use AxolotlBucketLabs\Customies\ItemDefinition;
use AxolotlBucketLabs\Customies\ItemTagId;
use AxolotlBucketLabs\Customies\crafting\RecipeIngredientFactory;
use AxolotlBucketLabs\Customies\crafting\ShapedRecipeFactory;
use AxolotlBucketLabs\Customies\crafting\ShapelessRecipeFactory;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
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
        $craftingManager->registerShapedRecipe(ShapedRecipeFactory::fromGrid([
            [VanillaItems::AIR(), VanillaItems::AMETHYST_SHARD(), VanillaItems::AIR()],
            [VanillaItems::AIR(), VanillaItems::STICK(), VanillaItems::AIR()],
            [VanillaItems::AIR(), VanillaItems::STICK(), VanillaItems::AIR()],
        ], [$items->get(self::ITEM_ID)]));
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
