<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomEntities;

use AxolotlBucketLabs\Customies\EntityDefinition;
use AxolotlBucketLabs\Customies\registry\EntityRegistry;

final class EntityExampleContent
{
    public const ENTITY_ID = "customentities:robot";

    public static function register(EntityRegistry $entities): void
    {
        $entities->register(new EntityDefinition(
            identifier: self::ENTITY_ID,
            className: RobotEntity::class,
        ));
    }
}
