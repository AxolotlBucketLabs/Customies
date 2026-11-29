<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Examples\Showcase;

use AxolotlBucketLabs\Customies\Customies;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\plugin\PluginException;

final class ShowcasePlugin extends PluginBase{
	private Customies $customies;

	protected function onEnable() : void{
		$customies = $this->getServer()->getPluginManager()->getPlugin("Customies");
		if(!$customies instanceof Customies){
			throw new PluginException("CustomiesShowcase requires the Customies plugin");
		}
		$this->customies = $customies;

		ShowcaseContent::register(
			$customies->getItems(),
			$customies->getBlocks(),
			$customies->getEntities(),
			$this->getServer()->getCraftingManager()
		);
	}

	public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{
		if($command->getName() !== "customies_showcase"){
			return false;
		}
		if(!$sender instanceof Player){
			$sender->sendMessage("Run this command in game.");
			return true;
		}

		$action = $args[0] ?? "items";
		if($action === "items"){
			$sender->getInventory()->addItem(
				$this->customies->getItems()->get(ShowcaseContent::CRYSTAL_FRAGMENT),
				$this->customies->getItems()->get(ShowcaseContent::BERRY_TART),
				$this->customies->getItems()->get(ShowcaseContent::FIELD_PICKAXE),
				$this->customies->getBlocks()->get(ShowcaseContent::CRYSTAL_ORE)->asItem()
			);
			$sender->sendMessage("Showcase items added to your inventory.");
			return true;
		}
		if($action === "guide"){
				(new ShowcaseGuideEntity($sender->getLocation()))->spawnToAll();
			$sender->sendMessage("The showcase guide was spawned.");
			return true;
		}

		$sender->sendMessage("Usage: /customies_showcase <items|guide>");
		return false;
	}
}
