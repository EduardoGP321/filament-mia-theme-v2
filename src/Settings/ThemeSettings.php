<?php

namespace JohnRivera7\FilamentMia\Settings;

use JohnRivera7\FilamentMia\Enums\Density;
use JohnRivera7\FilamentMia\Enums\LoginLayout;
use JohnRivera7\FilamentMia\Enums\Roundness;
use JohnRivera7\FilamentMia\Exceptions\InvalidThemeOption;
use JohnRivera7\FilamentMia\Support\ColorValidator;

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
     * @param  string|null  $loginTagline  Shown only by the compositions that
     *                                     stage the brand separately.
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
        public readonly LoginLayout $loginLayout,
        public readonly ?string $loginTagline,
        public readonly string $sidebarWidth = '18rem',
        public readonly string $sidebarStyle = 'transparent',
        public readonly string $topbarStyle = 'glass',
        public readonly bool $tableStriped = false,
        public readonly string $cardBorderStyle = 'hairline',
        public readonly ?string $loginHeading = null,
        public readonly bool $loginCardGlass = false,
        public readonly bool $loginShowLogo = true,
        public readonly string $loginBgType = 'gradient',
        public readonly ?string $loginBgImage = null,
        public readonly float $loginBgOpacity = 0.85,
        public readonly bool $loginGrain = true,
        public readonly string $loginGlassLevel = 'none',
        public readonly string $loginHeaderAlign = 'center',
        public readonly string $loginMobileBehavior = 'stack',
        public readonly ?string $preset = null,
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
            loginLayout: LoginLayout::fromValue($values['login_layout'] ?? $fallback->loginLayout),
            loginTagline: static::normaliseTagline(
                array_key_exists('login_tagline', $values)
                    ? $values['login_tagline']
                    : $fallback->loginTagline,
            ),
            sidebarWidth: (string) ($values['sidebar_width'] ?? $fallback->sidebarWidth ?? '18rem'),
            sidebarStyle: (string) ($values['sidebar_style'] ?? $fallback->sidebarStyle ?? 'transparent'),
            topbarStyle: (string) ($values['topbar_style'] ?? $fallback->topbarStyle ?? 'glass'),
            tableStriped: (bool) ($values['table_striped'] ?? $fallback->tableStriped ?? false),
            cardBorderStyle: in_array($values['card_border_style'] ?? null, ['hairline', 'frameless'], true)
                ? $values['card_border_style']
                : ($fallback->cardBorderStyle ?? 'hairline'),
            loginHeading: array_key_exists('login_heading', $values) ? ($values['login_heading'] ? (string) $values['login_heading'] : null) : $fallback->loginHeading,
            loginCardGlass: (bool) ($values['login_card_glass'] ?? $fallback->loginCardGlass ?? false),
            loginShowLogo: (bool) ($values['login_show_logo'] ?? $fallback->loginShowLogo ?? true),
            loginBgType: (string) ($values['login_bg_type'] ?? $fallback->loginBgType ?? 'gradient'),
            loginBgImage: array_key_exists('login_bg_image', $values) ? ($values['login_bg_image'] ? (string) $values['login_bg_image'] : null) : $fallback->loginBgImage,
            loginBgOpacity: (float) ($values['login_bg_opacity'] ?? $fallback->loginBgOpacity ?? 0.85),
            loginGrain: (bool) ($values['login_grain'] ?? $fallback->loginGrain ?? true),
            loginGlassLevel: (string) ($values['login_glass_level'] ?? $fallback->loginGlassLevel ?? ($values['login_card_glass'] ?? false ? 'frosted' : 'none')),
            loginHeaderAlign: (string) ($values['login_header_align'] ?? $fallback->loginHeaderAlign ?? 'center'),
            loginMobileBehavior: (string) ($values['login_mobile_behavior'] ?? $fallback->loginMobileBehavior ?? 'stack'),
            preset: array_key_exists('preset', $values)
                ? ($values['preset'] && in_array($values['preset'], Presets::names(), true) ? $values['preset'] : Presets::match($values))
                : ($fallback->preset ?? Presets::match($values)),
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
            loginLayout: LoginLayout::fromValue($config['login']['layout'] ?? LoginLayout::Card),
            loginTagline: static::normaliseTagline($config['login']['tagline'] ?? null),
            sidebarWidth: (string) ($config['sidebar_width'] ?? '18rem'),
            sidebarStyle: (string) ($config['sidebar_style'] ?? 'transparent'),
            topbarStyle: (string) ($config['topbar_style'] ?? 'glass'),
            tableStriped: (bool) ($config['tables']['striped'] ?? false),
            cardBorderStyle: (string) ($config['cards']['border_style'] ?? 'hairline'),
            loginHeading: isset($config['login']['heading']) ? (string) $config['login']['heading'] : null,
            loginCardGlass: (bool) ($config['login']['card_glass'] ?? false),
            loginShowLogo: (bool) ($config['login']['show_logo'] ?? true),
            loginBgType: (string) ($config['login']['bg_type'] ?? 'gradient'),
            loginBgImage: isset($config['login']['bg_image']) ? (string) $config['login']['bg_image'] : null,
            loginBgOpacity: (float) ($config['login']['bg_opacity'] ?? 0.85),
            loginGrain: (bool) ($config['login']['grain'] ?? true),
            loginGlassLevel: (string) ($config['login']['glass_level'] ?? 'none'),
            loginHeaderAlign: (string) ($config['login']['header_align'] ?? 'center'),
            loginMobileBehavior: (string) ($config['login']['mobile_behavior'] ?? 'stack'),
            preset: null,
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
            'login_layout' => $this->loginLayout->value,
            'login_tagline' => $this->loginTagline,
            'sidebar_width' => $this->sidebarWidth,
            'sidebar_style' => $this->sidebarStyle,
            'topbar_style' => $this->topbarStyle,
            'table_striped' => $this->tableStriped,
            'card_border_style' => $this->cardBorderStyle,
            'login_heading' => $this->loginHeading,
            'login_card_glass' => $this->loginCardGlass,
            'login_show_logo' => $this->loginShowLogo,
            'login_bg_type' => $this->loginBgType,
            'login_bg_image' => $this->loginBgImage,
            'login_bg_opacity' => $this->loginBgOpacity,
            'login_grain' => $this->loginGrain,
            'login_glass_level' => $this->loginGlassLevel,
            'login_header_align' => $this->loginHeaderAlign,
            'login_mobile_behavior' => $this->loginMobileBehavior,
        ];
    }

    /**
     * A single line of copy, or null.
     *
     * Trimmed and capped rather than validated against a pattern: this is the
     * one setting whose value is prose, and the cap is what keeps a paragraph
     * pasted into the field from breaking the composition it appears in.
     */
    protected static function normaliseTagline(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');

        return blank($value) ? null : mb_substr($value, 0, 120);
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function with(array $values): static
    {
        return static::fromArray($values, $this);
    }
}
