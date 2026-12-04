<?php

namespace EduardoGP321\FilamentMia\Support;

use EduardoGP321\FilamentMia\Enums\Density;
use EduardoGP321\FilamentMia\Enums\Roundness;

/**
 * Renders the theme's runtime custom properties.
 *
 * Emitted through `PanelsRenderHook::STYLES_AFTER`, i.e. after the theme's own
 * stylesheet, so these declarations win on source order alone.
 *
 * Two of the properties written here are Tailwind's, not the theme's:
 * `--radius-*` and `--default-transition-*`. Overriding them retunes every
 * `rounded-*` and `transition` utility already compiled into the stylesheet,
 * which is what makes roundness and motion configurable without a rebuild.
 *
 * Everything is scoped to `.fi-panel-{id}` — the class Filament puts on
 * `<body>` — rather than `:root`, so two panels can be configured differently.
 * The declarations and the tokens they reference therefore resolve on the same
 * element, which `:root` would not allow.
 */
class TokenSheet
{
    public function __construct(
        protected string $panelId,
        protected Roundness $roundness,
        protected Density $density,
        protected bool $serifHeadings,
        protected bool $motion,
        protected float $elevation,
        protected string $sidebarWidth = '18rem',
        protected string $sidebarStyle = 'transparent',
        protected string $topbarStyle = 'glass',
        protected bool $tableStriped = false,
        protected string $cardBorderStyle = 'hairline',
        protected string $infolistStyle = 'tiles',
        protected string $notificationStyle = 'accent-rail',
    ) {}

    public function render(): string
    {
        return sprintf(
            '<style id="mia-theme-tokens">%s</style>',
            $this->css(),
        );
    }

