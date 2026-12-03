<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$packsRoot = $root . "/examples/packs";
$outputRoot = $root . "/build/examples";
if (!class_exists(ZipArchive::class)) {
    throw new RuntimeException("The zip extension is required to package example resource packs");
}

$packs = [];
foreach (scandir($packsRoot) ?: [] as $entry) {
    $path = $packsRoot . DIRECTORY_SEPARATOR . $entry;
    if ($entry !== "." && $entry !== ".." && is_dir($path) && is_file($path . DIRECTORY_SEPARATOR . "manifest.json")) {
        $packs[$entry] = $path;
    }
}
if ($packs === []) {
    throw new RuntimeException("No example resource packs were found");
}
ksort($packs, SORT_STRING);

if (!is_dir($outputRoot) && !mkdir($outputRoot, 0777, true) && !is_dir($outputRoot)) {
    throw new RuntimeException("Could not create the example build directory");
}

foreach ($packs as $packName => $source) {
    $archiveName = preg_replace('/_RP$/', '', $packName);
    if (!is_string($archiveName) || $archiveName === "") {
        throw new LogicException("Could not derive an archive name for $packName");
    }
    $archivePath = $outputRoot . DIRECTORY_SEPARATOR . $archiveName . ".mcpack";
    $files = [];
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (!$file instanceof SplFileInfo || !$file->isFile() || $file->getFilename() === "README.md") {
            continue;
        }
        $relativePath = substr($file->getPathname(), strlen($source) + 1);
        $files[str_replace(DIRECTORY_SEPARATOR, "/", $relativePath)] = $file->getPathname();
    }
    ksort($files, SORT_STRING);
    if (!isset($files["manifest.json"]) || !isset($files["ASSET_ATTRIBUTION.md"])) {
        throw new RuntimeException("$packName must contain a root manifest and asset attribution");
    }

    $archive = new ZipArchive();
    $result = $archive->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    if ($result !== true) {
        throw new RuntimeException("Could not create $archivePath: $result");
    }
    foreach ($files as $relativePath => $absolutePath) {
        if (
            !$archive->addFile($absolutePath, $relativePath)
            || !$archive->setMtimeName($relativePath, 315532800)
            || !$archive->setCompressionName($relativePath, ZipArchive::CM_DEFLATE, 9)
        ) {
            $archive->close();
            throw new RuntimeException("Could not add reproducible archive entry $relativePath");
        }
    }
    if (!$archive->close()) {
        throw new RuntimeException("Could not finalize $archivePath");
    }

    $verification = new ZipArchive();
    if ($verification->open($archivePath) !== true) {
        throw new RuntimeException("Generated resource pack $archivePath cannot be reopened");
    }
    foreach (array_keys($files) as $relativePath) {
        if ($verification->locateName($relativePath) === false) {
            $verification->close();
            throw new RuntimeException("$archiveName.mcpack is missing $relativePath");
        }
    }
    if ($verification->locateName("manifest.json") === false || $verification->numFiles !== count($files)) {
        $verification->close();
        throw new RuntimeException("$archiveName.mcpack has an invalid archive layout");
    }
    $verification->close();
    fwrite(STDOUT, "Packaged and checked " . count($files) . " files at $archivePath\n");
}
