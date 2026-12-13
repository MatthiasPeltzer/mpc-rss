<?php

declare(strict_types=1);

namespace Mpc\MpcRss\Tests\Acceptance\Support;

/**
 * Shared backend navigation helpers for acceptance tests.
 */
trait BackendSteps
{
    private const string WIZARD_ROOT_SCRIPT = <<<'JS'
        const wizard = document.querySelector('typo3-backend-new-record-wizard');
        const root = wizard?.shadowRoot ?? wizard;
        JS;

    public function openBackendModule(string $modulePath): void
    {
        $this->switchToIFrame();
        $this->amOnPage($modulePath);
        $this->waitForElementNotVisible('#nprogress', 120);
        $this->switchToContentFrame();
        $this->waitForElement('div.module');
    }

    public function openPageLayoutModule(int $pageId): void
    {
        $this->openBackendModule('/typo3/module/web/layout?id=' . $pageId);
    }

    public function openNewContentElementWizard(): void
    {
        $this->click('typo3-backend-new-content-element-wizard-button');
        $this->switchToMainFrame();
        $this->waitForElementNotVisible('#nprogress', 120);
        $this->waitForElement('typo3-backend-new-record-wizard');
    }

    public function selectNewRecordWizardCategory(string $identifier): void
    {
        $escapedIdentifier = json_encode($identifier, JSON_THROW_ON_ERROR);
        $this->waitForJS(self::WIZARD_ROOT_SCRIPT . "\n" . <<<JS
            const tab = root?.querySelector('button[role="tab"][data-identifier="' + CSS.escape($escapedIdentifier) + '"]');
            if (!tab || tab.disabled || !tab.checkVisibility({visibilityProperty: true})) {
                return false;
            }
            tab.click();
            return true;
            JS);
    }

    public function seeNewRecordWizardItem(string $label, ?string $categoryIdentifier = null): void
    {
        $this->switchToMainFrame();
        $this->waitForElement('typo3-backend-new-record-wizard');

        if ($categoryIdentifier !== null) {
            $this->selectNewRecordWizardCategory($categoryIdentifier);
        }

        $escapedLabel = json_encode($label, JSON_THROW_ON_ERROR);
        $this->waitForJS(self::WIZARD_ROOT_SCRIPT . "\n" . <<<JS
            return root !== null && Array.from(root.querySelectorAll('button.item .item-body-label')).some(
                item => item.textContent.trim() === $escapedLabel && item.checkVisibility({visibilityProperty: true})
            );
            JS);
    }
}
