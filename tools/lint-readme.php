<?php

declare(strict_types=1);

$readme = dirname(__DIR__) . "/README.md";
$markdown = file_get_contents($readme);
if($markdown === false){
	fwrite(STDERR, "Could not read README.md.\n");
	exit(1);
}

$insidePhpFence = false;
$openingLine = 0;
$code = [];
$lineNumber = 0;
$validatedSnippets = 0;
foreach(preg_split('/\R/', $markdown) ?: [] as $line){
	$lineNumber++;
	if(!$insidePhpFence){
		if(preg_match('/^```php(?:[ \t]+[^`]*)?[ \t]*$/i', $line) === 1){
			$insidePhpFence = true;
			$openingLine = $lineNumber;
			$code = [];
		}
		continue;
	}

	if(preg_match('/^```[ \t]*$/', $line) === 1){
		$snippet = implode("\n", $code);
		$snippet = preg_replace('/^\s*<\?php\b/', '', $snippet) ?? $snippet;
		try{
			$tokens = token_get_all("<?php\n" . $snippet, TOKEN_PARSE);
		}catch(ParseError $exception){
			fwrite(STDERR, "README.md:$openingLine contains invalid PHP: {$exception->getMessage()}\n");
			exit(1);
		}
		$validatedSnippets += count($tokens) > 0 ? 1 : 0;
		$insidePhpFence = false;
		$code = [];
		continue;
	}

	$code[] = $line;
}

if($insidePhpFence){
	fwrite(STDERR, "README.md:$openingLine has an unclosed PHP code fence.\n");
	exit(1);
}

fwrite(STDOUT, "README.md PHP examples passed syntax validation ($validatedSnippets snippets).\n");
