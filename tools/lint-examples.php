<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$catalogPath = $root . "/examples/catalog.json";
$errors = [];

/** @return mixed */
function readJson(string $path): mixed
{
    $contents = file_get_contents($path);
    if ($contents === false) {
        throw new RuntimeException("Could not read $path");
    }
    return json_decode($contents, true, flags: JSON_THROW_ON_ERROR);
}

/** @return array<string, mixed>|null */
function stringKeyedMap(mixed $value): ?array
{
    if (!is_array($value)) {
        return null;
    }
    $result = [];
    foreach ($value as $key => $entry) {
        if (!is_string($key)) {
            return null;
        }
        $result[$key] = $entry;
    }
    return $result;
}

/** @return list<string> */
function childDirectories(string $path): array
{
    $entries = scandir($path);
    if ($entries === false) {
        throw new RuntimeException("Could not list $path");
    }
    $directories = [];
    foreach ($entries as $entry) {
        if ($entry !== "." && $entry !== ".." && is_dir($path . DIRECTORY_SEPARATOR . $entry)) {
            $directories[] = $entry;
        }
    }
    sort($directories, SORT_STRING);
    return $directories;
}

function isUuid(string $value): bool
{
    return preg_match('/^[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/i', $value) === 1;
}

function relativeToRoot(string $path, string $root): string
{
    return str_replace(DIRECTORY_SEPARATOR, "/", substr($path, strlen($root) + 1));
}

/**
 * @param array<string, mixed> $description
 * @param array<string, array<string, mixed>> $geometries
 * @param array<string, true> $animationNames
 * @param array<string, true> $renderControllerNames
 * @return list<string>
 */
function validateClientDefinition(
    array $description,
    string $definitionPath,
    string $packPath,
    array $geometries,
    array $animationNames,
    array $renderControllerNames,
): array {
    $errors = [];
    $identifier = $description["identifier"] ?? null;
    if (!is_string($identifier) || preg_match('~^[a-z0-9_.-]+:[a-z0-9_./-]+$~i', $identifier) !== 1) {
        $errors[] = "$definitionPath has a missing or invalid custom content identifier";
    }

    $geometryReferences = $description["geometry"] ?? [];
    if (is_array($geometryReferences)) {
        foreach ($geometryReferences as $geometryReference) {
            if (!is_string($geometryReference) || str_starts_with($geometryReference, "geometry.player.")) {
                continue;
            }
            if (!isset($geometries[$geometryReference])) {
                $errors[] = "$definitionPath references missing geometry $geometryReference";
                continue;
            }
            $geometryDescription = $geometries[$geometryReference];
            $width = $geometryDescription["texture_width"] ?? null;
            $height = $geometryDescription["texture_height"] ?? null;
            $textures = $description["textures"] ?? [];
            if (!is_int($width) || !is_int($height) || !is_array($textures)) {
                continue;
            }
            foreach ($textures as $texturePath) {
                if (!is_string($texturePath) || $texturePath === "textures/misc/enchanted_item_glint") {
                    continue;
                }
                $pngPath = $packPath . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $texturePath) . ".png";
                $imageSize = is_file($pngPath) ? getimagesize($pngPath) : false;
                if ($imageSize === false) {
                    continue;
                }
                if ($imageSize[0] !== $width || $imageSize[1] !== $height) {
                    $errors[] = "$definitionPath uses $texturePath at {$imageSize[0]}x{$imageSize[1]}, but geometry $geometryReference declares {$width}x{$height}";
                }
            }
        }
    }

    $textures = $description["textures"] ?? [];
    if (is_array($textures)) {
        foreach ($textures as $texturePath) {
            if (!is_string($texturePath) || $texturePath === "textures/misc/enchanted_item_glint") {
                continue;
            }
            $pngPath = $packPath . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $texturePath) . ".png";
            if (!is_file($pngPath)) {
                $errors[] = "$definitionPath references missing texture $texturePath";
            }
        }
    }

    foreach (["render_controllers" => $renderControllerNames] as $key => $availableNames) {
        $references = $description[$key] ?? [];
        if (!is_array($references)) {
            continue;
        }
        foreach ($references as $reference) {
            if (!is_string($reference) || in_array($reference, ["controller.render.item_default", "controller.render.armor"], true)) {
                continue;
            }
            if (!isset($availableNames[$reference])) {
                $errors[] = "$definitionPath references missing render controller $reference";
            }
        }
    }

    $animations = $description["animations"] ?? [];
    if (is_array($animations)) {
        foreach ($animations as $animation) {
            if (is_string($animation) && !isset($animationNames[$animation])) {
                $errors[] = "$definitionPath references missing animation $animation";
            }
        }
    }

    return $errors;
}

