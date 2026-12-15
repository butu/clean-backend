<?php

declare(strict_types=1);

if (!defined('TYPO3')) {
    die();
}

// First position on purpose: users without a stored theme see the first item as
// selected, so saving their settings would otherwise silently switch them to "fresh".
/** @var array{be_users: array{columns: array{user_settings: array{columns: array{theme: array{config: array{items: list<array<string, string>>}}}}}}} $tca */
$tca = $GLOBALS['TCA'];
array_unshift(
    $tca['be_users']['columns']['user_settings']['columns']['theme']['config']['items'],
    [
        'label' => 'LLL:EXT:clean_backend/Resources/Private/Language/locallang.xlf:theme.clean',
        'value' => 'clean',
    ],
    [
        'label' => 'LLL:EXT:clean_backend/Resources/Private/Language/locallang.xlf:theme.cleanFocus',
        'value' => 'clean-focus',
    ]
);
$GLOBALS['TCA'] = $tca;
