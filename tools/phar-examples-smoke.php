<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$customiesPhar = getenv("CUSTOMIES_PHAR");
$exampleBuildDirectory = getenv("CUSTOMIES_EXAMPLE_PHAR_DIRECTORY") ?: $root . "/build/examples";
if (!is_string($customiesPhar) || trim($customiesPhar) === "" || !is_file($customiesPhar)) {
    throw new RuntimeException("Set CUSTOMIES_PHAR to the built Customies PHAR");
}

$catalogContents = file_get_contents($root . "/examples/catalog.json");
if ($catalogContents === false) {
    throw new RuntimeException("Could not read the example catalog");
}
$catalog = json_decode($catalogContents, true, flags: JSON_THROW_ON_ERROR);
if (!is_array($catalog) || !is_array($catalog["plugins"] ?? null)) {
    throw new RuntimeException("The example catalog does not contain a plugin list");
}
if (!function_exists("yaml_parse_file")) {
    throw new RuntimeException("The yaml extension is required to inspect example plugin metadata");
}

require __DIR__ . "/axolotl-server-bootstrap.php";

$classLoader = new pocketmine\thread\ThreadSafeClassLoader();
if (!$classLoader->register(true)) {
    throw new RuntimeException("Could not register Axolotl-MP's plugin class loader");
}
$pluginLoader = new pocketmine\plugin\PharPluginLoader($classLoader);
$artifacts = ["Customies" => $customiesPhar];
$expectedMains = ["Customies" => "AxolotlBucketLabs\\Customies\\Customies"];
$expectedDependencies = ["Customies" => []];

foreach ($catalog["plugins"] as $entry) {
    if (!is_array($entry) || !is_string($entry["directory"] ?? null)) {
        throw new RuntimeException("The example catalog contains an invalid plugin entry");
    }
    $directory = $entry["directory"];
    $metadataPath = $root . "/examples/plugins/" . $directory . "/plugin.yml";
    $metadata = yaml_parse_file($metadataPath);
    $name = is_array($metadata) ? ($metadata["name"] ?? null) : null;
    $main = is_array($metadata) ? ($metadata["main"] ?? null) : null;
    $dependencies = is_array($metadata) ? ($metadata["depend"] ?? null) : null;
    if (!is_string($name) || !is_string($main) || !is_array($dependencies)) {
        throw new RuntimeException("$directory has invalid plugin metadata");
    }
    $pharPath = $exampleBuildDirectory . DIRECTORY_SEPARATOR . $directory . DIRECTORY_SEPARATOR . $name . ".phar";
    if (!is_file($pharPath)) {
        throw new RuntimeException("The example plugin PHAR is missing at $pharPath");
    }
    $artifacts[$name] = $pharPath;
    $expectedMains[$name] = $main;
    $expectedDependencies[$name] = $dependencies;
}

foreach ($artifacts as $name => $path) {
    $description = $pluginLoader->getPluginDescription($path);
    if (
        $description === null
        || $description->getName() !== $name
        || $description->getOrder() !== pocketmine\plugin\PluginEnableOrder::STARTUP
        || $description->getMain() !== $expectedMains[$name]
        || $description->getDepend() !== $expectedDependencies[$name]
    ) {
        throw new RuntimeException("The $name PHAR has unexpected Axolotl-MP plugin metadata");
    }
    $pluginLoader->loadPlugin($pluginLoader->getAccessProtocol() . $path);
    if (!class_exists($expectedMains[$name])) {
        throw new RuntimeException("The $name PHAR main class could not be loaded");
    }
}

fwrite(STDOUT, "Axolotl-MP's plugin loader inspected and loaded Customies and " . (count($artifacts) - 1) . " standalone example PHARs.\n");
