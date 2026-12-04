<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\crafting;

use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\crafting\RecipeIngredient;
use pocketmine\crafting\ShapelessRecipe;
use pocketmine\crafting\ShapelessRecipeType;
use pocketmine\item\Item;

final class ShapelessRecipeFactory
{
    private const MAX_INGREDIENTS = 9;

    /**
     * @param list<Item|Block|RecipeIngredient> $ingredients
     * @param list<Item> $results
     */
    public static function fromIngredients(
        array $ingredients,
        array $results,
        ShapelessRecipeType $type = ShapelessRecipeType::CRAFTING,
    ): ShapelessRecipe {
        if ($ingredients === [] || count($ingredients) > self::MAX_INGREDIENTS) {
            throw new InvalidArgumentException("A shapeless recipe must have between 1 and " . self::MAX_INGREDIENTS . " ingredients");
        }
        if ($results === []) {
            throw new InvalidArgumentException("A shapeless recipe must have at least one result item");
        }
        self::assertResultItems($results);

        $recipeIngredients = [];
        foreach ($ingredients as $ingredient) {
            if ($ingredient instanceof Block || $ingredient instanceof Item) {
                $recipeIngredients[] = RecipeIngredientFactory::exact($ingredient);
            } elseif ($ingredient instanceof RecipeIngredient) {
                $recipeIngredients[] = $ingredient;
            } else {
                throw new InvalidArgumentException("Shapeless recipe ingredients must be items, blocks, or recipe ingredients");
            }
        }
        foreach ($results as $result) {
            if ($result->isNull()) {
                throw new InvalidArgumentException("Shapeless recipe results must be nonempty items");
            }
        }

        return new ShapelessRecipe($recipeIngredients, $results, $type);
    }

    private static function assertResultItems(mixed $results): void
    {
        if (!is_array($results) || !array_is_list($results)) {
            throw new InvalidArgumentException("Shapeless recipe results must be a list");
        }
        foreach ($results as $result) {
            if (!$result instanceof Item) {
                throw new InvalidArgumentException("Shapeless recipe results must contain only items");
            }
        }
    }
}
