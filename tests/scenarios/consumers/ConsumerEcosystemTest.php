<?php

declare(strict_types=1);

namespace AxolotlBucketLabs\Customies\Tests\Scenarios\Consumers;

use AxolotlBucketLabs\Customies\Customies;
use Golem\Golem;
use Golem\TestCase;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\network\mcpe\protocol\AvailableActorIdentifiersPacket;
use pocketmine\network\mcpe\protocol\ItemRegistryPacket;
use pocketmine\network\mcpe\protocol\ResourcePackStackPacket;
use pocketmine\network\mcpe\protocol\StartGamePacket;

final class ConsumerEcosystemTest extends TestCase{
	public function testConsumersCoexistAndPublishContentToAJoiningClient() : \Generator{
		foreach([
			"AddFoodsMods",
			"CopperVanillaMods",
			"Lifesteal",
			"NetherReactor",
			"NoBedrockBridging",
			"Oceanite",
			"PrismGhostBlock",
			"SimplySickles",
			"SpectreZone"
		] as $pluginName){
			$this->assertTrue($this->plugin($pluginName)->isEnabled(), "$pluginName must enable alongside the other consumers");
		}

		$customies = $this->plugin("Customies");
		if(!$customies instanceof Customies){
			$this->fail("Customies must be enabled for the consumer ecosystem");
		}

		foreach([
			"addfoods:beef_steak",
			"copper:pickaxe",
			"lifesteal:heart",
			"oceanite:oceanite_ingot",
			"simplysickles:diamond_sickle",
			"spectrezone:spectre_key"
		] as $identifier){
			$this->assertNotNull($customies->getItems()->tryGet($identifier), "$identifier must be registered");
		}

		foreach([
			"ivancraft623:nether_reactor_core",
			"prism:ghost_block",
			"prism:invisible_block"
		] as $identifier){
			$this->assertNotNull($customies->getBlocks()->tryGet($identifier), "$identifier must be registered");
		}

		$spawnedPlayer = yield $this->golem("ConsumerEcosystemTester");
		if(!$spawnedPlayer instanceof Golem){
			$this->fail("The simulated client must complete login with all consumers enabled");
		}
		$player = $spawnedPlayer;

		$itemIdentifiers = [];
		foreach($player->packets(ItemRegistryPacket::class) as $packet){
			foreach($packet->getEntries() as $entry){
				$itemIdentifiers[] = $entry->getStringId();
			}
		}
		foreach([
			"addfoods:beef_steak",
			"copper:pickaxe",
			"lifesteal:heart",
			"oceanite:oceanite_ingot",
			"simplysickles:diamond_sickle",
			"spectrezone:spectre_key"
		] as $identifier){
			$this->assertContains($identifier, $itemIdentifiers, "$identifier must reach the client item registry");
		}

		$blockIdentifiers = [];
		$startGamePackets = $player->packets(StartGamePacket::class);
		$this->assertNotEmpty($startGamePackets, "The joining client must receive StartGame");
		$startGame = $startGamePackets[0] ?? null;
		if(!$startGame instanceof StartGamePacket){
			$this->fail("StartGame must be available after login");
		}
		foreach($startGame->blockPalette as $entry){
			$blockIdentifiers[] = $entry->getName();
		}
		foreach([
			"ivancraft623:nether_reactor_core",
			"prism:ghost_block",
			"prism:invisible_block"
		] as $identifier){
			$this->assertContains($identifier, $blockIdentifiers, "$identifier must reach the client block palette");
		}

		$actorIdentifiers = [];
		foreach($player->packets(AvailableActorIdentifiersPacket::class) as $packet){
			$idList = $packet->identifiers->getRoot()->getListTag("idlist");
			if($idList === null){
				continue;
			}
			foreach($idList as $entry){
				if($entry instanceof CompoundTag){
					$actorIdentifiers[] = $entry->getString("id", "");
				}
			}
		}
		$this->assertContains("netherreactor:zombie_pigman", $actorIdentifiers);
		$this->assertContains("no_bedrock_bridging:dialogue_entity", $actorIdentifiers);

		$packIdentifiers = [];
		foreach($player->packets(ResourcePackStackPacket::class) as $packet){
			foreach($packet->resourcePackStack as $pack){
				$packIdentifiers[] = $pack->getPackId();
			}
		}
		foreach([
			"c5692ed2-81ae-85a1-97ea-b6ed9435856e",
			"ab5e16ac-b4bc-48d1-8a45-4b00a0b3c897",
			"4bd4d66c-76aa-4fcb-a331-d2de993d745d",
			"ca9d9458-1973-4669-a7cb-9e6c2d4852b2",
			"bf9082e0-0844-4566-b9a1-155bcb9e0712",
			"54e54d9d-b200-4c61-a592-41c499d123c3",
			"3f2182a4-fe9e-11ed-be56-0242ac120002",
			"13a1c9d4-650f-4809-be33-bc7f1c438b90"
		] as $identifier){
			$this->assertContains($identifier, $packIdentifiers, "$identifier must be included in the combined resource pack stack");
		}
		$this->assertCount(count(array_unique($packIdentifiers)), $packIdentifiers, "The combined resource pack stack must not contain duplicate UUIDs");
	}
}
