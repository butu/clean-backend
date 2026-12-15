<?php

declare(strict_types=1);

namespace Butu\CleanBackend\Branding\Domain;

/**
 * Maps the login branding options of this extension onto the core backend login options.
 */
final class LoginBranding
{
    private const array OPTIONS = [
        'loginLogo' => 'loginLogo',
        'loginLogoAlt' => 'loginLogoAlt',
        'loginFootnote' => 'loginFootnote',
    ];

    /**
     * Only filled options override, so an empty value keeps the core setting.
     *
     * @param array<mixed> $own
     * @param array<mixed> $backend
     * @return array<mixed>
     */
    public static function apply(array $own, array $backend): array
    {
        foreach (self::OPTIONS as $option => $coreOption) {
            $value = $own[$option] ?? '';
            if (is_string($value) && trim($value) !== '') {
                $backend[$coreOption] = trim($value);
            }
        }
        return $backend;
    }
}
