<?php

declare(strict_types=1);

$artifactPath = $argv[1] ?? getenv("CUSTOMIES_PHAR") ?: dirname(__DIR__) . "/build/Customies.phar";
if(trim($artifactPath) === ""){
	fwrite(STDERR, "Set CUSTOMIES_PHAR to the built Customies PHAR path or pass its path as the first argument.\n");
	exit(2);
}
if(!is_file($artifactPath)){
	fwrite(STDERR, "The Customies PHAR was not found at $artifactPath.\n");
	exit(1);
}

require __DIR__ . "/axolotl-server-bootstrap.php";

$classLoader = new pocketmine\thread\ThreadSafeClassLoader();
if(!$classLoader->register(true)){
	throw new RuntimeException("Could not register Axolotl-MP's plugin class loader");
}

$pluginLoader = new pocketmine\plugin\PharPluginLoader($classLoader);
$description = $pluginLoader->getPluginDescription($artifactPath);
if($description === null){
	throw new RuntimeException("The PHAR does not contain a valid plugin.yml file");
}
if($description->getName() !== "Customies" || $description->getOrder() !== pocketmine\plugin\PluginEnableOrder::STARTUP){
	throw new RuntimeException("The PHAR plugin metadata does not identify a STARTUP Customies plugin");
}

$pluginLoader->loadPlugin($pluginLoader->getAccessProtocol() . $artifactPath);
$mainClass = $description->getMain();
if(!class_exists($mainClass)){
	throw new RuntimeException("The PHAR main class $mainClass could not be loaded by Axolotl-MP's class loader");
}

$plugin = (new ReflectionClass($mainClass))->newInstanceWithoutConstructor();
if(!$plugin instanceof pocketmine\plugin\PluginBase){
	throw new RuntimeException("The PHAR main class must extend PluginBase");
}

(new ReflectionMethod($mainClass, "onEnable"))->invoke($plugin);
if(!$plugin instanceof AxolotlBucketLabs\Customies\Customies){
	throw new RuntimeException("The PHAR did not load the Customies main class");
}
$registryIds = [
	spl_object_id($plugin->getItems()),
	spl_object_id($plugin->getBlocks()),
	spl_object_id($plugin->getEntities())
];
if(count(array_unique($registryIds)) !== count($registryIds)){
	throw new RuntimeException("Customies registries must keep independent state");
}

fwrite(STDOUT, "Customies PHAR loaded and initialized through Axolotl-MP's PharPluginLoader.\n");
