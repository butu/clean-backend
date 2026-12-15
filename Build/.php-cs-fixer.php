<?php

declare(strict_types=1);

use TYPO3\CodingStandards\CsFixerConfig;

$config = CsFixerConfig::create();
$config->setCacheFile(__DIR__ . '/../.Build/cache/.php-cs-fixer.cache');
$config->getFinder()
    ->in(dirname(__DIR__))
    ->exclude(['.Build', '.ddev'])
    ->ignoreDotFiles(false);

return $config;
