<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomFood;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class CustomFoodPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesCustomFood requires the Customies plugin");
        }
        ExampleContent::register($customies->getItems());
    }
}
