<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Internal;

use pocketmine\entity\Entity;

use function get_class;

final class EntityResultValidator
{
    private function __construct() {}

    public static function assertEntity(mixed $value, string $expectedClass): Entity
    {
        if (!$value instanceof Entity || get_class($value) !== $expectedClass) {
            throw new \UnexpectedValueException("Entity factory for $expectedClass must return that exact entity class");
        }

        return $value;
    }
}
