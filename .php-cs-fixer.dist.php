<?php

declare(strict_types=1);

$directories = array_filter([
    __DIR__ . '/src',
    __DIR__ . '/public',
], static fn (string $directory): bool => is_dir($directory));

$finder = PhpCsFixer\Finder::create()
    ->files()
    ->name('*.php')
    ->exclude([
        'vendor',
        'storage',
    ])
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

if ($directories !== []) {
    $finder->in($directories);
} else {
    $finder->in(__DIR__);
}

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(false)
    ->setRules([
        '@PSR12' => true,
    ])
    ->setFinder($finder);
