<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Entity;

use AxolotlBucketLabs\Customies\Item\ItemComponents;

/**
 * Projectile entity values observed in Bedrock item registry captures.
 * These include network schema syntax and are not plain entity identifiers.
 * Pass custom values directly to ItemComponents::projectile().
 */
final class ProjectileEntityId
{
    public const ARROW = "minecraft:arrow<>";
    public const SNOWBALL = "minecraft:snowball<>";
    public const WIND_CHARGE = "minecraft:wind_charge_projectile<>";

    private function __construct() {}
}
