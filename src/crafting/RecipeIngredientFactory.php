<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\crafting;

use pocketmine\block\Block;
use pocketmine\crafting\ExactRecipeIngredient;
use pocketmine\item\Item;

final class RecipeIngredientFactory
{
    public static function exact(Item|Block $source): ExactRecipeIngredient
    {
        return new ExactRecipeIngredient($source instanceof Block ? $source->asItem() : $source);
    }
}
