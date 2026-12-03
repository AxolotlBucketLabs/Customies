<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\crafting;

use InvalidArgumentException;
use pocketmine\crafting\PotionContainerChangeRecipe;
use pocketmine\item\Item;
use pocketmine\world\format\io\GlobalItemDataHandlers;

final class PotionContainerChangeRecipeFactory
{
    public static function fromItems(Item $input, Item $ingredient, Item $output): PotionContainerChangeRecipe
    {
        if ($input->isNull() || $output->isNull()) {
            throw new InvalidArgumentException("Potion container-change input and output must be nonempty items");
        }

        $serializer = GlobalItemDataHandlers::getSerializer();

        return new PotionContainerChangeRecipe(
            $serializer->serializeType($input)->getName(),
            RecipeIngredientFactory::exact($ingredient),
            $serializer->serializeType($output)->getName(),
        );
    }
}
