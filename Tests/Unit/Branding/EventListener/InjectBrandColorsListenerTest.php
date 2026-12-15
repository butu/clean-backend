<?php

declare(strict_types=1);

namespace Butu\CleanBackend\Tests\Unit\Branding\EventListener;

use Butu\CleanBackend\Branding\EventListener\InjectBrandColorsListener;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationExtensionNotConfiguredException;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Page\AssetCollector;
use TYPO3\CMS\Core\Page\Event\BeforeStylesheetsRenderingEvent;

final class InjectBrandColorsListenerTest extends TestCase
{
    #[\Override]
    protected function setUp(): void
    {
        $GLOBALS['TYPO3_REQUEST'] = (new ServerRequest('https://example.com/typo3/'))
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE);
    }

    #[\Override]
    protected function tearDown(): void
    {
        unset($GLOBALS['TYPO3_REQUEST']);
    }

    #[Test]
    public function injectsConfiguredColours(): void
    {
        $extensionConfiguration = self::createStub(ExtensionConfiguration::class);
        $extensionConfiguration->method('get')->willReturn(['primaryColor' => '#112233']);

        self::assertStringContainsString('--clean-primary:#112233', $this->render($extensionConfiguration));
    }

    #[Test]
    public function keepsThemeColoursWhenTheExtensionIsNotConfigured(): void
    {
        $extensionConfiguration = self::createStub(ExtensionConfiguration::class);
        $extensionConfiguration->method('get')->willThrowException(new ExtensionConfigurationExtensionNotConfiguredException('missing', 1));

        self::assertSame('', $this->render($extensionConfiguration));
    }

    #[Test]
    public function doesNotHideOtherErrors(): void
    {
        $extensionConfiguration = self::createStub(ExtensionConfiguration::class);
        $extensionConfiguration->method('get')->willThrowException(new \RuntimeException('broken', 2));

        $this->expectException(\RuntimeException::class);
        $this->render($extensionConfiguration);
    }

    private function render(ExtensionConfiguration $extensionConfiguration): string
    {
        $assetCollector = new AssetCollector();
        (new InjectBrandColorsListener($extensionConfiguration))(new BeforeStylesheetsRenderingEvent($assetCollector, true, false));
        $sources = array_column($assetCollector->getInlineStyleSheets(false), 'source');
        return implode('', array_filter($sources, is_string(...)));
    }
}