function directoryContainsFiles(string $path): bool
{
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $entry) {
        if ($entry instanceof SplFileInfo && $entry->isFile()) {
            return true;
        }
    }
    return false;
}

if (!is_file($catalogPath)) {
    throw new RuntimeException("The examples catalog is missing");
}
$catalog = readJson($catalogPath);
if (!is_array($catalog) || !is_array($catalog["plugins"] ?? null) || !is_array($catalog["packs"] ?? null)) {
    throw new RuntimeException("The examples catalog must define plugin and pack lists");
}

$plugins = [];
foreach ($catalog["plugins"] as $entry) {
    if (!is_array($entry) || !is_string($entry["directory"] ?? null) || (($entry["pack"] ?? null) !== null && !is_string($entry["pack"]))) {
        $errors[] = "Every catalog plugin must have a directory and an optional pack name";
        continue;
    }
    $plugins[] = ["directory" => $entry["directory"], "pack" => $entry["pack"] ?? null];
}
/** @var list<array{directory: string, pack: ?string}> $plugins */
$packNames = [];
foreach ($catalog["packs"] as $packName) {
    if (!is_string($packName) || $packName === "") {
        $errors[] = "Every catalog pack name must be a nonempty string";
        continue;
    }
    $packNames[] = $packName;
}

$pluginRoot = $root . "/examples/plugins";
$packRoot = $root . "/examples/packs";
$actualPlugins = array_values(array_filter(
    childDirectories($pluginRoot),
    static fn(string $directory): bool => directoryContainsFiles($pluginRoot . DIRECTORY_SEPARATOR . $directory),
));
$actualPacks = array_values(array_filter(
    childDirectories($packRoot),
    static fn(string $directory): bool => directoryContainsFiles($packRoot . DIRECTORY_SEPARATOR . $directory),
));
$expectedPlugins = array_column($plugins, "directory");
$expectedPacks = $packNames;
sort($expectedPlugins, SORT_STRING);
sort($expectedPacks, SORT_STRING);
if ($actualPlugins !== $expectedPlugins) {
    $errors[] = "Plugin directories do not match examples/catalog.json";
}
if ($actualPacks !== $expectedPacks) {
    $errors[] = "Resource pack directories do not match examples/catalog.json";
}

