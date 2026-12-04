<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Internal;

use pocketmine\block\Block;
use UnexpectedValueException;

final class BlockResultValidator
{
    private function __construct() {}

    public static function assertFactoryResult(mixed $value, int $typeId): Block
    {
        if (!self::isValidBlock($value, $typeId)) {
            throw new \InvalidArgumentException("Block factory must return a Block using the assigned type ID");
        }

        return $value;
    }

    public static function assertStateDeserializerResult(mixed $value, int $typeId): Block
    {
        if (!self::isValidBlock($value, $typeId)) {
            throw new \InvalidArgumentException("Block state deserializer must return the registered block type");
        }

        return $value;
    }

    public static function assertWorkerFactoryResult(mixed $value, int $typeId, string $identifier): Block
    {
        if (!self::isValidBlock($value, $typeId)) {
            throw new UnexpectedValueException("Worker block factory for $identifier returned an invalid block");
        }

        return $value;
    }

    public static function assertWorkerDeserializerResult(mixed $value, int $typeId, string $identifier): Block
    {
        if (!self::isValidBlock($value, $typeId)) {
            throw new UnexpectedValueException("Worker block deserializer for $identifier returned an invalid block");
        }

        return $value;
    }

    /**
     * @phpstan-assert-if-true Block $value
     */
    private static function isValidBlock(mixed $value, int $typeId): bool
    {
        return $value instanceof Block && $value->getTypeId() === $typeId;
    }
}