    /**
     * The declarations on their own, without the surrounding `<style>`.
     *
     * The customiser rebuilds this on every keystroke and swaps it into a
     * `<style>` element of its own, so that a preview and a saved panel are
     * produced by the same code and cannot drift.
     */
    public function css(): string
    {
        $selector = $this->selector();

        $motionCss = $this->motion
            ? sprintf(
                '%s .fi-btn, %s .fi-card, %s .fi-section, %s .fi-mia-hover-card { transition: transform 260ms var(--mia-ease, ease), box-shadow 260ms var(--mia-ease, ease), background-color 200ms ease, color 200ms ease !important; } ' .
                    '%s .fi-btn:hover:not(:disabled) { transform: translateY(-1px); } ' .
                    '%s .fi-mia-hover-card:hover { transform: translateY(-2px); box-shadow: var(--mia-shadow-lg) !important; }',
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
            )
            : sprintf(
                '%s .fi-btn, %s .fi-card, %s .fi-section, %s .fi-mia-hover-card { transition: none !important; } ' .
                    '%s .fi-btn:hover, %s .fi-mia-hover-card:hover, %s .fi-wi-stats-overview-stat:hover { transform: none !important; } ' .
                    '%s .fi-main > .fi-page, %s .fi-simple-main { animation: none !important; }',
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
            );

        $sidebarCss = '';
        if ($this->sidebarStyle === 'solid') {
            $sidebarCss = sprintf(
                ' @media (min-width: 1024px) { %s .fi-sidebar { margin: 0 !important; height: calc(100dvh - 4rem) !important; border-radius: 0 !important; border: none !important; border-inline-end: 1px solid var(--mia-hairline) !important; background-color: var(--mia-surface, #ffffff) !important; box-shadow: var(--mia-shadow-sm) !important; } .dark %s .fi-sidebar { background-color: var(--gray-900, #111827) !important; } }',
                $selector,
                $selector,
            );
        } elseif ($this->sidebarStyle === 'floating') {
            $sidebarCss = sprintf(
                ' @media (min-width: 1024px) { %s .fi-sidebar { margin: 0.75rem 0.5rem 0.75rem 0.75rem !important; height: calc(100dvh - 5.5rem) !important; border-radius: var(--mia-radius-2xl, 1.25rem) !important; border: 1px solid var(--mia-hairline) !important; background-color: var(--mia-surface, #ffffff) !important; box-shadow: var(--mia-shadow-md) !important; overflow: hidden !important; } .dark %s .fi-sidebar { background-color: var(--gray-900, #111827) !important; } }',
                $selector,
                $selector,
            );
        } else {
            $sidebarCss = sprintf(
                ' @media (min-width: 1024px) { %s .fi-sidebar { margin: 0 !important; height: calc(100dvh - 4rem) !important; border-radius: 0 !important; border: none !important; border-inline-end: 1px solid var(--mia-hairline) !important; background-color: transparent !important; box-shadow: none !important; } }',
                $selector,
            );
        }

        $width = $this->sidebarWidth ?: '18rem';
        $sidebarWidthCss = sprintf(
            ' :root, %s { --sidebar-width: %s !important; }',
            $selector,
            $width,
        );

        $topbarCss = '';
        if ($this->topbarStyle === 'glass') {
            $topbarCss = sprintf(
                ' %s .fi-topbar { ' .
                    'background-color: color-mix(in oklab, var(--mia-surface, #ffffff) 28%%, transparent) !important; ' .
                    'backdrop-filter: blur(32px) saturate(180%%) contrast(105%%) !important; ' .
                    '-webkit-backdrop-filter: blur(32px) saturate(180%%) contrast(105%%) !important; ' .
                    'border-bottom: 1px solid rgba(255, 255, 255, 0.28) !important; ' .
                    'box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.35), 0 8px 32px -4px color-mix(in oklab, var(--gray-950) 6%%, transparent) !important; ' .
                    '} ' .
                    '.dark %s .fi-topbar { ' .
                    'background-color: color-mix(in oklab, var(--gray-900, #111827) 32%%, transparent) !important; ' .
                    'border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important; ' .
                    'box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.08), 0 8px 32px -4px color-mix(in oklab, var(--gray-950) 25%%, transparent) !important; ' .
                    '}',
                $selector,
                $selector,
            );
        } elseif ($this->topbarStyle === 'transparent') {
            $topbarCss = sprintf(
                ' %s .fi-topbar { ' .
                    'background-color: transparent !important; ' .
                    'backdrop-filter: none !important; ' .
                    '-webkit-backdrop-filter: none !important; ' .
                    'border-bottom: 1px solid var(--mia-hairline) !important; ' .
                    'box-shadow: none !important; ' .
                    '}',
                $selector,
            );
        } else {
            $topbarCss = sprintf(
                ' %s .fi-topbar { ' .
                    'background-color: var(--mia-surface, #ffffff) !important; ' .
                    'backdrop-filter: none !important; ' .
                    '-webkit-backdrop-filter: none !important; ' .
                    'border-bottom: 1px solid var(--mia-hairline) !important; ' .
                    'box-shadow: var(--mia-shadow-sm) !important; ' .
                    '} ' .
                    '.dark %s .fi-topbar { background-color: var(--gray-900, #111827) !important; }',
                $selector,
                $selector,
            );
        }

        $tableStripedCss = '';
        if ($this->tableStriped) {
            $tableStripedCss = sprintf(
                ' %s .fi-ta-row:nth-child(even) > *, %s .fi-ta-table tbody tr:nth-child(even) > *, %s .fi-mia-sample-table tbody tr:nth-child(even) > *, %s .fi-mia-cz-table tbody tr:nth-child(even) td { ' .
                    'background-color: color-mix(in oklab, var(--gray-950, #000000) 3.5%%, var(--mia-surface, #ffffff)) !important; ' .
                    '} ' .
                    '.dark %s .fi-ta-row:nth-child(even) > *, .dark %s .fi-ta-table tbody tr:nth-child(even) > *, .dark %s .fi-mia-sample-table tbody tr:nth-child(even) > *, .dark %s .fi-mia-cz-table tbody tr:nth-child(even) td { ' .
                    'background-color: color-mix(in oklab, white 4.5%%, var(--gray-900, #111827)) !important; ' .
                    '}',
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
            );
        } else {
            $tableStripedCss = sprintf(
                ' %s .fi-mia-sample-table tbody tr:nth-child(even) > *, %s .fi-mia-cz-table tbody tr:nth-child(even) td { ' .
                    'background-color: transparent !important; ' .
                    '}',
                $selector,
                $selector,
            );
        }

        $cardBorderCss = '';
        if ($this->cardBorderStyle === 'frameless') {
            $cardBorderCss = sprintf(
                ' %s .fi-section:not(.fi-section-not-contained), %s .fi-ta-ctn, %s .fi-card, %s .fi-fieldset, %s .fi-mia-card-sample, %s .fi-mia-cz-table-wrap, %s .fi-mia-hover-card { ' .
                    'border-color: transparent !important; ' .
                    'box-shadow: var(--mia-shadow-md) !important; ' .
                    '} ' .
                    '%s .fi-section-header + .fi-section-content-ctn .fi-section-content, %s .fi-section-header + .fi-section-content { ' .
                    'border-top-color: transparent !important; ' .
                    '} ' .
                    '%s .fi-ta-header, %s .fi-ta-header-toolbar { ' .
                    'border-bottom-color: color-mix(in oklab, var(--mia-hairline) 60%%, transparent) !important; ' .
                    '} ' .
                    '%s .fi-mia-cz-table tbody tr+tr td { ' .
                    'border-top-color: color-mix(in oklab, var(--mia-hairline) 30%%, transparent) !important; ' .
                    '}',
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
            );
        } else {
            $cardBorderCss = sprintf(
                ' %s .fi-section:not(.fi-section-not-contained), %s .fi-ta-ctn, %s .fi-card, %s .fi-fieldset, %s .fi-mia-card-sample, %s .fi-mia-cz-table-wrap, %s .fi-mia-hover-card { ' .
                    'border: 1px solid var(--mia-hairline) !important; ' .
                    '} ' .
                    '%s .fi-mia-cz-table tbody tr+tr td { ' .
                    'border-top: 1px solid var(--mia-hairline) !important; ' .
                    '}',
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
                $selector,
            );
        }

        $tableContainerResetCss = sprintf(
            ' %s .fi-ta { border: none !important; box-shadow: none !important; background: transparent !important; } ' .
                '%s .fi-ta-ctn { border-radius: var(--mia-radius-2xl, 1.25rem) !important; overflow: visible !important; } ' .
                '%s .fi-ta-header, %s .fi-ta-header-toolbar:first-child { border-top-left-radius: inherit; border-top-right-radius: inherit; } ' .
                '%s .fi-ta-content-ctn:last-child, %s .fi-pagination, %s .fi-ta-empty-state:last-child { border-bottom-left-radius: inherit; border-bottom-right-radius: inherit; }',
            $selector,
            $selector,
            $selector,
            $selector,
            $selector,
            $selector,
            $selector,
        );

        $modalOverlayCss = sprintf(
            ' %s .fi-modal:not(.fi-modal-slide-over-from-start) .fi-modal-close-overlay { backdrop-filter: blur(8px) !important; -webkit-backdrop-filter: blur(8px) !important; } ' .
                '%s .fi-modal.fi-modal-slide-over-from-start .fi-modal-close-overlay { backdrop-filter: none !important; -webkit-backdrop-filter: none !important; }',
            $selector,
            $selector,
        );

        $infolistCss = $this->infolistCss($selector);

        $notificationsCss = $this->notificationCss($selector);

        return sprintf(
            '%s{%s}.dark %s{%s}%s .fi-section:not(.fi-section-not-contained),%s .fi-ta-ctn,%s .fi-modal-window,%s .fi-dropdown-panel{box-shadow:var(--mia-shadow-md);border:1px solid var(--mia-hairline);}%s%s%s%s%s%s%s%s%s%s',
            $selector,
            $this->declarations($this->lightTokens()),
            $selector,
            $this->declarations($this->darkTokens()),
            $selector,
            $selector,
            $selector,
            $selector,
            $motionCss,
            $sidebarCss,
            $sidebarWidthCss,
            $topbarCss,
            $tableStripedCss,
            $cardBorderCss,
            $tableContainerResetCss,
            $modalOverlayCss,
            $infolistCss,
            $notificationsCss,
        );
    }

