<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomItems;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class CustomItemsPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesCustomItems requires the Customies plugin");
        }
        ExampleContent::register($customies->getItems());
    }
}