$pluginNames = [];
$identifiers = [];
$pluginTextureReferences = [];
$pluginIdentifiers = [];
foreach ($plugins as $plugin) {
    $name = $plugin["directory"];
    $path = $pluginRoot . DIRECTORY_SEPARATOR . $name;
    $metadataPath = $path . "/plugin.yml";
    if (!is_file($metadataPath) || !is_file($path . "/README.md")) {
        $errors[] = "$name must include plugin.yml and README.md";
        continue;
    }
    if (!function_exists("yaml_parse_file")) {
        throw new RuntimeException("The yaml extension is required to validate example plugin metadata");
    }
    $metadata = yaml_parse_file($metadataPath);
    if (!is_array($metadata)) {
        $errors[] = "$metadataPath is not a valid plugin.yml mapping";
        continue;
    }
    $pluginName = $metadata["name"] ?? null;
    $main = $metadata["main"] ?? null;
    $prefix = $metadata["src-namespace-prefix"] ?? null;
    $dependencies = $metadata["depend"] ?? null;
    if (!is_string($pluginName) || !is_string($main) || !is_string($prefix) || !str_starts_with($main, $prefix . "\\")) {
        $errors[] = "$metadataPath has invalid plugin name, main class, or namespace prefix";
        continue;
    }
    if (($metadata["load"] ?? null) !== "STARTUP" || !is_array($dependencies) || !in_array("Customies", $dependencies, true)) {
        $errors[] = "$metadataPath must load at STARTUP and depend on Customies";
    }
    if (isset($pluginNames[$pluginName])) {
        $errors[] = "Example plugin name $pluginName is repeated";
    }
    $pluginNames[$pluginName] = true;
    $mainClass = substr($main, strlen($prefix) + 1);
    $mainPath = $path . "/src/" . str_replace("\\", DIRECTORY_SEPARATOR, $mainClass) . ".php";
    if (!is_file($mainPath)) {
        $errors[] = "$metadataPath points to missing source $mainPath";
    }

    $sourceConstants = [];
    $sourceIterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path . "/src", FilesystemIterator::SKIP_DOTS));
    foreach ($sourceIterator as $sourceFile) {
        if (!$sourceFile instanceof SplFileInfo || !$sourceFile->isFile() || $sourceFile->getExtension() !== "php") {
            continue;
        }
        $source = file_get_contents($sourceFile->getPathname());
        if (!is_string($source)) {
            $errors[] = "Could not read example source " . relativeToRoot($sourceFile->getPathname(), $root);
            continue;
        }
        if (preg_match_all('~\bconst\s+([A-Z0-9_]+)\s*=\s*"([a-z0-9_.-]+:[a-z0-9_./-]+)"~i', $source, $matches, PREG_SET_ORDER) !== false) {
            foreach ($matches as $match) {
                $constantName = $match[1];
                $identifier = $match[2];
                $sourceConstants[$constantName] = $identifier;
                $pluginIdentifiers[$name][] = $identifier;
                if (str_contains(strtolower($constantName), "texture")) {
                    $pluginTextureReferences[$name][] = $identifier;
                }
                if (isset($identifiers[$identifier]) && $identifiers[$identifier] !== $name) {
                    $errors[] = "Identifier $identifier is declared by both {$identifiers[$identifier]} and $name";
                }
                $identifiers[$identifier] = $name;
            }
        }
        if (preg_match_all('/setString\("texture",\s*(?:"([^"]+)"|self::([A-Z0-9_]+))\s*\)/', $source, $matches, PREG_SET_ORDER) !== false) {
            foreach ($matches as $match) {
                $literalReference = $match[1] ?? "";
                $constantName = $match[2] ?? "";
                $textureReference = $literalReference !== "" ? $literalReference : ($sourceConstants[$constantName] ?? null);
                if ($textureReference === null) {
                    $errors[] = "$name has an unresolved texture constant in " . relativeToRoot($sourceFile->getPathname(), $root);
                } else {
                    $pluginTextureReferences[$name][] = $textureReference;
                }
            }
        }
        if (preg_match_all('/self::face\("([^"]+)"\)/', $source, $matches) !== false) {
            $pluginTextureReferences[$name] = [...($pluginTextureReferences[$name] ?? []), ...$matches[1]];
        }
        if (preg_match_all('/BlockPalette::fullCube\("([^"]+)"\)/', $source, $matches) !== false) {
            foreach ($matches[1] as $textureReference) {
                if (str_contains($textureReference, ":")) {
                    $pluginTextureReferences[$name][] = $textureReference;
                }
            }
        }
        if (preg_match_all('/BlockPalette::fullCubeFaces\((.*?)\)/s', $source, $paletteCalls) !== false) {
            foreach ($paletteCalls[1] as $paletteCall) {
                if (preg_match_all('/(?:up|down|north|south|east|west):\s*(?:"([^"]+)"|self::([A-Z0-9_]+))/', $paletteCall, $textureMatches, PREG_SET_ORDER) !== false) {
                    foreach ($textureMatches as $textureMatch) {
                        $literalReference = $textureMatch[1] ?? "";
                        $constantName = $textureMatch[2] ?? "";
                        $textureReference = $literalReference !== "" ? $literalReference : ($sourceConstants[$constantName] ?? null);
                        if ($textureReference === null) {
                            $errors[] = "$name has an unresolved face texture constant in " . relativeToRoot($sourceFile->getPathname(), $root);
                        } elseif (str_contains($textureReference, ":")) {
                            $pluginTextureReferences[$name][] = $textureReference;
                        }
                    }
                }
            }
        }
    }
}

