<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Block;

/** Keys captured in the minecraft:transformation block component. */
final class BlockTransformationKey
{
    public const ROTATION_X = "RX";
    public const ROTATION_Y = "RY";
    public const ROTATION_Z = "RZ";
    public const ROTATION_PIVOT_X = "RXP";
    public const ROTATION_PIVOT_Y = "RYP";
    public const ROTATION_PIVOT_Z = "RZP";
    public const SCALE_X = "SX";
    public const SCALE_Y = "SY";
    public const SCALE_Z = "SZ";
    public const SCALE_PIVOT_X = "SXP";
    public const SCALE_PIVOT_Y = "SYP";
    public const SCALE_PIVOT_Z = "SZP";
    public const TRANSLATION_X = "TX";
    public const TRANSLATION_Y = "TY";
    public const TRANSLATION_Z = "TZ";
    public const HAS_JSON_VERSION_BEFORE_VALIDATION = "hasJsonVersionBeforeValidation";

    private function __construct() {}
}
