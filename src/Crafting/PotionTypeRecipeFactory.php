<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Crafting;

use InvalidArgumentException;
use pocketmine\crafting\PotionTypeRecipe;
use pocketmine\item\Item;

final class PotionTypeRecipeFactory
{
    public static function fromItems(Item $input, Item $ingredient, Item $output): PotionTypeRecipe
    {
        if ($output->isNull()) {
            throw new InvalidArgumentException("Potion recipe output must be a nonempty item");
        }

        return new PotionTypeRecipe(
            RecipeIngredientFactory::exact($input),
            RecipeIngredientFactory::exact($ingredient),
            $output,
        );
    }
}
