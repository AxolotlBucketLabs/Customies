<?php

declare(strict_types=1);

$root = dirname(__DIR__, 3);
$buildDirectory = getenv("CUSTOMIES_EXAMPLE_PACK_DIRECTORY") ?: $root . "/build/examples";
$catalogContents = file_get_contents($root . "/examples/catalog.json");
if ($catalogContents === false) {
    throw new RuntimeException("Could not read the example catalog");
}
$catalog = json_decode($catalogContents, true, flags: JSON_THROW_ON_ERROR);
if (!is_array($catalog) || !is_array($catalog["packs"] ?? null)) {
    throw new RuntimeException("The example catalog does not contain a pack list");
}

require $root . "/tools/axolotl-server-bootstrap.php";

$checked = 0;
foreach ($catalog["packs"] as $packName) {
    if (!is_string($packName) || preg_match('/_RP$/', $packName) !== 1) {
        throw new RuntimeException("The example catalog contains an invalid resource pack name");
    }
    $archiveName = preg_replace('/_RP$/', '', $packName);
    if (!is_string($archiveName) || $archiveName === "") {
        throw new LogicException("Could not derive an archive name for $packName");
    }
    $packPath = $buildDirectory . DIRECTORY_SEPARATOR . $archiveName . ".mcpack";
    if (!is_file($packPath)) {
        throw new RuntimeException("The example resource pack is missing at $packPath");
    }
    $manifestContents = file_get_contents($root . "/examples/packs/" . $packName . "/manifest.json");
    if ($manifestContents === false) {
        throw new RuntimeException("Could not read the manifest for $packName");
    }
    $manifest = json_decode($manifestContents, true, flags: JSON_THROW_ON_ERROR);
    $header = is_array($manifest) ? ($manifest["header"] ?? null) : null;
    $uuid = is_array($header) ? ($header["uuid"] ?? null) : null;
    $name = is_array($header) ? ($header["name"] ?? null) : null;
    if (!is_string($uuid) || !is_string($name)) {
        throw new RuntimeException("$packName has invalid resource pack metadata");
    }

    $pack = new pocketmine\resourcepacks\ZippedResourcePack($packPath);
    if ($pack->getPackId() !== $uuid || $pack->getPackName() !== $name) {
        throw new RuntimeException("Axolotl-MP read unexpected metadata for $packName");
    }
    $size = $pack->getPackSize();
    if ($size < 1) {
        throw new RuntimeException("$packName archive must not be empty");
    }
    $contents = $pack->getPackChunk(0, $size);
    if (strlen($contents) !== $size || !hash_equals($pack->getSha256(false), hash("sha256", $contents, true))) {
        throw new RuntimeException("Axolotl-MP resource pack bytes or SHA-256 do not match $packName");
    }
    ++$checked;
}

fwrite(STDOUT, "Axolotl-MP loaded and verified $checked standalone resource pack manifests, transfer chunks, and SHA-256 hashes.\n");
