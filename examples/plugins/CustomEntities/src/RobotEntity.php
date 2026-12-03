<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomEntities;

use pocketmine\entity\Entity;
use pocketmine\entity\EntitySizeInfo;

final class RobotEntity extends Entity
{
    public static function getNetworkTypeId(): string
    {
        return EntityExampleContent::ENTITY_ID;
    }

    protected function getInitialSizeInfo(): EntitySizeInfo
    {
        return new EntitySizeInfo(1.7, 0.9);
    }

    protected function getInitialDragMultiplier(): float
    {
        return 0.0;
    }

    protected function getInitialGravity(): float
    {
        return 0.0;
    }
}
