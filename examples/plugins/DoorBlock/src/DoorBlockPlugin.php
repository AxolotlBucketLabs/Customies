<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\DoorBlock;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class DoorBlockPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesDoorBlock requires the Customies plugin");
        }
        ExampleContent::register($customies->getBlocks());
    }
}
