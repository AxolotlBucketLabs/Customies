<?php

declare(strict_types=1);

$artifacts = [
	"Customies" => getenv("CUSTOMIES_PHAR"),
	"CustomiesQuickStart" => getenv("CUSTOMIES_QUICKSTART_PHAR"),
	"CustomiesShowcase" => getenv("CUSTOMIES_SHOWCASE_PHAR")
];
foreach($artifacts as $name => $path){
	if(!is_string($path) || trim($path) === "" || !is_file($path)){
		throw new RuntimeException("Set the PHAR path for $name using its CUSTOMIES_*_PHAR environment variable");
	}
}

require __DIR__ . "/axolotl-server-bootstrap.php";

$classLoader = new pocketmine\thread\ThreadSafeClassLoader();
if(!$classLoader->register(true)){
	throw new RuntimeException("Could not register Axolotl-MP's plugin class loader");
}
$pluginLoader = new pocketmine\plugin\PharPluginLoader($classLoader);
$expectedMains = [
	"Customies" => "AxolotlBucketLabs\\Customies\\Customies",
	"CustomiesQuickStart" => "AxolotlBucketLabs\\Customies\\Examples\\QuickStart\\QuickStartPlugin",
	"CustomiesShowcase" => "AxolotlBucketLabs\\Customies\\Examples\\Showcase\\ShowcasePlugin"
];
$expectedDependencies = [
	"Customies" => [],
	"CustomiesQuickStart" => ["Customies"],
	"CustomiesShowcase" => ["Customies"]
];
foreach($artifacts as $name => $path){
	if(!is_string($path)){
		throw new LogicException("The artifact path was narrowed earlier");
	}
	$description = $pluginLoader->getPluginDescription($path);
	if($description === null || $description->getName() !== $name || $description->getOrder() !== pocketmine\plugin\PluginEnableOrder::STARTUP || $description->getMain() !== $expectedMains[$name] || $description->getDepend() !== $expectedDependencies[$name]){
		throw new RuntimeException("The $name PHAR has unexpected Axolotl-MP plugin metadata");
	}
	$pluginLoader->loadPlugin($pluginLoader->getAccessProtocol() . $path);
	if(!class_exists($expectedMains[$name])){
		throw new RuntimeException("The $name PHAR main class could not be loaded");
	}
}

fwrite(STDOUT, "All example PHARs loaded through Axolotl-MP's plugin loader and exposed their expected STARTUP classes.\n");
