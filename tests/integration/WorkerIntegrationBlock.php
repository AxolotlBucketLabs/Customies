<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Integration;

use pocketmine\block\Block;
use pocketmine\block\BlockBreakInfo;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;

final class WorkerIntegrationBlock extends Block
{
    public function __construct(BlockIdentifier $identifier)
    {
        parent::__construct($identifier, "Worker Integration Block", new BlockTypeInfo(new BlockBreakInfo(1.0)));
    }
}