    protected function notificationCss(string $selector): string
    {
        $targets = "{$selector} .fi-no-notification:not(.fi-inline), {$selector} .fi-callout, {$selector} .fi-mia-sample-notif, {$selector} .fi-mia-sample-callout";

        $statusVars = " {$selector} .fi-no-notification, {$selector} .fi-callout, {$selector} .fi-mia-sample-notif, {$selector} .fi-mia-sample-callout { --mia-notif-accent: var(--primary-500); --mia-notif-solid: var(--primary-600); } ";
        foreach (['success', 'danger', 'warning', 'info'] as $status) {
            $statusVars .= sprintf(
                '%s .fi-no-notification.fi-color-%s, %s .fi-no-notification:has(.fi-color-%s), %s .fi-callout.fi-color-%s, %s .fi-mia-sample-notif[data-status="%s"], %s .fi-mia-sample-callout[data-status="%s"] { --mia-notif-accent: var(--%s-500); --mia-notif-solid: var(--%s-600); } ',
                $selector, $status,
                $selector, $status,
                $selector, $status,
                $selector, $status,
                $selector, $status,
                $status, $status,
            );
        }

        // Database notifications drawer (.fi-inline): keep list rows flat while preserving status colors
        $inlineDbCss = sprintf(
            ' %s .fi-no-notification.fi-inline { border-radius: 0 !important; box-shadow: none !important; border: none !important; } ' .
                '%s .fi-no-notification.fi-inline.fi-color { background-color: color-mix(in oklab, var(--mia-surface) 88%%, var(--mia-notif-accent)) !important; } ' .
                '.dark %s .fi-no-notification.fi-inline.fi-color { background-color: color-mix(in oklab, var(--gray-900) 86%%, var(--mia-notif-accent)) !important; } ' .
                '%s .fi-no-notification.fi-inline .fi-no-notification-icon.fi-color { color: var(--mia-notif-solid) !important; } ' .
                '.dark %s .fi-no-notification.fi-inline .fi-no-notification-icon.fi-color { color: var(--mia-notif-accent) !important; } ',
            $selector,
            $selector,
            $selector,
            $selector,
            $selector,
        );

        $presetCss = match ($this->notificationStyle) {
            'tinted-glass' => sprintf(
                '%s { background-color: color-mix(in oklab, var(--mia-notif-accent) 12%%, var(--mia-surface-raised) 76%%) !important; backdrop-filter: blur(20px) saturate(160%%) !important; -webkit-backdrop-filter: blur(20px) saturate(160%%) !important; border: 1px solid color-mix(in oklab, var(--mia-notif-accent) 32%%, transparent) !important; border-radius: var(--mia-radius-xl, 0.9375rem) !important; box-shadow: 0 8px 28px -4px color-mix(in oklab, var(--mia-notif-accent) 16%%, transparent) !important; } ' .
                    '.dark %s .fi-no-notification:not(.fi-inline), .dark %s .fi-callout, .dark %s .fi-mia-sample-notif, .dark %s .fi-mia-sample-callout { background-color: color-mix(in oklab, var(--mia-notif-accent) 18%%, var(--gray-900) 74%%) !important; border-color: color-mix(in oklab, var(--mia-notif-accent) 40%%, transparent) !important; } ' .
                    '%s .fi-no-notification:not(.fi-inline)::before, %s .fi-mia-sample-notif::before { display: none !important; }',
                $targets,
                $selector, $selector, $selector, $selector,
                $selector, $selector,
            ),
            'solid-bold' => sprintf(
                '%s { background-color: var(--mia-notif-solid) !important; border: 1px solid color-mix(in oklab, white 18%%, transparent) !important; border-radius: var(--mia-radius-xl, 0.9375rem) !important; box-shadow: 0 10px 26px -4px color-mix(in oklab, var(--mia-notif-solid) 38%%, transparent) !important; color: #ffffff !important; } ' .
                    '%s .fi-no-notification:not(.fi-inline) *, %s .fi-callout *, %s .fi-mia-sample-notif *, %s .fi-mia-sample-callout * { color: #ffffff !important; } ' .
                    '%s .fi-no-notification:not(.fi-inline) .fi-no-notification-body, %s .fi-no-notification:not(.fi-inline) .fi-no-notification-date, %s .fi-callout-description, %s .fi-mia-sample-notif-body { color: rgba(255, 255, 255, 0.88) !important; } ' .
                    '%s .fi-no-notification:not(.fi-inline)::before, %s .fi-mia-sample-notif::before { display: none !important; }',
                $targets,
                $selector, $selector, $selector, $selector,
                $selector, $selector, $selector, $selector,
                $selector, $selector,
            ),
            'minimal-pill' => sprintf(
                '%s { background-color: var(--mia-surface) !important; border: 1px solid var(--mia-hairline) !important; border-radius: var(--mia-radius-2xl, 1.25rem) !important; box-shadow: var(--mia-shadow-md) !important; } ' .
                    '%s .fi-no-notification:not(.fi-inline) .fi-no-notification-icon, %s .fi-callout-icon, %s .fi-mia-sample-icon { background-color: color-mix(in oklab, var(--mia-notif-accent) 15%%, transparent) !important; color: var(--mia-notif-solid) !important; border-radius: 9999px !important; padding: 0.45rem !important; width: 2.25rem !important; height: 2.25rem !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; flex-shrink: 0; } ' .
                    '.dark %s .fi-no-notification:not(.fi-inline) .fi-no-notification-icon, .dark %s .fi-callout-icon, .dark %s .fi-mia-sample-icon { color: color-mix(in oklab, var(--mia-notif-accent) 75%%, white) !important; } ' .
                    '%s .fi-no-notification:not(.fi-inline)::before, %s .fi-mia-sample-notif::before { display: none !important; }',
                $targets,
                $selector, $selector, $selector,
                $selector, $selector, $selector,
                $selector, $selector,
            ),
            'editorial-outline' => sprintf(
                '%s { background-color: var(--mia-surface) !important; border: 1.5px solid color-mix(in oklab, var(--mia-notif-accent) 48%%, transparent) !important; border-radius: var(--mia-radius-lg, 0.75rem) !important; box-shadow: var(--mia-shadow-sm) !important; } ' .
                    '%s .fi-no-notification:not(.fi-inline)::before, %s .fi-mia-sample-notif::before { display: none !important; }',
                $targets,
                $selector, $selector,
            ),
            default => sprintf( // accent-rail
                '%s { background-color: color-mix(in oklab, var(--mia-surface-raised) 94%%, transparent) !important; backdrop-filter: blur(16px) saturate(150%%) !important; border: 1px solid var(--mia-hairline) !important; border-radius: var(--mia-radius-xl, 0.9375rem) !important; box-shadow: var(--mia-shadow-lg) !important; position: relative; overflow: hidden; } ' .
                    '%s .fi-no-notification:not(.fi-inline)::before, %s .fi-mia-sample-notif::before, %s .fi-callout::before, %s .fi-mia-sample-callout::before { content: ""; position: absolute; inset-inline-start: 0; inset-block: 0; width: 3.5px; background-color: var(--mia-notif-accent) !important; display: block !important; }',
                $targets,
                $selector, $selector, $selector, $selector,
            ),
        };

        return $statusVars . $inlineDbCss . $presetCss;
    }

