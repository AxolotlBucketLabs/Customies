<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\PillarBlock;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class PillarBlockPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesPillarBlock requires the Customies plugin");
        }
        ExampleContent::register($customies->getBlocks());
    }
}
