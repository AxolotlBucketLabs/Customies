<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

use InvalidArgumentException;

use function implode;
use function is_bool;
use function is_string;
use function preg_match;

/**
 * Builds the captured block-state equality conditions used by block permutations.
 *
 * @see https://github.com/AxolotlBucketLabs/BedrockData/blob/latest-stable/data/versions/stable/1.26.66.1/registry/Data_Blocks/custom_blocks_nbt/shelf_mushroom.nbt
 */
final readonly class BlockStateCondition
{
    private function __construct(private string $expression) {}

    public static function equals(string $propertyName, int|string|bool $value): self
    {
        self::assertToken($propertyName, "Block state property name");
        if (is_bool($value)) {
            $literal = $value ? "true" : "false";
        } elseif (is_string($value)) {
            self::assertToken($value, "Block state string value");
            $literal = "'" . $value . "'";
        } else {
            $literal = (string) $value;
        }

        return new self("query.block_state('" . $propertyName . "') == " . $literal);
    }

    public static function allOf(self ...$conditions): self
    {
        if ($conditions === []) {
            throw new InvalidArgumentException("At least one block state condition is required");
        }

        return new self(implode(" && ", array_map(
            static fn(self $condition): string => $condition->expression,
            $conditions,
        )));
    }

    public function toMolang(): string
    {
        return $this->expression;
    }

    private static function assertToken(string $value, string $description): void
    {
        if (preg_match('/^[A-Za-z0-9_.:-]+$/D', $value) !== 1) {
            throw new InvalidArgumentException("$description must contain only letters, digits, underscore, dot, colon, or hyphen");
        }
    }
}