    protected function infolistCss(string $selector): string
    {
        $entryTarget = "{$selector} .fi-in-entry:not(:has(.fi-in-repeatable)), {$selector} .fi-mia-infolist-entry";
        $isCompactLabel = in_array($this->infolistStyle, ['property-rows', 'left-accent', 'elevated-cards'], true);

        $labelCss = $isCompactLabel
            ? sprintf(
                ' %s .fi-in-entry-label, %s .fi-in-text-item-label, %s .fi-sc-entry-label, %s .fi-mia-infolist-label { font-size: 0.8125rem !important; font-weight: 500 !important; text-transform: none !important; letter-spacing: -0.005em !important; color: var(--mia-ink-muted) !important; line-height: 1.35 !important; }',
                $selector, $selector, $selector, $selector,
            )
            : sprintf(
                ' %s .fi-in-entry-label, %s .fi-in-text-item-label, %s .fi-sc-entry-label, %s .fi-mia-infolist-label { font-size: 0.6875rem !important; font-weight: 650 !important; text-transform: uppercase !important; letter-spacing: 0.065em !important; color: var(--mia-ink-muted) !important; line-height: 1.3 !important; }',
                $selector, $selector, $selector, $selector,
            );

        $sharedCss = sprintf(
            '%s %s .fi-in-entry { row-gap: 0.25rem !important; } ' .
                '%s .fi-in-entry-content, %s .fi-in-text-item-content, %s .fi-mia-infolist-value { font-size: 0.9375rem !important; font-weight: 500 !important; color: var(--mia-ink) !important; line-height: 1.5 !important; } ' .
                '%s .fi-in-placeholder, %s .fi-mia-infolist-placeholder { font-size: 0.875rem !important; font-style: italic !important; color: var(--mia-ink-muted) !important; opacity: 0.72 !important; } ' .
                '%s .fi-in-entry-content .fi-icon:not(.fi-badge .fi-icon):not([class*="fi-color-"]) { color: var(--primary-600); } ' .
                '.dark %s .fi-in-entry-content .fi-icon:not(.fi-badge .fi-icon):not([class*="fi-color-"]) { color: var(--primary-400); } ' .
                '%s .fi-in-repeatable-item { background-color: var(--mia-surface) !important; border: 1px solid var(--mia-hairline) !important; border-radius: var(--mia-radius-xl, 0.9375rem) !important; padding: calc(1rem * var(--mia-density, 1)) !important; box-shadow: var(--mia-shadow-sm) !important; } ' .
                '%s .fi-in-key-value { border: 1px solid var(--mia-hairline) !important; border-radius: var(--mia-radius-xl, 0.9375rem) !important; overflow: hidden !important; background-color: var(--mia-surface) !important; } ' .
                '%s .fi-in-key-value th { background-color: var(--mia-surface-sunken) !important; font-size: 0.6875rem !important; text-transform: uppercase !important; letter-spacing: 0.065em !important; color: var(--mia-ink-muted) !important; }',
            $labelCss,
            $selector,
            $selector, $selector, $selector,
            $selector, $selector,
            $selector,
            $selector,
            $selector,
            $selector,
            $selector,
        );

        $variantCss = match ($this->infolistStyle) {
            'editorial' => sprintf(
                ' %s { background-color: transparent !important; border: none !important; border-bottom: 1px solid var(--mia-hairline) !important; border-radius: 0 !important; padding: calc(0.55rem * var(--mia-density, 1)) 0.25rem calc(0.75rem * var(--mia-density, 1)) !important; transition: border-color 180ms ease !important; } ' .
                    '%s .fi-in-entry:not(:has(.fi-in-repeatable)):hover, %s .fi-mia-infolist-entry:hover { border-bottom-color: color-mix(in oklab, var(--primary-500) 45%%, var(--mia-hairline)) !important; }',
                $entryTarget,
                $selector, $selector,
            ),
            'property-rows' => sprintf(
                ' %s { background-color: transparent !important; border: none !important; border-bottom: 1px solid var(--mia-hairline) !important; border-radius: var(--mia-radius-md, 0.5rem) !important; padding: calc(0.65rem * var(--mia-density, 1)) 0.75rem !important; transition: background-color 180ms ease !important; } ' .
                    '%s .fi-in-entry:not(:has(.fi-in-repeatable)):hover, %s .fi-mia-infolist-entry:hover { background-color: color-mix(in oklab, var(--mia-ink) 3.5%%, transparent) !important; } ' .
                    '@media (min-width: 640px) { %s { display: grid !important; grid-template-columns: minmax(0, 38%%) minmax(0, 62%%) !important; align-items: baseline !important; column-gap: 1rem !important; } }',
                $entryTarget,
                $selector, $selector,
                $entryTarget,
            ),
            'left-accent' => sprintf(
                ' %s { background-color: transparent !important; border: none !important; border-inline-start: 2.5px solid var(--mia-hairline-strong) !important; border-radius: 0 !important; padding: calc(0.35rem * var(--mia-density, 1)) 0.5rem calc(0.35rem * var(--mia-density, 1)) 0.875rem !important; transition: border-color 180ms ease, background-color 180ms ease !important; } ' .
                    '%s .fi-in-entry:not(:has(.fi-in-repeatable)):hover, %s .fi-mia-infolist-entry:hover { border-inline-start-color: var(--primary-500) !important; background-color: color-mix(in oklab, var(--primary-500) 3.5%%, transparent) !important; }',
                $entryTarget,
                $selector, $selector,
            ),
            'elevated-cards' => sprintf(
                ' %s { background-color: var(--mia-surface) !important; border: 1px solid color-mix(in oklab, var(--mia-hairline) 70%%, transparent) !important; border-radius: var(--mia-radius-xl, 0.9375rem) !important; padding: calc(0.8rem * var(--mia-density, 1)) calc(1rem * var(--mia-density, 1)) !important; box-shadow: var(--mia-shadow-sm) !important; transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease !important; } ' .
                    '%s .fi-in-entry:not(:has(.fi-in-repeatable)):hover, %s .fi-mia-infolist-entry:hover { box-shadow: var(--mia-shadow-md) !important; border-color: var(--mia-hairline-strong) !important; }',
                $entryTarget,
                $selector, $selector,
            ),
            default => sprintf( // tiles
                ' %s { background-color: var(--mia-surface-sunken) !important; border: 1px solid var(--mia-hairline) !important; border-radius: var(--mia-radius-lg, 0.75rem) !important; padding: calc(0.75rem * var(--mia-density, 1)) calc(0.95rem * var(--mia-density, 1)) !important; transition: border-color 180ms ease, background-color 180ms ease !important; } ' .
                    '%s .fi-in-entry:not(:has(.fi-in-repeatable)):hover, %s .fi-mia-infolist-entry:hover { border-color: var(--mia-hairline-strong) !important; }',
                $entryTarget,
                $selector, $selector,
            ),
        };

        return $sharedCss . $variantCss;
    }