$uuidOwners = [];
$textureAliasesByPack = [];
$resourceIdentifiersByPack = [];
foreach ($packNames as $packName) {
    $path = $packRoot . DIRECTORY_SEPARATOR . $packName;
    if (!is_file($path . "/README.md") || !is_file($path . "/manifest.json") || !is_file($path . "/ASSET_ATTRIBUTION.md")) {
        $errors[] = "$packName must include README.md, manifest.json, and ASSET_ATTRIBUTION.md";
        continue;
    }
    $geometryDefinitions = [];
    $animationNames = [];
    $renderControllerNames = [];
    $clientDescriptions = [];
    $attachableDescriptions = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (!$file instanceof SplFileInfo || !$file->isFile()) {
            continue;
        }
        if ($file->getExtension() === "json") {
            try {
                $json = readJson($file->getPathname());
            } catch (JsonException $exception) {
                $errors[] = "Invalid JSON at " . relativeToRoot($file->getPathname(), $root) . ": " . $exception->getMessage();
                continue;
            }
            $json = stringKeyedMap($json);
            if ($json === null) {
                continue;
            }
            $geometryList = $json["minecraft:geometry"] ?? null;
            if (is_array($geometryList) && array_is_list($geometryList)) {
                foreach ($geometryList as $geometry) {
                    $geometryMap = stringKeyedMap($geometry);
                    $description = stringKeyedMap($geometryMap["description"] ?? null);
                    $identifier = $description["identifier"] ?? null;
                    if ($description !== null && is_string($identifier)) {
                        $geometryDefinitions[$identifier] = $description;
                    }
                }
            }
            $animations = $json["animations"] ?? null;
            if (is_array($animations)) {
                foreach (array_keys($animations) as $animationName) {
                    if (is_string($animationName)) {
                        $animationNames[$animationName] = true;
                    }
                }
            }
            $renderControllers = $json["render_controllers"] ?? null;
            if (is_array($renderControllers)) {
                foreach (array_keys($renderControllers) as $controllerName) {
                    if (is_string($controllerName)) {
                        $renderControllerNames[$controllerName] = true;
                    }
                }
            }
            $clientEntity = $json["minecraft:client_entity"] ?? null;
            $clientEntity = stringKeyedMap($clientEntity);
            $clientDescription = stringKeyedMap($clientEntity["description"] ?? null);
            if ($clientDescription !== null) {
                $clientDescriptions[] = $clientDescription;
            }
            $attachable = $json["minecraft:attachable"] ?? null;
            $attachable = stringKeyedMap($attachable);
            $attachableDescription = stringKeyedMap($attachable["description"] ?? null);
            if ($attachableDescription !== null) {
                $attachableDescriptions[] = $attachableDescription;
            }
        }
    }
    $resourceIdentifiersByPack[$packName] = [];
    foreach ([...$clientDescriptions, ...$attachableDescriptions] as $description) {
        $definitionPath = $packName . " client definition";
        $identifier = $description["identifier"] ?? null;
        if (is_string($identifier)) {
            $resourceIdentifiersByPack[$packName][] = $identifier;
        }
        $errors = [...$errors, ...validateClientDefinition(
            $description,
            $definitionPath,
            $path,
            $geometryDefinitions,
            $animationNames,
            $renderControllerNames,
        )];
    }
    $licensePath = $path . "/LICENSES/MIT.txt";
    $license = is_file($licensePath) ? file_get_contents($licensePath) : false;
    if (!is_string($license) || !str_contains($license, "MIT License") || !str_contains($license, "Copyright (c)") || !str_contains($license, "Permission is hereby granted")) {
        $errors[] = "$packName must include an MIT copyright and license notice at LICENSES/MIT.txt";
    }
    $manifest = readJson($path . "/manifest.json");
    if (!is_array($manifest) || ($manifest["format_version"] ?? null) !== 2) {
        $errors[] = "$packName must use a format_version 2 manifest";
        continue;
    }
    $header = $manifest["header"] ?? null;
    $modules = $manifest["modules"] ?? null;
    $headerUuid = is_array($header) ? ($header["uuid"] ?? null) : null;
    $module = is_array($modules) ? ($modules[0] ?? null) : null;
    $moduleUuid = is_array($module) ? ($module["uuid"] ?? null) : null;
    if (!is_string($headerUuid) || !is_string($moduleUuid) || !isUuid($headerUuid) || !isUuid($moduleUuid) || strtolower($headerUuid) === strtolower($moduleUuid)) {
        $errors[] = "$packName must have distinct, valid header and module UUIDs";
    } else {
        foreach ([$headerUuid, $moduleUuid] as $uuid) {
            if (isset($uuidOwners[strtolower($uuid)])) {
                $errors[] = "Pack UUID $uuid is repeated by $packName and {$uuidOwners[strtolower($uuid)]}";
            }
            $uuidOwners[strtolower($uuid)] = $packName;
        }
    }
    $aliases = [];
    foreach (["textures/item_texture.json", "textures/terrain_texture.json"] as $atlasRelativePath) {
        $atlasPath = $path . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $atlasRelativePath);
        if (!is_file($atlasPath)) {
            continue;
        }
        $atlas = readJson($atlasPath);
        $data = is_array($atlas) ? ($atlas["texture_data"] ?? null) : null;
        if (!is_array($data)) {
            $errors[] = "$packName/$atlasRelativePath must contain texture_data";
            continue;
        }
        foreach ($data as $alias => $definition) {
            if (!is_string($alias) || !is_array($definition)) {
                $errors[] = "$packName/$atlasRelativePath contains an invalid texture entry";
                continue;
            }
            if (isset($aliases[$alias])) {
                $errors[] = "Texture alias $alias appears more than once in $packName";
            }
            $aliases[$alias] = true;
            $texturePaths = $definition["textures"] ?? null;
            $texturePaths = is_string($texturePaths) ? [$texturePaths] : $texturePaths;
            if (!is_array($texturePaths) || !array_is_list($texturePaths) || $texturePaths === []) {
                $errors[] = "$packName texture alias $alias must refer to one or more PNG paths";
                continue;
            }
            foreach ($texturePaths as $texturePath) {
                if (!is_string($texturePath)) {
                    $errors[] = "$packName texture alias $alias has a non-string PNG path";
                    continue;
                }
                $pngPath = $path . DIRECTORY_SEPARATOR . str_replace("/", DIRECTORY_SEPARATOR, $texturePath) . ".png";
                $bytes = is_file($pngPath) ? file_get_contents($pngPath) : false;
                if (!is_string($bytes) || strlen($bytes) < 24 || substr($bytes, 0, 8) !== "\x89PNG\r\n\x1a\n") {
                    $errors[] = "$packName texture alias $alias points to a missing or invalid PNG at $texturePath";
                }
            }
        }
    }
    $textureAliasesByPack[$packName] = $aliases;
    $languages = $path . "/texts/languages.json";
    $localization = $path . "/texts/en_US.lang";
    if (!is_file($languages) || !is_file($localization)) {
        $errors[] = "$packName must include texts/languages.json and texts/en_US.lang";
    } else {
        $languageList = readJson($languages);
        if (!is_array($languageList) || !in_array("en_US", $languageList, true)) {
            $errors[] = "$packName must declare en_US in languages.json";
        }
    }
}

