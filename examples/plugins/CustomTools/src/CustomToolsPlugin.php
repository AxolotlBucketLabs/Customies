<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomTools;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class CustomToolsPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesCustomTools requires the Customies plugin");
        }
        ExampleContent::register($customies->getItems());
    }
}