    public function selector(): string
    {
        return '.fi-panel-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $this->panelId);
    }

    /**
     * Public because the standalone pages — the error pages and the
     * maintenance page — need the same token set under different selectors.
     * They render outside any panel, so `.fi-panel-{id}` means nothing to
     * them; `StandaloneSheet` takes these maps and emits them on `:root`
     * instead. Sharing the maps rather than the rendered CSS is what keeps a
     * 404 looking like the panel it was reached from.
     *
     * @return array<string, string>
     */
    public function lightTokens(): array
    {
        $duration = $this->motion ? '260ms' : '1ms';

        return [
            ...$this->radiusTokens(),
            ...$this->densityTokens(),

            // Warm every surface that the framework paints pure white, without
            // untethering it from the configured neutral.
            'color-white' => 'color-mix(in oklab, var(--gray-50) 55%, white)',

            'default-transition-duration' => $duration,
            'default-transition-timing-function' => 'var(--mia-ease)',

            // A long, gentle ease-out. Movement decelerates for most of its
            // duration, which reads as unhurried rather than snappy.
            'mia-ease' => 'cubic-bezier(0.22, 0.61, 0.24, 1)',
            'mia-duration' => $duration,
            'mia-duration-slow' => $this->motion ? '420ms' : '1ms',
            'mia-anim-duration' => $this->motion ? '520ms' : '1ms',

            'mia-canvas' => 'var(--gray-50)',
            'mia-surface' => 'var(--color-white)',
            'mia-surface-sunken' => 'color-mix(in oklab, var(--gray-100) 70%, var(--color-white))',
            'mia-surface-raised' => 'var(--color-white)',
            'mia-hairline' => 'color-mix(in oklab, var(--gray-300) 55%, transparent)',
            'mia-hairline-strong' => 'color-mix(in oklab, var(--gray-400) 55%, transparent)',
            'mia-ink' => 'var(--gray-950)',
            /*
             * One step darker than the obvious choice for a muted tone. The
             * shade above it measures around 4.1:1 on this cream — enough to
             * pass a glance, not enough to pass AA for text.
             */
            'mia-ink-muted' => 'var(--gray-600)',
            'mia-accent-wash' => 'color-mix(in oklab, var(--primary-200) 42%, transparent)',
            'mia-accent-line' => 'color-mix(in oklab, var(--primary-500) 55%, transparent)',

            /*
             * Tailwind's font tokens, restated on the panel rather than left
             * to `:root`.
             *
             * An application stylesheet loaded through `viteStylesheets()`
             * imports Tailwind's default theme layer, which declares
             * `--font-sans` and `--font-serif` on `:root` without Filament's
             * leading `var(--font-family)`. That would silently drop the
             * configured families and return the panel to a system stack.
             *
             * Declaring them here fixes it for good: these land on `<body>`
             * and `:root` is `<html>`, so the cascade never compares the two
             * — an inherited value simply loses to one set on the element
             * itself, whatever the specificity or source order.
             */
            'font-sans' => "var(--font-family), ui-sans-serif, system-ui, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'",
            'font-serif' => "var(--serif-font-family), ui-serif, Georgia, Cambria, 'Times New Roman', Times, serif",
            'font-mono' => "var(--mono-font-family), ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace",
            'default-font-family' => 'var(--font-sans)',
            'default-mono-font-family' => 'var(--font-mono)',

            'mia-heading-font' => $this->serifHeadings ? 'var(--font-serif)' : 'var(--font-sans)',
            'mia-heading-weight' => $this->serifHeadings ? '500' : '600',
            'mia-heading-tracking' => $this->serifHeadings ? '-0.011em' : '-0.018em',

            ...$this->shadowTokens(
                ambient: 0.05,
                cast: 0.09,
                deep: 0.11,
            ),
        ];
    }

