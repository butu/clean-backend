<?php

declare(strict_types=1);

namespace Butu\CleanBackend\Tests\Unit\Branding\Domain;

use Butu\CleanBackend\Branding\Domain\BrandColors;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BrandColorsTest extends TestCase
{
    #[Test]
    public function mapsValidColoursToCustomProperties(): void
    {
        self::assertSame(
            ['--clean-primary:#112233', '--clean-secondary:oklch(60% 0.15 250)'],
            BrandColors::declarations(['primaryColor' => ' #112233 ', 'secondaryColor' => 'oklch(60% 0.15 250)']),
        );
    }

    /**
     * @return iterable<string, array{mixed}>
     */
    public static function invalidColours(): iterable
    {
        yield 'empty' => [''];
        yield 'declaration break' => ['#fff;}body{display:none'];
        yield 'url' => ['url(https://example.com/x.png)'];
        yield 'no string' => [['#fff']];
    }

    #[Test]
    #[DataProvider('invalidColours')]
    public function ignoresInvalidColours(mixed $value): void
    {
        self::assertSame([], BrandColors::declarations(['primaryColor' => $value]));
    }
}
