<?php

namespace JohnRivera7\FilamentMia\Support;

use JohnRivera7\FilamentMia\Enums\Density;
use JohnRivera7\FilamentMia\Enums\Roundness;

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
        protected bool $loginCardGlass = false,
        protected bool $loginShowLogo = true,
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

        $loginCardGlassCss = '';
        if ($this->loginCardGlass) {
            $loginCardGlassCss = sprintf(
                ' %s .fi-simple-main { ' .
                    'background-color: color-mix(in oklab, var(--mia-canvas, #fdfbf7) 78%%, transparent) !important; ' .
                    'backdrop-filter: blur(16px) saturate(160%%) !important; ' .
                    '-webkit-backdrop-filter: blur(16px) saturate(160%%) !important; ' .
                    'border: 1px solid color-mix(in oklab, var(--gray-950, #030712) 8%%, transparent) !important; ' .
                    'box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05) !important; ' .
                    '} ' .
                    '.dark %s .fi-simple-main { ' .
                    'background-color: color-mix(in oklab, var(--gray-900, #111827) 78%%, transparent) !important; ' .
                    'border-color: color-mix(in oklab, white 10%%, transparent) !important; ' .
                    '}',
                $selector,
                $selector,
            );
        }

        $loginLogoCss = '';
        if (! $this->loginShowLogo) {
            $loginLogoCss = sprintf(
                ' %s .fi-simple-header .fi-logo, %s .fi-mia-login-stage-logo { display: none !important; }',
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

        return sprintf(
            '%s{%s}.dark %s{%s}%s .fi-section:not(.fi-section-not-contained),%s .fi-ta-ctn,%s .fi-modal-window,%s .fi-dropdown-panel{box-shadow:var(--mia-shadow-md);border:1px solid var(--mia-hairline);}%s%s%s%s%s%s%s%s%s',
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
            $loginCardGlassCss,
            $loginLogoCss,
            $tableStripedCss,
            $cardBorderCss,
            $tableContainerResetCss,
        );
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
