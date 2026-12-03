<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__);
$markdownFiles = [$projectRoot . "/README.md", $projectRoot . "/CHANGELOG.md"];
foreach (["docs", "examples", "tests"] as $directory) {
    $path = $projectRoot . DIRECTORY_SEPARATOR . $directory;
    if (!is_dir($path)) {
        continue;
    }
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if ($file instanceof SplFileInfo && $file->isFile() && $file->getExtension() === "md") {
            $markdownFiles[] = $file->getPathname();
        }
    }
}
sort($markdownFiles, SORT_STRING);

$errors = [];
$snippetCount = 0;
foreach ($markdownFiles as $markdownFile) {
    $markdown = file_get_contents($markdownFile);
    if ($markdown === false) {
        $errors[] = "Could not read " . substr($markdownFile, strlen($projectRoot) + 1);
        continue;
    }
    $relativeMarkdown = substr($markdownFile, strlen($projectRoot) + 1);
    $insideFence = false;
    $fenceMarker = "";
    $openingLine = 0;
    $fenceLanguage = "";
    $code = [];
    $lineNumber = 0;
    foreach (preg_split('/\R/', $markdown) ?: [] as $line) {
        ++$lineNumber;
        if (!$insideFence) {
            if (preg_match('/^(`{3,}|~{3,})([^`]*)$/', $line, $matches) === 1) {
                $insideFence = true;
                $fenceMarker = $matches[1];
                $fenceLanguage = strtolower(trim($matches[2]));
                $openingLine = $lineNumber;
                $code = [];
            }
            continue;
        }
        if (preg_match('/^' . preg_quote($fenceMarker[0], '/') . '{' . strlen($fenceMarker) . ',}[ \t]*$/', $line) === 1) {
            if ($fenceLanguage === "php") {
                $snippet = implode("\n", $code);
                $snippet = preg_replace('/^\s*<\?php\b/', '', $snippet) ?? $snippet;
                if (preg_match('/^\s*(?:public|protected|private)\s+/i', $snippet) === 1) {
                    $source = "<?php class DocumentationSnippet{\n" . $snippet . "\n}";
                } else {
                    $source = "<?php\n" . $snippet;
                }
                try {
                    $tokens = token_get_all($source, TOKEN_PARSE);
                    $snippetCount += count($tokens) > 0 ? 1 : 0;
                } catch (ParseError $exception) {
                    $errors[] = "$relativeMarkdown:$openingLine has invalid PHP: {$exception->getMessage()}";
                }
            }
            $insideFence = false;
            $code = [];
            continue;
        }
        $code[] = $line;
    }
    if ($insideFence) {
        $errors[] = "$relativeMarkdown:$openingLine has an unclosed code fence";
    }

    if (preg_match_all('/(?<!!)\[[^\]]+\]\(([^)\s]+)(?:\s+"[^"]*")?\)/', $markdown, $links) !== false) {
        foreach ($links[1] as $link) {
            if (preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/|#)/i', $link) === 1) {
                continue;
            }
            $target = explode("#", explode("?", $link, 2)[0], 2)[0];
            if ($target === "") {
                continue;
            }
            $resolved = dirname($markdownFile) . DIRECTORY_SEPARATOR . str_replace(["/", "\\"], DIRECTORY_SEPARATOR, rawurldecode($target));
            if (!file_exists($resolved)) {
                $errors[] = "$relativeMarkdown links to missing file $link";
            }
        }
    }
}

if ($errors !== []) {
    foreach ($errors as $error) {
        fwrite(STDERR, $error . "\n");
    }
    exit(1);
}
fwrite(STDOUT, "Markdown checks passed for " . count($markdownFiles) . " files and $snippetCount PHP snippets.\n");