foreach ($plugins as $plugin) {
    $name = $plugin["directory"];
    $packName = $plugin["pack"];
    $references = array_unique($pluginTextureReferences[$name] ?? []);
    if ($references !== [] && $packName === null) {
        $errors[] = "$name references custom texture aliases but has no resource pack in the examples catalog";
        continue;
    }
    if ($packName !== null && !in_array($packName, $packNames, true)) {
        $errors[] = "$name references missing resource pack $packName";
        continue;
    }
    if ($packName !== null) {
        foreach ($references as $alias) {
            if (!isset($textureAliasesByPack[$packName][$alias])) {
                $errors[] = "$name references texture alias $alias that is missing from $packName";
            }
        }
        foreach ($resourceIdentifiersByPack[$packName] ?? [] as $identifier) {
            if (($identifiers[$identifier] ?? null) !== $name) {
                $errors[] = "$packName client definition $identifier does not match an identifier registered by $name";
            }
        }
    }
}

if ($errors !== []) {
    foreach (array_unique($errors) as $error) {
        fwrite(STDERR, $error . "\n");
    }
    exit(1);
}
fwrite(STDOUT, "Validated " . count($plugins) . " example plugin entries and " . count($packNames) . " resource packs, including metadata, identifiers, UUIDs, JSON, texture references, and localization files.\n");
