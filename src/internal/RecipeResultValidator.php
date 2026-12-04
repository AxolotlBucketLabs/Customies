<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\internal;

use InvalidArgumentException;
use pocketmine\item\Item;

use function array_is_list;

final class RecipeResultValidator
{
    private function __construct() {}

    /** @param array<array-key, mixed> $results */
    public static function assertItems(array $results, string $recipeKind): void
    {
        if (!array_is_list($results)) {
            throw new InvalidArgumentException("$recipeKind recipe results must be a list");
        }
        foreach ($results as $result) {
            if (!$result instanceof Item) {
                throw new InvalidArgumentException("$recipeKind recipe results must contain only items");
            }
        }
        foreach ($results as $result) {
            if ($result->isNull()) {
                throw new InvalidArgumentException("$recipeKind recipe results must be nonempty items");
            }
        }
    }
}
