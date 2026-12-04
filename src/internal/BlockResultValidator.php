<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\internal;

use pocketmine\block\Block;

final class BlockResultValidator
{
    private function __construct() {}

    public static function assertBlock(
        mixed $value,
        int $typeId,
        string $message,
        bool $unexpectedValue = false,
    ): Block {
        if (!$value instanceof Block || $value->getTypeId() !== $typeId) {
            if ($unexpectedValue) {
                throw new \UnexpectedValueException($message);
            }
            throw new \InvalidArgumentException($message);
        }

        return $value;
    }
}
