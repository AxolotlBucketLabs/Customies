<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\WallBlock;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class WallBlockPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesWallBlock requires the Customies plugin");
        }
        ExampleContent::register($customies->getBlocks());
    }
}
