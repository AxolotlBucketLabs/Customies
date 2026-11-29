<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$catalogPath = $root . "/examples/catalog.json";
$errors = [];

/** @return mixed */
function readJson(string $path) : mixed{
	$contents = file_get_contents($path);
	if($contents === false){
		throw new RuntimeException("Could not read $path");
	}
	return json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
}

/** @return list<string> */
function childDirectories(string $path) : array{
	$entries = scandir($path);
	if($entries === false){
		throw new RuntimeException("Could not list $path");
	}
	$directories = [];
	foreach($entries as $entry){
		if($entry !== "." && $entry !== ".." && is_dir($path . DIRECTORY_SEPARATOR . $entry)){
			$directories[] = $entry;
		}
	}
	sort($directories, SORT_STRING);
	return $directories;
}

function isUuid(string $value) : bool{
	return preg_match('/^[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/i', $value) === 1;
}

function relativeToRoot(string $path, string $root) : string{
	return str_replace(DIRECTORY_SEPARATOR, "/", substr($path, strlen($root) + 1));
}

if(!is_file($catalogPath)){
	throw new RuntimeException("The examples catalog is missing");
}
$catalog = readJson($catalogPath);
if(!is_array($catalog) || !is_array($catalog["plugins"] ?? null) || !is_array($catalog["packs"] ?? null)){
	throw new RuntimeException("The examples catalog must define plugin and pack lists");
}

$plugins = [];
foreach($catalog["plugins"] as $entry){
	if(!is_array($entry) || !is_string($entry["directory"] ?? null) || (($entry["pack"] ?? null) !== null && !is_string($entry["pack"]))){
		$errors[] = "Every catalog plugin must have a directory and an optional pack name";
		continue;
	}
	$plugins[] = ["directory" => $entry["directory"], "pack" => $entry["pack"] ?? null];
}
/** @var list<array{directory: string, pack: ?string}> $plugins */
$packNames = [];
foreach($catalog["packs"] as $packName){
	if(!is_string($packName) || $packName === ""){
		$errors[] = "Every catalog pack name must be a nonempty string";
		continue;
	}
	$packNames[] = $packName;
}

$pluginRoot = $root . "/examples/plugins";
$packRoot = $root . "/examples/packs";
$actualPlugins = childDirectories($pluginRoot);
$actualPacks = childDirectories($packRoot);
$expectedPlugins = array_column($plugins, "directory");
$expectedPacks = $packNames;
sort($expectedPlugins, SORT_STRING);
sort($expectedPacks, SORT_STRING);
if($actualPlugins !== $expectedPlugins){
	$errors[] = "Plugin directories do not match examples/catalog.json";
}
if($actualPacks !== $expectedPacks){
	$errors[] = "Resource pack directories do not match examples/catalog.json";
}

$pluginNames = [];
$identifiers = [];
$pluginTextureReferences = [];
foreach($plugins as $plugin){
	$name = $plugin["directory"];
	$path = $pluginRoot . DIRECTORY_SEPARATOR . $name;
	$metadataPath = $path . "/plugin.yml";
	if(!is_file($metadataPath) || !is_file($path . "/README.md")){
		$errors[] = "$name must include plugin.yml and README.md";
		continue;
	}
	if(!function_exists("yaml_parse_file")){
		throw new RuntimeException("The yaml extension is required to validate example plugin metadata");
	}
	$metadata = yaml_parse_file($metadataPath);
	if(!is_array($metadata)){
		$errors[] = "$metadataPath is not a valid plugin.yml mapping";
		continue;
	}
	$pluginName = $metadata["name"] ?? null;
	$main = $metadata["main"] ?? null;
	$prefix = $metadata["src-namespace-prefix"] ?? null;
	$dependencies = $metadata["depend"] ?? null;
	if(!is_string($pluginName) || !is_string($main) || !is_string($prefix) || !str_starts_with($main, $prefix . "\\")){
		$errors[] = "$metadataPath has invalid plugin name, main class, or namespace prefix";
		continue;
	}
	if(($metadata["load"] ?? null) !== "STARTUP" || !is_array($dependencies) || !in_array("Customies", $dependencies, true)){
		$errors[] = "$metadataPath must load at STARTUP and depend on Customies";
	}
	if(isset($pluginNames[$pluginName])){
		$errors[] = "Example plugin name $pluginName is repeated";
	}
	$pluginNames[$pluginName] = true;
	$mainClass = substr($main, strlen($prefix) + 1);
	$mainPath = $path . "/src/" . str_replace("\\", DIRECTORY_SEPARATOR, $mainClass) . ".php";
	if(!is_file($mainPath)){
		$errors[] = "$metadataPath points to missing source $mainPath";
	}

	$sourceIterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path . "/src", FilesystemIterator::SKIP_DOTS));
	foreach($sourceIterator as $sourceFile){
		if(!$sourceFile instanceof SplFileInfo || !$sourceFile->isFile() || $sourceFile->getExtension() !== "php"){
			continue;
		}
		$source = file_get_contents($sourceFile->getPathname());
		if(!is_string($source)){
			$errors[] = "Could not read example source " . relativeToRoot($sourceFile->getPathname(), $root);
			continue;
		}
		if(preg_match_all('~\bconst\s+[A-Z0-9_]+\s*=\s*"([a-z0-9_.-]+:[a-z0-9_./-]+)"~i', $source, $matches) !== false){
			foreach($matches[1] as $identifier){
				if(isset($identifiers[$identifier]) && $identifiers[$identifier] !== $name){
					$errors[] = "Identifier $identifier is declared by both {$identifiers[$identifier]} and $name";
				}
				$identifiers[$identifier] = $name;
			}
		}
		if(preg_match_all('/setString\("texture",\s*"([^"]+)"\)/', $source, $matches) !== false){
			$pluginTextureReferences[$name] = [...($pluginTextureReferences[$name] ?? []), ...$matches[1]];
		}
	}
}

