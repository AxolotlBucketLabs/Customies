<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomArmor;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class CustomArmorPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesCustomArmor requires the Customies plugin");
        }
        ExampleContent::register($customies->getItems());
    }
}
