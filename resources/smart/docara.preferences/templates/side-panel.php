<sf-modal
    modal-id="docara-reader-settings-dialog"
    data-docara-reader-settings-dialog
    data-docara-transient-dialog
    heading="<?= $view->title ?>"
    position="<?= $view->position ?>"
    overlay="true"
    overlay-preset="default"
    overlay-class="backdrop-blur-none"
    show-header="false"
    show-close="false"
    show-footer="false"
    close-on-esc="true"
    close-on-overlay="true"
    preserve-scroll-gap="true"
    width="min(100vw, var(--sf-g6))"
    height="100dvh"
    panel-class="docara-preferences-panel h-full"
    surface-class="docara-preferences-surface h-full bg-surface-page radius-0"
    surface-padding="0"
    body-class="docara-preferences-body h-full"
    content-class="docara-preferences-content h-full"
><div slot="content" class="docara-preferences-sheet"><sf-settings data-docara-smart="docara.preferences" data-docara-view="side-panel" data-docara-reader-settings-panel look="panel" size="1" label="<?= $view->title ?>" close-label="<?= $view->closeLabel ?>" reset-label="<?= $view->resetLabel ?>"><script type="application/json" data-sf-settings><?= $view->settingsJson ?></script></sf-settings><p id="docara-reader-settings-status" data-docara-reader-settings-status class="sr-only" aria-live="polite"></p></div></sf-modal>
