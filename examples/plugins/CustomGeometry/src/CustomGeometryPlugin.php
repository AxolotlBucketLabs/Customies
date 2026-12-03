<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CustomGeometry;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class CustomGeometryPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesCustomGeometry requires the Customies plugin");
        }
        GeometryExampleContent::register($customies->getItems());
    }
}
