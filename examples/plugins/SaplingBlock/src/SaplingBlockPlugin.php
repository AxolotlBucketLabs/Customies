<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SaplingBlock;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class SaplingBlockPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesSaplingBlock requires the Customies plugin");
        }
        ExampleContent::register($customies->getBlocks());
    }
}
