<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\QuickStart;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class QuickStartPlugin extends PluginBase{
	protected function onEnable() : void{
		$customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
		if(!$customies instanceof Customies){
			throw new PluginException("CustomiesQuickStart requires the Customies plugin");
		}

		QuickStartContent::register($customies->getItems());
	}
}