$uuidOwners = [];
$textureAliasesByPack = [];
foreach($packNames as $packName){
	$path = $packRoot . DIRECTORY_SEPARATOR . $packName;
	if(!is_file($path . "/README.md") || !is_file($path . "/manifest.json") || !is_file($path . "/ASSET_ATTRIBUTION.md")){
		$errors[] = "$packName must include README.md, manifest.json, and ASSET_ATTRIBUTION.md";
		continue;
	}
	$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
	foreach($iterator as $file){
		if(!$file instanceof SplFileInfo || !$file->isFile()){
			continue;
		}
		if($file->getExtension() === "json"){
			try{
				readJson($file->getPathname());
			}catch(JsonException $exception){
				$errors[] = "Invalid JSON at " . relativeToRoot($file->getPathname(), $root) . ": " . $exception->getMessage();
			}
		}
	}
	$manifest = readJson($path . "/manifest.json");
	if(!is_array($manifest) || ($manifest["format_version"] ?? null) !== 2){
		$errors[] = "$packName must use a format_version 2 manifest";
		continue;
	}
	$header = $manifest["header"] ?? null;
	$modules = $manifest["modules"] ?? null;
	$headerUuid = is_array($header) ? ($header["uuid"] ?? null) : null;
	$module = is_array($modules) ? ($modules[0] ?? null) : null;
	$moduleUuid = is_array($module) ? ($module["uuid"] ?? null) : null;
	if(!is_string($headerUuid) || !is_string($moduleUuid) || !isUuid($headerUuid) || !isUuid($moduleUuid) || strtolower($headerUuid) === strtolower($moduleUuid)){
		$errors[] = "$packName must have distinct, valid header and module UUIDs";
	}else{
		foreach([$headerUuid, $moduleUuid] as $uuid){
			if(isset($uuidOwners[strtolower($uuid)])){
				$errors[] = "Pack UUID $uuid is repeated by $packName and {$uuidOwners[strtolower($uuid)]}";
			}
			$uuidOwners[strtolower($uuid)] = $packName;
		}
	}
	$aliases = [];
	foreach(["textures/item_texture.json", "textures/terrain_texture.json"] as $atlasRelativePath){
		$atlasPath = $path . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $atlasRelativePath);
		if(!is_file($atlasPath)){
			continue;
		}
		$atlas = readJson($atlasPath);
		$data = is_array($atlas) ? ($atlas["texture_data"] ?? null) : null;
		if(!is_array($data)){
			$errors[] = "$packName/$atlasRelativePath must contain texture_data";
			continue;
		}
		foreach($data as $alias => $definition){
			if(!is_string($alias) || !is_array($definition)){
				$errors[] = "$packName/$atlasRelativePath contains an invalid texture entry";
				continue;
			}
			if(isset($aliases[$alias])){
				$errors[] = "Texture alias $alias appears more than once in $packName";
			}
			$aliases[$alias] = true;
			$texturePaths = $definition["textures"] ?? null;
			$texturePaths = is_string($texturePaths) ? [$texturePaths] : $texturePaths;
			if(!is_array($texturePaths) || !array_is_list($texturePaths) || $texturePaths === []){
				$errors[] = "$packName texture alias $alias must refer to one or more PNG paths";
				continue;
			}
			foreach($texturePaths as $texturePath){
				if(!is_string($texturePath)){
					$errors[] = "$packName texture alias $alias has a non-string PNG path";
					continue;
				}
				$pngPath = $path . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $texturePath) . ".png";
				$bytes = is_file($pngPath) ? file_get_contents($pngPath) : false;
				if(!is_string($bytes) || strlen($bytes) < 24 || substr($bytes, 0, 8) !== "\x89PNG\r\n\x1a\n"){
					$errors[] = "$packName texture alias $alias points to a missing or invalid PNG at $texturePath";
				}
			}
		}
	}
	$textureAliasesByPack[$packName] = $aliases;
	$languages = $path . "/texts/languages.json";
	$localization = $path . "/texts/en_US.lang";
	if(!is_file($languages) || !is_file($localization)){
		$errors[] = "$packName must include texts/languages.json and texts/en_US.lang";
	}else{
		$languageList = readJson($languages);
		if(!is_array($languageList) || !in_array("en_US", $languageList, true)){
			$errors[] = "$packName must declare en_US in languages.json";
		}
	}
}

foreach($plugins as $plugin){
	$name = $plugin["directory"];
	$packName = $plugin["pack"];
	$references = array_unique($pluginTextureReferences[$name] ?? []);
	if($references !== [] && $packName === null){
		$errors[] = "$name references custom texture aliases but has no resource pack in the examples catalog";
		continue;
	}
	if($packName !== null && !in_array($packName, $packNames, true)){
		$errors[] = "$name references missing resource pack $packName";
		continue;
	}
	if($packName !== null){
		foreach($references as $alias){
			if(!isset($textureAliasesByPack[$packName][$alias])){
				$errors[] = "$name references texture alias $alias that is missing from $packName";
			}
		}
	}
}

if($errors !== []){
	foreach(array_unique($errors) as $error){
		fwrite(STDERR, $error . "\n");
	}
	exit(1);
}
fwrite(STDOUT, "Validated " . count($plugins) . " example plugin entries and " . count($packNames) . " resource packs, including metadata, identifiers, UUIDs, JSON, texture references, and localization files.\n");
