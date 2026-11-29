<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$errors = [];
$packRoot = $root . "/examples/packs/CustomiesExamples_RP";
$pluginRoot = $root . "/examples/plugins";

/** @return mixed */
function readJson(string $path) : mixed{
	$data = file_get_contents($path);
	if($data === false){
		throw new RuntimeException("Could not read $path");
	}
	return json_decode($data, true, flags: JSON_THROW_ON_ERROR);
}

/**
 * @param array<mixed, mixed> $document
 * @param list<string|int> $path
 * @return mixed
 */
function readPath(array $document, array $path) : mixed{
	$value = $document;
	foreach($path as $key){
		if(!is_array($value) || !array_key_exists($key, $value)){
			return null;
		}
		$value = $value[$key];
	}
	return $value;
}

foreach(["QuickStart", "Showcase"] as $pluginName){
	$pluginPath = $pluginRoot . DIRECTORY_SEPARATOR . $pluginName;
	$metadataPath = $pluginPath . DIRECTORY_SEPARATOR . "plugin.yml";
	if(!function_exists("yaml_parse_file")){
		$errors[] = "The yaml extension is required to validate example plugin metadata";
		break;
	}
	$metadata = yaml_parse_file($metadataPath);
	if(!is_array($metadata)){
		$errors[] = "$metadataPath is not a valid plugin.yml mapping";
		continue;
	}
	$dependencies = $metadata["depend"] ?? null;
	if(($metadata["load"] ?? null) !== "STARTUP" || !is_array($dependencies) || !in_array("Customies", $dependencies, true)){
		$errors[] = "$metadataPath must load during STARTUP and depend on Customies";
	}
	$main = $metadata["main"] ?? null;
	$prefix = $metadata["src-namespace-prefix"] ?? null;
	if(!is_string($main) || !is_string($prefix) || !str_starts_with($main, $prefix . "\\")){
		$errors[] = "$metadataPath main class must use its source namespace prefix";
		continue;
	}
	$relativeClass = substr($main, strlen($prefix) + 1);
	$mainPath = $pluginPath . DIRECTORY_SEPARATOR . "src" . DIRECTORY_SEPARATOR . str_replace("\\", DIRECTORY_SEPARATOR, $relativeClass) . ".php";
	if(!is_file($mainPath)){
		$errors[] = "$metadataPath points to missing source $mainPath";
	}
}

$jsonFiles = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($packRoot, FilesystemIterator::SKIP_DOTS));
foreach($iterator as $file){
	if($file instanceof SplFileInfo && $file->isFile()){
		if($file->getExtension() === "json"){
			$jsonFiles[] = $file->getPathname();
			try{
				readJson($file->getPathname());
			}catch(JsonException $exception){
				$errors[] = "Invalid resource pack JSON at " . substr($file->getPathname(), strlen($root) + 1) . ": " . $exception->getMessage();
			}
		}
	}
}

$manifest = readJson($packRoot . "/manifest.json");
if(!is_array($manifest) || ($manifest["format_version"] ?? null) !== 2){
	$errors[] = "The resource pack manifest must use format_version 2";
}else{
	$header = $manifest["header"] ?? null;
	$modules = $manifest["modules"] ?? null;
	$headerUuid = is_array($header) ? ($header["uuid"] ?? null) : null;
	$module = is_array($modules) ? ($modules[0] ?? null) : null;
	$moduleUuid = is_array($module) ? ($module["uuid"] ?? null) : null;
	if(!is_string($headerUuid) || !is_string($moduleUuid) || $headerUuid === $moduleUuid || preg_match('/^[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/i', $headerUuid) !== 1 || preg_match('/^[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/i', $moduleUuid) !== 1){
		$errors[] = "The resource pack header and module UUIDs must be valid and distinct";
	}
}

