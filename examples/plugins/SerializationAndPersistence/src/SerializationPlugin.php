<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\SerializationAndPersistence;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class SerializationPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesSerializationAndPersistence requires the Customies plugin");
        }
        SerializationExampleContent::register($customies->getItems());
    }
}
