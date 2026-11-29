<?php

declare(strict_types=1);

$serverRoot = getenv("AXOLOTL_POCKETMINE_ROOT");
if($serverRoot === false || trim($serverRoot) === ""){
	throw new RuntimeException("AXOLOTL_POCKETMINE_ROOT must point to an Axolotl-MP checkout with Composer dependencies installed");
}
$serverRoot = rtrim($serverRoot, "/\\");

$serverAutoload = $serverRoot . "/vendor/autoload.php";
if(!is_file($serverAutoload)){
	throw new RuntimeException("Axolotl-MP Composer autoload was not found at $serverAutoload");
}
if(!is_dir($serverRoot . "/src")){
	throw new RuntimeException("Axolotl-MP source directory was not found at $serverRoot/src");
}

require_once $serverAutoload;

spl_autoload_register(static function(string $class) use ($serverRoot) : void{
	$prefix = "pocketmine\\";
	if(!str_starts_with($class, $prefix)){
		return;
	}

	$relativePath = str_replace("\\", DIRECTORY_SEPARATOR, substr($class, strlen($prefix))) . ".php";
	foreach(["src", "generated"] as $directory){
		$file = $serverRoot . DIRECTORY_SEPARATOR . $directory . DIRECTORY_SEPARATOR . $relativePath;
		if(is_file($file)){
			require_once $file;
			return;
		}
	}
}, true, true);
