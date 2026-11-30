<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__);
$subjectRoot = getenv('GOLEM_SUBJECT_ROOT');
$serverRoot = getenv('AXOLOTL_POCKETMINE_ROOT');
$golemPocketMine = getenv('GOLEM_POCKETMINE');
$extraPluginsJson = getenv('GOLEM_WITH_PLUGINS');

if($subjectRoot === false || $subjectRoot === '' || $extraPluginsJson === false || $extraPluginsJson === ''){
	fwrite(STDERR, "Set GOLEM_SUBJECT_ROOT and GOLEM_WITH_PLUGINS to run the consumer ecosystem scenario.\n");
	exit(2);
}

$subject = realpath($subjectRoot);
$serverPhar = $serverRoot === false || trim($serverRoot) === '' ? false : realpath($serverRoot . DIRECTORY_SEPARATOR . 'PocketMine-MP.phar');
$golemPocketMine = $golemPocketMine === false ? '' : trim($golemPocketMine);
$serverArgument = $golemPocketMine !== ''
	? '--pocketmine=' . $golemPocketMine
	: ($serverPhar !== false ? '--phar=' . $serverPhar : null);
$testDirectory = realpath($projectRoot . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . 'scenarios' . DIRECTORY_SEPARATOR . 'consumers');
$golem = $projectRoot . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'achedon12' . DIRECTORY_SEPARATOR . 'golem' . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'golem';

if($subject === false || !is_file($subject . DIRECTORY_SEPARATOR . 'plugin.yml') || !is_dir($subject . DIRECTORY_SEPARATOR . 'src')){
	fwrite(STDERR, "GOLEM_SUBJECT_ROOT must point to a plugin checkout.\n");
	exit(2);
}
if($serverArgument === null){
	fwrite(STDERR, "Set GOLEM_POCKETMINE to an official Axolotl-MP release or provide an official server PHAR through AXOLOTL_POCKETMINE_ROOT.\n");
	exit(2);
}
if($testDirectory === false || !is_file($golem)){
	fwrite(STDERR, "Install project dependencies and ensure the consumer scenario is present.\n");
	exit(2);
}

try{
	$extraPlugins = json_decode($extraPluginsJson, true, flags: JSON_THROW_ON_ERROR);
}catch(JsonException $exception){
	fwrite(STDERR, "GOLEM_WITH_PLUGINS must be valid JSON: " . $exception->getMessage() . "\n");
	exit(2);
}
if(!is_array($extraPlugins) || !array_is_list($extraPlugins) || $extraPlugins === []){
	fwrite(STDERR, "GOLEM_WITH_PLUGINS must be a non-empty JSON list of paths.\n");
	exit(2);
}

$resolvedPlugins = [];
foreach($extraPlugins as $path){
	if(!is_string($path)){
		fwrite(STDERR, "GOLEM_WITH_PLUGINS entries must be paths.\n");
		exit(2);
	}
	$resolved = realpath($path);
	if($resolved === false || (!is_file($resolved) && !is_dir($resolved))){
		fwrite(STDERR, "Golem plugin path does not exist: $path\n");
		exit(2);
	}
	$resolvedPlugins[] = $resolved;
}

$command = [
	PHP_BINARY,
	$golem,
	'--path=' . $subject,
	'--tests=' . $testDirectory,
	$serverArgument,
	'--with=' . implode(',', $resolvedPlugins),
	'--timeout=600'
];
$process = proc_open($command, [STDIN, STDOUT, STDERR], $pipes, $projectRoot);
if(!is_resource($process)){
	fwrite(STDERR, "Unable to start Golem.\n");
	exit(2);
}

exit(proc_close($process));
