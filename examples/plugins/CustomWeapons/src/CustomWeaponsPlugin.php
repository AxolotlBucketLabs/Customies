<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomWeapons;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class CustomWeaponsPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesCustomWeapons requires the Customies plugin");
        }
        ExampleContent::register($customies->getItems());
    }
}
