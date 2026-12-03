<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$finder = Finder::create()
    ->in([
        __DIR__ . "/src",
        __DIR__ . "/tests",
        __DIR__ . "/tools",
        __DIR__ . "/examples/plugins",
    ])
    ->append([__FILE__]);

return (new Config())
    ->setRiskyAllowed(false)
    ->setRules([
        "@PER-CS3x0" => true,
    ])
    ->setFinder($finder)
    ->setUsingCache(false);
