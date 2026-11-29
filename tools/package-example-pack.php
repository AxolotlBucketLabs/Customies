<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$source = $root . "/examples/packs/CustomiesExamples_RP";
$outputDirectory = $root . "/build/examples";
$archivePath = $outputDirectory . "/CustomiesExamples.mcpack";

if(!class_exists(ZipArchive::class)){
	throw new RuntimeException("The zip extension is required to package the example resource pack");
}
if(!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)){
	throw new RuntimeException("Could not create the example build directory");
}

$files = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));
foreach($iterator as $file){
	if($file instanceof SplFileInfo && $file->isFile()){
		$relativePath = substr($file->getPathname(), strlen($source) + 1);
		if($relativePath === "README.md"){
			continue;
		}
		$files[str_replace(DIRECTORY_SEPARATOR, "/", $relativePath)] = $file->getPathname();
	}
}
ksort($files, SORT_STRING);
if(!isset($files["manifest.json"])){
	throw new RuntimeException("The example resource pack is missing its root manifest or content files");
}

$archive = new ZipArchive();
$result = $archive->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
if($result !== true){
	throw new RuntimeException("Could not create the example resource pack archive: $result");
}
foreach($files as $relativePath => $absolutePath){
	if(!$archive->addFile($absolutePath, $relativePath)){
		$archive->close();
		throw new RuntimeException("Could not add $relativePath to the resource pack archive");
	}
}
if(!$archive->close()){
	throw new RuntimeException("Could not finalize the example resource pack archive");
}

$verification = new ZipArchive();
if($verification->open($archivePath) !== true){
	throw new RuntimeException("The generated resource pack archive cannot be reopened");
}
foreach(array_keys($files) as $relativePath){
	if($verification->locateName($relativePath) === false){
		$verification->close();
		throw new RuntimeException("The generated resource pack archive is missing $relativePath");
	}
}
if($verification->locateName("manifest.json") === false || $verification->numFiles !== count($files)){
	$verification->close();
	throw new RuntimeException("The generated resource pack archive layout is invalid");
}
$verification->close();

fwrite(STDOUT, "Packaged and checked " . count($files) . " resource pack files at $archivePath\n");