    /**
     * Dark mode is not a recolour of light mode: the surfaces climb the warm
     * neutral instead of descending it, and shadows lean on depth of tone
     * rather than opacity, which pure-black shadows cannot provide here.
     *
     * @return array<string, string>
     */
    public function darkTokens(): array
    {
        return [
            'mia-canvas' => 'var(--gray-950)',
            'mia-surface' => 'var(--gray-900)',
            'mia-surface-sunken' => 'color-mix(in oklab, var(--gray-950) 60%, var(--gray-900))',
            'mia-surface-raised' => 'var(--gray-800)',
            'mia-hairline' => 'color-mix(in oklab, var(--gray-700) 62%, transparent)',
            'mia-hairline-strong' => 'color-mix(in oklab, var(--gray-600) 70%, transparent)',
            'mia-ink' => 'var(--color-white)',
            'mia-ink-muted' => 'var(--gray-400)',
            'mia-accent-wash' => 'color-mix(in oklab, var(--primary-500) 16%, transparent)',
            'mia-accent-line' => 'color-mix(in oklab, var(--primary-400) 45%, transparent)',

            ...$this->shadowTokens(
                ambient: 0.30,
                cast: 0.42,
                deep: 0.52,
            ),
        ];
    }

    /** @return array<string, string> */
    protected function radiusTokens(): array
    {
        $tokens = [];

        foreach ($this->roundness->tokens() as $name => $value) {
            $tokens["mia-{$name}"] = $value;
        }

        foreach ($this->roundness->chartTokens() as $name => $value) {
            $tokens["mia-{$name}"] = $value;
        }

        // Retune Tailwind's own scale so the stylesheet's existing `rounded-*`
        // utilities follow the configured roundness.
        foreach (['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl'] as $step) {
            $tokens["radius-{$step}"] = "var(--mia-radius-{$step})";
        }

        return $tokens;
    }

