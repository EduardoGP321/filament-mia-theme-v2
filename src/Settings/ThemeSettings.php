<?php

namespace EduardoGP321\FilamentMia\Settings;

use EduardoGP321\FilamentMia\Enums\Density;
use EduardoGP321\FilamentMia\Enums\Roundness;
use EduardoGP321\FilamentMia\Exceptions\InvalidThemeOption;
use EduardoGP321\FilamentMia\Support\ColorValidator;

/**
 * The subset of the theme that the customiser can edit, as a value object.
 *
 * Not every option is here. `sidebarWidth()`, `viteStylesheets()` and the
 * Vite build directory stay code-only: they are wiring rather than design
 * decisions, and an interface that let an administrator repoint a build
 * directory would be a footgun rather than a feature.
 *
 * Every property maps onto a `MiaTheme` setter, so a stored settings record
 * and a fluent call produce exactly the same panel.
 */
class ThemeSettings
{
    /**
     * @param  string|null  $neutralColor  Null keeps the curated warm ramp.
     */
    final public function __construct(
        public readonly string $accentColor,
        public readonly string $secondaryColor,
        public readonly ?string $neutralColor,
        public readonly string $dangerColor,
        public readonly string $infoColor,
        public readonly string $successColor,
        public readonly string $warningColor,
        public readonly string $sansFont,
        public readonly string $serifFont,
        public readonly bool $serifHeadings,
        public readonly Roundness $roundness,
        public readonly Density $density,
        public readonly float $elevation,
        public readonly bool $motion,
        public readonly string $sidebarWidth = '18rem',
        public readonly string $sidebarStyle = 'transparent',
        public readonly string $topbarStyle = 'glass',
        public readonly bool $tableStriped = false,
        public readonly string $cardBorderStyle = 'hairline',
        public readonly string $infolistStyle = 'tiles',
        public readonly string $notificationStyle = 'accent-rail',
        public readonly ?string $preset = null,
        public readonly array $errorPages = [],
    ) {}

    /**
     * Build from a loosely typed array, validating every value.
     *
     * Anything missing falls back to `$fallback`, which lets a stored record
     * written by an older version of the package — one that did not know about
     * a setting added since — load without error.
     *
     * @param  array<string, mixed>  $values
     *
     * @throws InvalidThemeOption
     */
    public static function fromArray(array $values, ?self $fallback = null): static
    {
        $fallback ??= static::defaults();

        $neutral = array_key_exists('neutral_color', $values)
            ? $values['neutral_color']
            : $fallback->neutralColor;

        return new static(
            accentColor: ColorValidator::validate('accentColor', $values['accent_color'] ?? $fallback->accentColor),
            secondaryColor: ColorValidator::validate('secondaryColor', $values['secondary_color'] ?? $fallback->secondaryColor),
            neutralColor: blank($neutral) ? null : ColorValidator::validate('neutralColor', $neutral),
            dangerColor: ColorValidator::validate('dangerColor', $values['danger_color'] ?? $fallback->dangerColor),
            infoColor: ColorValidator::validate('infoColor', $values['info_color'] ?? $fallback->infoColor),
            successColor: ColorValidator::validate('successColor', $values['success_color'] ?? $fallback->successColor),
            warningColor: ColorValidator::validate('warningColor', $values['warning_color'] ?? $fallback->warningColor),
            sansFont: ColorValidator::validateFontFamily('font', $values['sans_font'] ?? $fallback->sansFont),
            serifFont: ColorValidator::validateFontFamily('font', $values['serif_font'] ?? $fallback->serifFont),
            serifHeadings: (bool) ($values['serif_headings'] ?? $fallback->serifHeadings),
            roundness: Roundness::fromValue($values['roundness'] ?? $fallback->roundness),
            density: Density::fromValue($values['density'] ?? $fallback->density),
            elevation: max(0.0, min(2.0, (float) ($values['elevation'] ?? $fallback->elevation))),
            motion: (bool) ($values['motion'] ?? $fallback->motion),
            sidebarWidth: (string) ($values['sidebar_width'] ?? $fallback->sidebarWidth ?? '18rem'),
            sidebarStyle: (string) ($values['sidebar_style'] ?? $fallback->sidebarStyle ?? 'transparent'),
            topbarStyle: (string) ($values['topbar_style'] ?? $fallback->topbarStyle ?? 'glass'),
            tableStriped: (bool) ($values['table_striped'] ?? $fallback->tableStriped ?? false),
            cardBorderStyle: in_array($values['card_border_style'] ?? null, ['hairline', 'frameless'], true)
                ? $values['card_border_style']
                : ($fallback->cardBorderStyle ?? 'hairline'),
            infolistStyle: in_array($values['infolist_style'] ?? null, ['tiles', 'editorial', 'property-rows', 'left-accent', 'elevated-cards'], true)
                ? $values['infolist_style']
                : ($fallback->infolistStyle ?? 'tiles'),
            notificationStyle: in_array($values['notification_style'] ?? null, ['accent-rail', 'tinted-glass', 'solid-bold', 'minimal-pill', 'editorial-outline'], true)
                ? $values['notification_style']
                : ($fallback->notificationStyle ?? 'accent-rail'),
            preset: array_key_exists('preset', $values)
                ? ($values['preset'] && in_array($values['preset'], Presets::names(), true) ? $values['preset'] : Presets::match($values))
                : ($fallback->preset ?? Presets::match($values)),
            errorPages: array_key_exists('error_pages', $values) && is_array($values['error_pages'])
                ? array_replace_recursive(static::defaultErrorPages(), $values['error_pages'])
                : ($fallback->errorPages ?? static::defaultErrorPages()),
        );
    }

