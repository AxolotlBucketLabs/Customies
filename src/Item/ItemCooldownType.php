<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Item;

/** Cooldown type values observed in the protocol 2225 BDS capture. This list is not exhaustive. */
final class ItemCooldownType
{
    public const ATTACK = "attack";
    public const USE = "use";

    private function __construct() {}
}
