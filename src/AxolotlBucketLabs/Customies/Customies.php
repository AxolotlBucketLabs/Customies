<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use AxolotlBucketLabs\Customies\registry\EntityRegistry;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\network\mcpe\convert\DynamicContentRegistry;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class Customies extends PluginBase{
	private ItemRegistry $items;
	private BlockRegistry $blocks;
	private EntityRegistry $entities;

	protected function onEnable() : void{
		if(!class_exists(DynamicContentRegistry::class)){
			throw new PluginException("Customies requires Axolotl-PM with the dynamic content registry API");
		}

		$this->items = new ItemRegistry();
		$this->blocks = new BlockRegistry();
		$this->entities = new EntityRegistry();
	}

	public function getItems() : ItemRegistry{
		return $this->items;
	}

	public function getBlocks() : BlockRegistry{
		return $this->blocks;
	}

	public function getEntities() : EntityRegistry{
		return $this->entities;
	}
}
