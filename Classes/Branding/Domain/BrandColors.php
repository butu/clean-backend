<?php

declare(strict_types=1);

namespace Butu\CleanBackend\Branding\Domain;

/**
 * Turns the configured brand colours into CSS custom property declarations.
 */
final class BrandColors
{
    // Hex or a plain colour function only: the value is written into a style
    // block, so anything that could close the declaration is rejected.
    private const string COLOR_PATTERN = '/^(#[0-9a-f]{3,8}|(rgb|rgba|hsl|hsla|oklch|oklab)\([0-9a-z.%,\s\/+-]+\))$/i';

    private const array PROPERTIES = [
        'primaryColor' => '--clean-primary',
        'secondaryColor' => '--clean-secondary',
    ];

    /**
     * @param array<mixed> $configuration
     * @return list<string>
     */
    public static function declarations(array $configuration): array
    {
        $declarations = [];
        foreach (self::PROPERTIES as $option => $property) {
            $value = $configuration[$option] ?? '';
            $value = is_string($value) ? trim($value) : '';
            if ($value !== '' && preg_match(self::COLOR_PATTERN, $value) === 1) {
                $declarations[] = $property . ':' . $value;
            }
        }
        return $declarations;
    }
}
