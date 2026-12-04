<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

/** Known Bedrock item use animation identifiers. Client behavior varies by value. */
enum ItemUseAnimation: string
{
    case NONE = "none";
    case EAT = "eat";
    case DRINK = "drink";
    case BOW = "bow";
    case BLOCK = "block";
    case CAMERA = "camera";
    case CROSSBOW = "crossbow";
    case BRUSH = "brush";
    case SPEAR = "spear";
    case SPYGLASS = "spyglass";

    public function networkId(): int
    {
        return match ($this) {
            self::NONE => 0,
            self::EAT => 1,
            self::DRINK => 2,
            self::BLOCK => 3,
            self::BOW => 4,
            self::CAMERA => 5,
            self::SPEAR => 6,
            self::CROSSBOW => 9,
            self::SPYGLASS => 10,
            self::BRUSH => 12,
        };
    }
}
