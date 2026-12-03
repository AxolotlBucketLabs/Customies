<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\CraftingRecipes;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class CraftingRecipesPlugin extends PluginBase
{
    protected function onEnable(): void
    {
        $customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
        if (!$customies instanceof Customies) {
            throw new PluginException("CustomiesCraftingRecipes requires the Customies plugin");
        }
        ExampleContent::register($customies->getItems(), $this->getServer()->getCraftingManager());
    }
}
