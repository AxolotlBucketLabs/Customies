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
use function is_string;
use function strlen;

final class ShapedRecipeFactory
{
    private const MAX_GRID_ROWS = 3;
    private const MAX_GRID_COLUMNS = 3;

    /**
     * Creates Axolotl-MP's native shaped recipe from printable single-byte symbols and their ingredients.
     * Spaces are empty slots. Pattern rows must have equal width. Empty outer rows and columns are trimmed.
     *
     * @param list<string> $pattern
     * @param array<string, Item|Block|RecipeIngredient> $ingredientsBySymbol
     * @param list<Item> $results
     */
    public static function fromPattern(array $pattern, array $ingredientsBySymbol, array $results): ShapedRecipe
    {
        if ($pattern === [] || count($pattern) > self::MAX_GRID_ROWS) {
            throw new InvalidArgumentException("A shaped recipe pattern must have between 1 and " . self::MAX_GRID_ROWS . " rows");
        }
        self::assertListInput($pattern, "Shaped recipe pattern rows must be a list");

        $normalizedIngredients = [];
        foreach ($ingredientsBySymbol as $symbol => $ingredient) {
            $symbol = (string) $symbol;
            if (strlen($symbol) !== 1 || $symbol === " " || ord($symbol) < 0x21 || ord($symbol) > 0x7e) {
                throw new InvalidArgumentException("Shaped recipe ingredient symbols must be one printable ASCII character other than space");
            }
            $normalizedIngredients[$symbol] = self::assertPatternIngredient($ingredient);
        }

        $grid = [];
        $usedSymbols = [];
        $expectedWidth = null;
        foreach ($pattern as $row) {
            $row = self::assertPatternRow($row);
            $width = strlen($row);
            if ($width < 1 || $width > self::MAX_GRID_COLUMNS) {
                throw new InvalidArgumentException("Shaped recipe pattern rows must have between 1 and " . self::MAX_GRID_COLUMNS . " characters");
            }
            if ($expectedWidth !== null && $width !== $expectedWidth) {
                throw new InvalidArgumentException("Shaped recipe pattern rows must have equal width");
            }
            $expectedWidth = $width;

            $gridRow = [];
            for ($column = 0; $column < $width; ++$column) {
                $symbol = $row[$column];
                if ($symbol === " ") {
                    $gridRow[] = null;
                    continue;
                }
                if (ord($symbol) < 0x21 || ord($symbol) > 0x7e) {
                    throw new InvalidArgumentException("Shaped recipe pattern symbols must be printable ASCII characters or spaces");
                }
                if (!array_key_exists($symbol, $normalizedIngredients)) {
                    throw new InvalidArgumentException("Shaped recipe pattern symbol '$symbol' has no ingredient mapping");
                }

                $usedSymbols[$symbol] = true;
                $gridRow[] = $normalizedIngredients[$symbol];
            }
            $grid[] = $gridRow;
        }

        if ($usedSymbols === []) {
            throw new InvalidArgumentException("A shaped recipe pattern must contain at least one ingredient symbol");
        }
        foreach ($normalizedIngredients as $symbol => $_ingredient) {
            if (!array_key_exists((string) $symbol, $usedSymbols)) {
                throw new InvalidArgumentException("Shaped recipe ingredient symbol '$symbol' does not appear in the pattern");
            }
        }

        return self::fromGrid($grid, $results);
    }

    private static function assertPatternRow(mixed $row): string
    {
        if (!is_string($row)) {
            throw new InvalidArgumentException("Shaped recipe pattern rows must be strings");
        }
        return $row;
    }

    private static function assertPatternIngredient(mixed $ingredient): Item|Block|RecipeIngredient
    {
        if (!$ingredient instanceof Item && !$ingredient instanceof Block && !$ingredient instanceof RecipeIngredient) {
            throw new InvalidArgumentException("Shaped recipe symbol values must be items, blocks, or recipe ingredients");
        }
        if (($ingredient instanceof Item && $ingredient->isNull()) || ($ingredient instanceof Block && $ingredient->asItem()->isNull())) {
            throw new InvalidArgumentException("Shaped recipe symbols cannot use air as an ingredient; use a space in the pattern for an empty slot");
        }
        return $ingredient;
    }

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
        self::assertResultItems($results);
        foreach ($results as $result) {
            if ($result->isNull()) {
                throw new InvalidArgumentException("Shaped recipe results must be nonempty items");
            }
        }

        if ($grid === [] || count($grid) > self::MAX_GRID_ROWS) {
            throw new InvalidArgumentException("A shaped recipe grid must have between 1 and " . self::MAX_GRID_ROWS . " rows");
        }
        self::assertListInput($grid, "Shaped recipe grid rows must be a list");
        $firstRow = $grid[0];
        self::assertListInput($firstRow, "Shaped recipe grid rows must be lists");
        $width = count($firstRow);
        if ($width < 1 || $width > self::MAX_GRID_COLUMNS) {
            throw new InvalidArgumentException("A shaped recipe grid must have between 1 and " . self::MAX_GRID_COLUMNS . " columns");
        }

        /** @var list<list<RecipeIngredient|null>> $ingredientsByPosition */
        $ingredientsByPosition = [];
        $minRow = count($grid);
        $maxRow = -1;
        $minColumn = $width;
        $maxColumn = -1;
        foreach ($grid as $rowIndex => $row) {
            self::assertListInput($row, "Shaped recipe grid rows must be lists");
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

    private static function assertListInput(mixed $value, string $message): void
    {
        if (!is_array($value) || !array_is_list($value)) {
            throw new InvalidArgumentException($message);
        }
    }

    private static function assertResultItems(mixed $results): void
    {
        if (!is_array($results) || !array_is_list($results)) {
            throw new InvalidArgumentException("Shaped recipe results must be a list");
        }
        foreach ($results as $result) {
            if (!$result instanceof Item) {
                throw new InvalidArgumentException("Shaped recipe results must contain only items");
            }
        }
    }
}
