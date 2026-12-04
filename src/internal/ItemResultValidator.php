<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\internal;

use pocketmine\item\Item;
use pocketmine\item\ItemBlock;

use function get_class;

final class ItemResultValidator
{
    private function __construct() {}

    public static function assertItem(
        mixed $value,
        int $typeId,
        ?string $expectedClass,
        string $message,
        bool $unexpectedValue = false,
    ): Item {
        if (!$value instanceof Item || $value instanceof ItemBlock || $value->getTypeId() !== $typeId || ($expectedClass !== null && get_class($value) !== $expectedClass)) {
            if ($unexpectedValue) {
                throw new \UnexpectedValueException($message);
            }
            throw new \InvalidArgumentException($message);
        }

        return $value;
    }
}
