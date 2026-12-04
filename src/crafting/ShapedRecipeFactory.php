<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\crafting;

use InvalidArgumentException;
use pocketmine\block\Block;
use pocketmine\crafting\RecipeIngredient;
use pocketmine\crafting\ShapedRecipe;
use pocketmine\item\Item;

use function count;
use function max;
use function min;
use function ord;

final class ShapedRecipeFactory
{
    /**
     * Creates Axolotl-MP's native shaped recipe from a grid of items, blocks, or native ingredients.
     * Standard recipes should provide all nine cells and use VanillaItems::AIR() for each empty cell.
     * Items and blocks become exact item ingredients. Empty items, including VanillaItems::AIR(), and null cells become
     * recipe holes. Empty outer rows and columns are trimmed before the native recipe is constructed.
     *
     * @param list<list<Item|Block|RecipeIngredient|null>> $grid
     * @param list<Item> $results
     */
    public static function fromGrid(array $grid, array $results): ShapedRecipe
    {
        if ($results === []) {
            throw new InvalidArgumentException("A shaped recipe must have at least one result item");
        }
        foreach ($results as $result) {
            if ($result->isNull()) {
                throw new InvalidArgumentException("Shaped recipe results must be nonempty items");
            }
        }

        if ($grid === [] || count($grid) > 3) {
            throw new InvalidArgumentException("A shaped recipe grid must have between one and three rows");
        }
        $firstRow = $grid[0];
        $width = count($firstRow);
        if ($width < 1 || $width > 3) {
            throw new InvalidArgumentException("A shaped recipe grid must have between one and three columns");
        }

        /** @var list<list<RecipeIngredient|null>> $ingredientsByPosition */
        $ingredientsByPosition = [];
        $minRow = count($grid);
        $maxRow = -1;
        $minColumn = $width;
        $maxColumn = -1;
        foreach ($grid as $rowIndex => $row) {
            if (count($row) !== $width) {
                throw new InvalidArgumentException("Shaped recipe rows must have equal width");
            }
            $ingredientsByPosition[$rowIndex] = [];
            foreach ($row as $columnIndex => $cell) {
                if ($cell === null) {
                    $ingredient = null;
                } elseif ($cell instanceof Block) {
                    $item = $cell->asItem();
                    $ingredient = $item->isNull() ? null : RecipeIngredientFactory::exact($item);
                } elseif ($cell instanceof Item) {
                    $ingredient = $cell->isNull() ? null : RecipeIngredientFactory::exact($cell);
                } elseif ($cell instanceof RecipeIngredient) {
                    $ingredient = $cell;
                } else {
                    throw new InvalidArgumentException("Shaped recipe cells must be items, blocks, recipe ingredients, or null");
                }
                $ingredientsByPosition[$rowIndex][$columnIndex] = $ingredient;
                if ($ingredient !== null) {
                    $minRow = min($minRow, $rowIndex);
                    $maxRow = max($maxRow, $rowIndex);
                    $minColumn = min($minColumn, $columnIndex);
                    $maxColumn = max($maxColumn, $columnIndex);
                }
            }
        }
        if ($maxRow < 0) {
            throw new InvalidArgumentException("A shaped recipe grid must contain at least one ingredient");
        }

        $shape = [];
        $ingredientsBySymbol = [];
        $symbolIndex = 0;
        for ($rowIndex = $minRow; $rowIndex <= $maxRow; ++$rowIndex) {
            $shapeRow = "";
            for ($columnIndex = $minColumn; $columnIndex <= $maxColumn; ++$columnIndex) {
                $ingredient = $ingredientsByPosition[$rowIndex][$columnIndex];
                if ($ingredient === null) {
                    $shapeRow .= " ";
                    continue;
                }
                $symbol = chr(ord("A") + $symbolIndex++);
                $shapeRow .= $symbol;
                $ingredientsBySymbol[$symbol] = $ingredient;
            }
            $shape[] = $shapeRow;
        }

        return new ShapedRecipe($shape, $ingredientsBySymbol, $results);
    }
}
