<?php

declare(strict_types=1);

function markdownHeadingSlug(string $heading): string
{
    $heading = strip_tags($heading);
    $heading = preg_replace('/[`*_~]/', '', $heading) ?? $heading;
    $heading = preg_replace('/[^\p{L}\p{N}\s_-]/u', '', $heading) ?? $heading;
    $heading = preg_replace('/\s+/u', '-', $heading) ?? $heading;

    return trim(strtolower($heading), '-');
}

/**
 * @param array<string, true> $anchors
 */
function registerMarkdownAnchor(array &$anchors, string $heading): void
{
    $anchor = markdownHeadingSlug($heading);
    if ($anchor === '') {
        return;
    }

    $baseAnchor = $anchor;
    $suffix = 0;
    while (isset($anchors[$anchor])) {
        ++$suffix;
        $anchor = $baseAnchor . '-' . $suffix;
    }
    $anchors[$anchor] = true;
}

/**
 * @return array<string, true>
 */
function collectMarkdownAnchors(string $markdown): array
{
    $anchors = [];
    $insideFence = false;
    $fenceMarker = '';

    foreach (preg_split('/\R/', $markdown) ?: [] as $line) {
        if (!$insideFence) {
            if (preg_match('/^(`{3,}|~{3,})([^`]*)$/', $line, $matches) === 1) {
                $insideFence = true;
                $fenceMarker = $matches[1];
                continue;
            }

            if (preg_match('/^ {0,3}#{1,6}[ \t]+(.+?)[ \t]*$/', $line, $matches) === 1) {
                $heading = preg_replace('/[ \t]+#+[ \t]*$/', '', $matches[1]) ?? $matches[1];
                registerMarkdownAnchor($anchors, $heading);
            }
            continue;
        }

        if (preg_match('/^' . preg_quote($fenceMarker[0], '/') . '{' . strlen($fenceMarker) . ',}[ \t]*$/', $line) === 1) {
            $insideFence = false;
            $fenceMarker = '';
        }
    }

    return $anchors;
}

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

/** @var array<string, array<string, true>> $markdownAnchors */
$markdownAnchors = [];
foreach ($markdownFiles as $markdownFile) {
    $markdown = file_get_contents($markdownFile);
    if ($markdown === false) {
        continue;
    }
    $canonicalPath = realpath($markdownFile);
    if ($canonicalPath !== false) {
        $markdownAnchors[$canonicalPath] = collectMarkdownAnchors($markdown);
    }
}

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
            if (preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/)/i', $link) === 1) {
                continue;
            }
            $linkWithoutQuery = explode("?", $link, 2)[0];
            $linkParts = explode("#", $linkWithoutQuery, 2);
            $target = $linkParts[0];
            $anchor = isset($linkParts[1]) ? strtolower(rawurldecode($linkParts[1])) : "";
            $resolved = $target === ""
                ? $markdownFile
                : dirname($markdownFile) . DIRECTORY_SEPARATOR . str_replace(["/", "\\"], DIRECTORY_SEPARATOR, rawurldecode($target));
            if (!file_exists($resolved)) {
                $errors[] = "$relativeMarkdown links to missing file $link";
                continue;
            }
            if ($anchor !== "") {
                $canonicalResolved = realpath($resolved);
                if ($canonicalResolved !== false && isset($markdownAnchors[$canonicalResolved]) && !isset($markdownAnchors[$canonicalResolved][$anchor])) {
                    $errors[] = "$relativeMarkdown links to missing heading #$anchor in $link";
                }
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