    /** @return array<string, string> */
    protected function densityTokens(): array
    {
        $tokens = [];

        foreach ($this->density->tokens() as $name => $value) {
            $tokens["mia-{$name}"] = $value;
        }

        return $tokens;
    }

    /**
     * Diffuse, wide shadows tinted with the darkest neutral. Blur radii are
     * large and offsets small, so elevation reads as ambient light rather than
     * a hard drop shadow.
     *
     * @return array<string, string>
     */
    protected function shadowTokens(float $ambient, float $cast, float $deep): array
    {
        // A completely flat interface declares no shadow at all, rather than a
        // fully transparent one the browser would still have to composite.
        if ($this->elevation <= 0.0) {
            return [
                'mia-shadow-sm' => 'none',
                'mia-shadow-md' => 'none',
                'mia-shadow-lg' => 'none',
                'mia-shadow-xl' => 'none',
                'shadow-sm' => 'none',
                'shadow' => 'none',
                'shadow-md' => 'none',
                'shadow-lg' => 'none',
                'shadow-xl' => 'none',
            ];
        }

        $e = $this->elevation;

        $tint = fn(float $basePct): string => sprintf(
            'color-mix(in oklab, var(--gray-950) %s%%, transparent)',
            round(min(55, $basePct * $e), 1),
        );

        $sSm = sprintf('0 1px 2px %s', $tint(6));
        $sMd = sprintf('0 %dpx %dpx %s, 0 %dpx %dpx -%dpx %s', max(1, round(2 * $e)), max(3, round(4 * $e)), $tint(7), max(4, round(8 * $e)), max(10, round(20 * $e)), max(2, round(4 * $e)), $tint(15));
        $sLg = sprintf('0 %dpx %dpx %s, 0 %dpx %dpx -%dpx %s', max(1, round(3 * $e)), max(4, round(6 * $e)), $tint(8), max(8, round(16 * $e)), max(18, round(36 * $e)), max(4, round(8 * $e)), $tint(19));
        $sXl = sprintf('0 %dpx %dpx %s, 0 %dpx %dpx -%dpx %s', max(2, round(4 * $e)), max(6, round(8 * $e)), $tint(9), max(14, round(28 * $e)), max(28, round(56 * $e)), max(6, round(12 * $e)), $tint(25));

        return [
            'mia-shadow-sm' => $sSm,
            'mia-shadow-md' => $sMd,
            'mia-shadow-lg' => $sLg,
            'mia-shadow-xl' => $sXl,
            'shadow-sm' => $sSm,
            'shadow' => $sMd,
            'shadow-md' => $sMd,
            'shadow-lg' => $sLg,
            'shadow-xl' => $sXl,
        ];
    }

    /** @param  array<string, string>  $tokens */
    protected function declarations(array $tokens): string
    {
        $css = '';

        foreach ($tokens as $name => $value) {
            $css .= "--{$name}:{$value};";
        }

        return $css;
    }
}
