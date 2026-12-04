<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Internal;

use InvalidArgumentException;

use function get_class;
use function is_object;

/** @internal Validates lists whose value types are final classes or enums. */
final class NonEmptyTypedList
{
    private function __construct() {}

    /**
     * @template TValue of object
     * @param class-string<TValue> $expectedClass
     * @return non-empty-list<TValue>
     */
    public static function validate(mixed $values, string $expectedClass, string $description): array
    {
        if (!is_array($values) || !array_is_list($values) || $values === []) {
            throw new InvalidArgumentException("$description must be a nonempty list");
        }

        $separatorPosition = strrpos($expectedClass, "\\");
        $expectedTypeName = $separatorPosition === false ? $expectedClass : substr($expectedClass, $separatorPosition + 1);

        /** @var list<TValue> $validated */
        $validated = [];
        foreach ($values as $value) {
            if (!is_object($value) || get_class($value) !== $expectedClass) {
                throw new InvalidArgumentException("$description must contain $expectedTypeName values");
            }
            $validated[] = $value;
        }

        return $validated;
    }
}
