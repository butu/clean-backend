<?php

declare(strict_types=1);

namespace Butu\CleanBackend\Branding\EventListener;

use Butu\CleanBackend\Branding\Domain\BrandColors;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationExtensionNotConfiguredException;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Http\ApplicationType;
use TYPO3\CMS\Core\Page\Event\BeforeStylesheetsRenderingEvent;

/**
 * Overrides the theme's two base colours with the values from the extension
 * configuration; all other shades are derived from them in CSS.
 */
#[AsEventListener('clean-backend/brand-colors')]
final readonly class InjectBrandColorsListener
{
    public function __construct(
        private ExtensionConfiguration $extensionConfiguration,
    ) {}

    public function __invoke(BeforeStylesheetsRenderingEvent $event): void
    {
        if (!$event->isInline() || $event->isPriority() || !$this->isBackendRequest()) {
            return;
        }

        $declarations = BrandColors::declarations($this->getConfiguration());
        if ($declarations === []) {
            return;
        }

        // :root raises specificity above the theme's own token block, which
        // loads as a file and would otherwise win by order. The login page has
        // no data-theme and is matched through its wrapper instead.
        $event->getAssetCollector()->addInlineStyleSheet(
            'clean-backend-brand-colors',
            ':root[data-theme^=clean],:root:has(.typo3-login){' . implode(';', $declarations) . '}',
            [],
            ['csp' => true]
        );
    }

    /**
     * @return array<mixed>
     */
    private function getConfiguration(): array
    {
        try {
            $configuration = $this->extensionConfiguration->get('clean_backend');
            return is_array($configuration) ? $configuration : [];
        } catch (ExtensionConfigurationExtensionNotConfiguredException) {
            // Not yet synchronised (e.g. right after installation): keep the theme colours.
            return [];
        }
    }

    // The event carries no request, so the global one is the only way to tell
    // backend from frontend rendering.
    private function isBackendRequest(): bool
    {
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        return $request instanceof ServerRequestInterface
            && ApplicationType::fromRequest($request)->isBackend();
    }
}
