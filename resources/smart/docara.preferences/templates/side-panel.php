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
><div slot="content" class="docara-preferences-sheet"><button type="button" data-sf-modal-close="docara-reader-settings-dialog" data-docara-reader-settings-close class="docara-preferences-close sf-icon-button sf-icon-button--icon sf-icon-button--on-surface sf-icon-button--ghost sf-icon-button--size-1" aria-label="<?= $view->closeLabel ?>"><sf-icon icon="close" aria-hidden="true"></sf-icon></button><sf-settings data-docara-smart="docara.preferences" data-docara-view="side-panel" data-docara-reader-settings-panel look="panel" size="1" label="<?= $view->title ?>"><script type="application/json" data-sf-settings><?= $view->settingsJson ?></script></sf-settings><p id="docara-reader-settings-status" data-docara-reader-settings-status class="sr-only" aria-live="polite"></p></div></sf-modal>
