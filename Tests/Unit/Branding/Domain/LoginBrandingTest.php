<?php

declare(strict_types=1);

namespace Butu\CleanBackend\Tests\Unit\Branding\Domain;

use Butu\CleanBackend\Branding\Domain\LoginBranding;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class LoginBrandingTest extends TestCase
{
    #[Test]
    public function filledOptionsOverrideCoreLoginOptions(): void
    {
        $result = LoginBranding::apply(
            ['loginLogo' => 'EXT:site/logo.svg', 'loginLogoAlt' => 'Site', 'loginFootnote' => ' ACME '],
            ['loginLogo' => '', 'loginHighlightColor' => '#f00'],
        );

        self::assertSame(
            ['loginLogo' => 'EXT:site/logo.svg', 'loginHighlightColor' => '#f00', 'loginLogoAlt' => 'Site', 'loginFootnote' => 'ACME'],
            $result,
        );
    }

    #[Test]
    public function emptyOptionsKeepCoreLoginOptions(): void
    {
        $backend = ['loginLogo' => 'EXT:core/logo.svg', 'loginFootnote' => 'Core'];

        self::assertSame($backend, LoginBranding::apply(['loginLogo' => '', 'loginFootnote' => '  '], $backend));
    }
}