$declaredTextureAliases = [];
foreach([
	"textures/item_texture.json" => ["quickstart:star_shard", "showcase:crystal_fragment", "showcase:berry_tart", "showcase:field_pickaxe"],
	"textures/terrain_texture.json" => ["showcase:crystal_ore"]
] as $atlasPath => $expectedKeys){
	$atlas = readJson($packRoot . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $atlasPath));
	$data = is_array($atlas) ? ($atlas["texture_data"] ?? null) : null;
	if(!is_array($data)){
		$errors[] = "$atlasPath must contain a texture_data mapping";
		continue;
	}
	foreach(array_keys($data) as $alias){
		if(is_string($alias)){
			$declaredTextureAliases[] = $alias;
		}
	}
	foreach($expectedKeys as $key){
		$texture = $data[$key] ?? null;
		$texturePath = is_array($texture) ? ($texture["textures"] ?? null) : null;
		if(!is_string($texturePath)){
			$errors[] = "$atlasPath does not define expected alias $key";
			continue;
		}
		$pngPath = $packRoot . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $texturePath) . ".png";
		$bytes = is_file($pngPath) ? file_get_contents($pngPath) : false;
		if(!is_string($bytes) || substr($bytes, 0, 8) !== "\x89PNG\r\n\x1a\n" || strlen($bytes) < 24){
			$errors[] = "$atlasPath points to a missing or invalid PNG for $key";
		}
	}
}

$sourceIterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($pluginRoot, FilesystemIterator::SKIP_DOTS));
foreach($sourceIterator as $sourceFile){
	if(!$sourceFile instanceof SplFileInfo || !$sourceFile->isFile() || $sourceFile->getExtension() !== "php"){
		continue;
	}
	$source = file_get_contents($sourceFile->getPathname());
	if(!is_string($source)){
		$errors[] = "Could not read example source {$sourceFile->getPathname()}";
		continue;
	}
	if(preg_match_all('/setString\("texture",\s*"([^"]+)"\)/', $source, $matches) !== false){
		foreach($matches[1] as $alias){
			if(!in_array($alias, $declaredTextureAliases, true)){
				$errors[] = "Example source references texture alias $alias without a resource pack atlas entry";
			}
		}
	}
}

$languages = readJson($packRoot . "/texts/languages.json");
$localization = file_get_contents($packRoot . "/texts/en_US.lang");
if(!is_array($languages) || !in_array("en_US", $languages, true) || !is_string($localization)){
	$errors[] = "The pack must include en_US in languages.json and provide texts/en_US.lang";
}else{
	foreach([
		"item.quickstart:star_shard.name",
		"item.showcase:crystal_fragment.name",
		"item.showcase:berry_tart.name",
		"item.showcase:field_pickaxe.name",
		"tile.showcase:crystal_ore.name",
		"entity.showcase:guide.name"
	] as $translationKey){
		if(!str_contains($localization, $translationKey . "=")){
			$errors[] = "Missing example localization key $translationKey";
		}
	}
}

$clientEntity = readJson($packRoot . "/entity/guide.entity.json");
$entityDescription = is_array($clientEntity) ? readPath($clientEntity, ["minecraft:client_entity", "description"]) : null;
if(!is_array($entityDescription) || ($entityDescription["identifier"] ?? null) !== "showcase:guide"){
	$errors[] = "The resource pack client entity identifier must match showcase:guide";
}else{
	$geometryReference = $entityDescription["geometry"] ?? null;
	$geometryName = is_array($geometryReference) ? ($geometryReference["default"] ?? null) : null;
	$renderControllers = $entityDescription["render_controllers"] ?? null;
	$renderController = is_array($renderControllers) ? ($renderControllers[0] ?? null) : null;
	$geometry = readJson($packRoot . "/models/entity/guide.geo.json");
	$geometryDescription = is_array($geometry) ? readPath($geometry, ["minecraft:geometry", 0, "description"]) : null;
	$geometryId = is_array($geometryDescription) ? ($geometryDescription["identifier"] ?? null) : null;
	$controllerData = readJson($packRoot . "/render_controllers/guide.render_controllers.json");
	$controllerMap = is_array($controllerData) ? ($controllerData["render_controllers"] ?? null) : null;
	if(!is_string($geometryName) || $geometryName !== $geometryId){
		$errors[] = "The client entity geometry reference does not match the geometry file";
	}
	if(!is_string($renderController) || !is_array($controllerMap) || !isset($controllerMap[$renderController])){
		$errors[] = "The client entity render controller reference is missing";
	}
	$textureReference = $entityDescription["textures"] ?? null;
	if(!is_array($textureReference) || ($textureReference["default"] ?? null) !== "textures/entity/guide"){
		$errors[] = "The client entity texture reference must match the example texture path";
	}
}

if($errors !== []){
	foreach(array_unique($errors) as $error){
		fwrite(STDERR, $error . "\n");
	}
	exit(1);
}
fwrite(STDOUT, "Example plugin metadata, resource JSON, atlas PNGs, entity references, UUIDs, and localization passed validation (" . count($jsonFiles) . " JSON files).\n");
