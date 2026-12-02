<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . "/tools/axolotl-bootstrap.php";

function protocolAssert(bool $condition, string $message) : void{
	if(!$condition){
		throw new RuntimeException($message);
	}
}

$identifier = "customies:protocol_probe";
$components = AxolotlBucketLabs\Customies\ItemComponents::create()
	->icon("customies:protocol_probe")
	->attackDamage(7)
	->throwable(
		doSwingAnimation: true,
		launchPowerScale: 1.5,
		maxDrawDuration: 2.0,
		maxLaunchPower: 1.5,
		minDrawDuration: 0.25,
		scalePowerByDrawDuration: true
	)
	->maxDurability(120, damageChanceMin: 75, damageChanceMax: 100)
	->digger(new AxolotlBucketLabs\Customies\DiggerComponent(
		destroySpeeds: [
			AxolotlBucketLabs\Customies\DiggerDestroySpeed::forBlock("minecraft:stone", 8),
			AxolotlBucketLabs\Customies\DiggerDestroySpeed::matchingTags(["stone"], 4)
		]
	))
	->toItemData($identifier, 4202);
$entries = [
	new pocketmine\network\mcpe\protocol\types\ItemTypeEntry(
		"customies:legacy_probe",
		4201,
		false,
		0,
		new pocketmine\network\mcpe\protocol\types\CacheableNbt(pocketmine\nbt\tag\CompoundTag::create())
	),
	new pocketmine\network\mcpe\protocol\types\ItemTypeEntry(
		$identifier,
		4202,
		true,
		1,
		new pocketmine\network\mcpe\protocol\types\CacheableNbt($components)
	)
];

$writer = new pmmp\encoding\ByteBufferWriter();
pocketmine\network\mcpe\protocol\ItemRegistryPacket::create($entries)->encode($writer);
$decoded = new pocketmine\network\mcpe\protocol\ItemRegistryPacket();
$decoded->decode(new pmmp\encoding\ByteBufferReader($writer->getData()));

$decodedByIdentifier = [];
foreach($decoded->getEntries() as $entry){
	$decodedByIdentifier[$entry->getStringId()] = $entry;
}
$legacy = $decodedByIdentifier["customies:legacy_probe"] ?? null;
$component = $decodedByIdentifier[$identifier] ?? null;
protocolAssert($legacy !== null && !$legacy->isComponentBased() && $legacy->getVersion() === 0, "ItemRegistryPacket must preserve a legacy item entry");
protocolAssert($component !== null && $component->isComponentBased() && $component->getVersion() === 1, "ItemRegistryPacket must preserve a data-driven item entry");
$decodedIcon = $component?->getComponentNbt()->getRoot()->getCompoundTag("components")?->getCompoundTag("item_properties")?->getCompoundTag("minecraft:icon");
protocolAssert($decodedIcon?->getCompoundTag("textures")?->getString("default") === "customies:protocol_probe", "ItemRegistryPacket must preserve the current icon component data");
$decodedComponents = $component?->getComponentNbt()->getRoot()->getCompoundTag("components");
$decodedProperties = $decodedComponents?->getCompoundTag("item_properties");
protocolAssert($decodedProperties?->getInt("max_stack_size") === 64, "ItemRegistryPacket must encode max stack size as an item property integer");
protocolAssert($decodedComponents?->getCompoundTag("minecraft:max_stack_size")?->getByte("value") === 64, "ItemRegistryPacket must encode max stack size as a compound byte component");
protocolAssert($decodedProperties?->getInt("damage") === 7, "ItemRegistryPacket must preserve attack damage as an item property integer");
protocolAssert($decodedComponents?->getCompoundTag("minecraft:damage")?->getShort("value") === 7, "ItemRegistryPacket must encode attack damage as a compound short component");
protocolAssert($decodedProperties?->getByte("can_destroy_in_creative") === 1, "ItemRegistryPacket must include the default Creative destruction property");
protocolAssert($decodedComponents?->getCompoundTag("minecraft:can_destroy_in_creative")?->getByte("value") === 1, "ItemRegistryPacket must encode the default Creative destruction component");
protocolAssert($decodedComponents?->getCompoundTag("minecraft:digger")?->getListTag("destroy_speeds")?->count() === 2, "ItemRegistryPacket must preserve typed digger data");

fwrite(STDOUT, "PASS: ItemRegistryPacket legacy and typed data-driven component round trips\n");
