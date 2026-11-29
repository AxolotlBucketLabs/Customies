<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies;

use AxolotlBucketLabs\Customies\registry\BlockRegistry;
use AxolotlBucketLabs\Customies\registry\CreativeGroupRegistry;
use AxolotlBucketLabs\Customies\registry\EntityRegistry;
use AxolotlBucketLabs\Customies\registry\ItemRegistry;
use pocketmine\network\mcpe\convert\DynamicContentRegistry;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class Customies extends PluginBase{
	private ItemRegistry $items;
	private BlockRegistry $blocks;
	private EntityRegistry $entities;
	private CreativeGroupRegistry $creativeGroups;

	protected function onEnable() : void{
		$this->creativeGroups = new CreativeGroupRegistry();
		if(!class_exists(DynamicContentRegistry::class)){
			throw new PluginException("Customies requires Axolotl-MP with the dynamic content registry API");
		}

		$this->items = new ItemRegistry($this->creativeGroups);
		$this->blocks = new BlockRegistry($this->creativeGroups);
		$this->entities = new EntityRegistry();
	}

	protected function onDisable() : void{
		$this->creativeGroups->close();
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
