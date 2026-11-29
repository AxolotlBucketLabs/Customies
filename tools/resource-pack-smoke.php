<?php

declare(strict_types=1);

$packPath = getenv("CUSTOMIES_RESOURCE_PACK") ?: dirname(__DIR__) . "/build/examples/CustomiesExamples.mcpack";
if(!is_file($packPath)){
	throw new RuntimeException("The example resource pack is missing at $packPath");
}

require __DIR__ . "/axolotl-server-bootstrap.php";

$pack = new pocketmine\resourcepacks\ZippedResourcePack($packPath);
if($pack->getPackId() !== "feb4dee3-e156-460c-b0f3-fc5a24fb6805" || $pack->getPackName() !== "Customies Examples"){
	throw new RuntimeException("Axolotl-MP read unexpected example resource pack metadata");
}
$size = $pack->getPackSize();
if($size < 1){
	throw new RuntimeException("The example resource pack archive must not be empty");
}
$contents = $pack->getPackChunk(0, $size);
if(strlen($contents) !== $size || !hash_equals($pack->getSha256(false), hash("sha256", $contents, true))){
	throw new RuntimeException("Axolotl-MP resource pack bytes or SHA-256 do not match the archive");
}

fwrite(STDOUT, "Axolotl-MP loaded the example resource pack manifest and verified its full transfer chunk and SHA-256.\n");
