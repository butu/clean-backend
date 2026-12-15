<?php

declare(strict_types=1);

use Butu\CleanBackend\Branding\Domain\LoginBranding;

if (!defined('TYPO3')) {
    die();
}

/** @var array{BE: array{stylesheets: array<string, string>}, EXTENSIONS: array<string, array<mixed>>} $confVars */
$confVars = $GLOBALS['TYPO3_CONF_VARS'];

// All rules are scoped to [data-theme=clean], so loading the stylesheet globally
// leaves users on the core themes untouched.
$confVars['BE']['stylesheets']['clean_backend'] = 'EXT:clean_backend/Resources/Public/Css/';

// The core login reads its branding from the backend extension configuration.
$confVars['EXTENSIONS']['backend'] = LoginBranding::apply(
    $confVars['EXTENSIONS']['clean_backend'] ?? [],
    $confVars['EXTENSIONS']['backend'] ?? [],
);

$GLOBALS['TYPO3_CONF_VARS'] = $confVars;
