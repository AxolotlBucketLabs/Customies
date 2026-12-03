<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__);
$roots = ["src", "tests", "tools", "examples", "bin"];
/** @var list<string> $files */
$files = [];
foreach ($roots as $root) {
    $path = $projectRoot . DIRECTORY_SEPARATOR . $root;
    if (!is_dir($path)) {
        continue;
    }

    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (!$file instanceof SplFileInfo) {
            continue;
        }
        if ($file->isFile() && $file->getExtension() === "php") {
            $files[] = $file->getPathname();
        }
    }
}

sort($files, SORT_STRING);
if ($files === []) {
    fwrite(STDERR, "No first-party PHP files were found to lint.\n");
    exit(1);
}

$failed = false;
foreach ($files as $file) {
    $process = proc_open(
        [PHP_BINARY, "-l", $file],
        [
            0 => ["pipe", "r"],
            1 => ["pipe", "w"],
            2 => ["pipe", "w"],
        ],
        $pipes,
        $projectRoot,
    );
    if (!is_resource($process)) {
        fwrite(STDERR, "Could not start PHP syntax validation for $file.\n");
        exit(1);
    }

    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $status = proc_close($process);
    if ($status !== 0) {
        $failed = true;
        fwrite(STDERR, $stderr . $stdout);
        continue;
    }
    fwrite(STDOUT, "No syntax errors detected in " . substr($file, strlen($projectRoot) + 1) . ".\n");
}

exit($failed ? 1 : 0);