    /**
     * The shipped defaults, as configured in `config/filament-mia.php`.
     *
     * Colours go through the same validator as everything else, so a record
     * built from the config file and one built from the customiser normalise
     * identically and a save that changed nothing produces no diff.
     */
    public static function defaults(): static
    {
        $config = config('filament-mia', []);

        $neutral = $config['colors']['neutral'] ?? null;

        return new static(
            accentColor: ColorValidator::validate('accentColor', $config['colors']['accent'] ?? '#D9A14E'),
            secondaryColor: ColorValidator::validate('secondaryColor', $config['colors']['secondary'] ?? '#E4A987'),
            neutralColor: blank($neutral) ? null : ColorValidator::validate('neutralColor', $neutral),
            dangerColor: ColorValidator::validate('dangerColor', $config['colors']['danger'] ?? '#C1614F'),
            infoColor: ColorValidator::validate('infoColor', $config['colors']['info'] ?? '#8B9FB0'),
            successColor: ColorValidator::validate('successColor', $config['colors']['success'] ?? '#8A9A6B'),
            warningColor: ColorValidator::validate('warningColor', $config['colors']['warning'] ?? '#D9A441'),
            sansFont: ColorValidator::validateFontFamily('font', $config['fonts']['sans'] ?? 'Jost'),
            serifFont: ColorValidator::validateFontFamily('font', $config['fonts']['serif'] ?? 'Cormorant Garamond'),
            serifHeadings: (bool) ($config['typography']['serif_headings'] ?? true),
            roundness: Roundness::fromValue($config['roundness'] ?? Roundness::Soft),
            density: Density::fromValue($config['density'] ?? Density::Comfortable),
            elevation: (float) ($config['elevation'] ?? 1.0),
            motion: (bool) ($config['motion'] ?? true),
            sidebarWidth: (string) ($config['sidebar_width'] ?? '18rem'),
            sidebarStyle: (string) ($config['sidebar_style'] ?? 'transparent'),
            topbarStyle: (string) ($config['topbar_style'] ?? 'glass'),
            tableStriped: (bool) ($config['tables']['striped'] ?? false),
            cardBorderStyle: (string) ($config['cards']['border_style'] ?? 'hairline'),
            infolistStyle: (string) ($config['infolist_style'] ?? 'tiles'),
            notificationStyle: (string) ($config['notification_style'] ?? 'accent-rail'),
            preset: null,
            errorPages: static::defaultErrorPages(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'preset' => $this->preset,
            'accent_color' => $this->accentColor,
            'secondary_color' => $this->secondaryColor,
            'neutral_color' => $this->neutralColor,
            'danger_color' => $this->dangerColor,
            'info_color' => $this->infoColor,
            'success_color' => $this->successColor,
            'warning_color' => $this->warningColor,
            'sans_font' => $this->sansFont,
            'serif_font' => $this->serifFont,
            'serif_headings' => $this->serifHeadings,
            'roundness' => $this->roundness->value,
            'density' => $this->density->value,
            'elevation' => $this->elevation,
            'motion' => $this->motion,
            'sidebar_width' => $this->sidebarWidth,
            'sidebar_style' => $this->sidebarStyle,
            'topbar_style' => $this->topbarStyle,
            'table_striped' => $this->tableStriped,
            'card_border_style' => $this->cardBorderStyle,
            'infolist_style' => $this->infolistStyle,
            'notification_style' => $this->notificationStyle,
            'error_pages' => $this->errorPages,
        ];
    }

    /**
     * Shipped default configurations for error pages (403, 404, 419, 500).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function defaultErrorPages(): array
    {
        return [
            '403' => [
                'title' => 'Acceso denegado',
                'heading' => 'No tienes permiso para acceder a esta página',
                'body' => 'Si consideras que esto es un error, por favor contacta al administrador del sistema.',
                'icon' => 'heroicon-o-shield-exclamation',
                'color' => '#C1614F',
                'show_code' => true,
                'button_text' => 'Regresar',
            ],
            '404' => [
                'title' => 'Página no encontrada',
                'heading' => 'No hay nada en esta dirección',
                'body' => 'La página que buscas no existe o ha sido movida a otra ubicación.',
                'icon' => 'heroicon-o-magnifying-glass',
                'color' => '#D9A14E',
                'show_code' => true,
                'button_text' => 'Regresar al inicio',
            ],
            '419' => [
                'title' => 'Sesión expirada',
                'heading' => 'Tu sesión ha expirado por inactividad',
                'body' => 'Para proteger tus datos, por favor inicia sesión nuevamente.',
                'icon' => 'heroicon-o-clock',
                'color' => '#8B9FB0',
                'show_code' => true,
                'button_text' => 'Iniciar sesión',
            ],
            '500' => [
                'title' => 'Error del servidor',
                'heading' => 'Algo salió mal en el servidor',
                'body' => 'Hemos registrado este error y nuestro equipo técnico lo está revisando.',
                'icon' => 'heroicon-o-exclamation-triangle',
                'color' => '#C1614F',
                'show_code' => true,
                'button_text' => 'Volver a intentar',
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function with(array $values): static
    {
        return static::fromArray($values, $this);
    }
}
