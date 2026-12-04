<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Crafting;

use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\crafting\FurnaceRecipe;
use pocketmine\crafting\RecipeIngredient;
use pocketmine\item\Item;

final class FurnaceRecipeFactory
{
    public static function fromIngredient(Item|Block|RecipeIngredient $ingredient, Item $result): FurnaceRecipe
    {
        if ($result->isNull()) {
            throw new InvalidArgumentException("Furnace recipe result must be a nonempty item");
        }

        if ($ingredient instanceof Block || $ingredient instanceof Item) {
            $input = $ingredient instanceof Block ? $ingredient->asItem() : $ingredient;
            if ($input->isNull()) {
                throw new InvalidArgumentException("Furnace recipe ingredient must be a nonempty item or block");
            }
            $ingredient = RecipeIngredientFactory::exact($input);
        }

        return new FurnaceRecipe($result, $ingredient);
    }
}
