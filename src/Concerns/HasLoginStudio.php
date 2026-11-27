<?php

namespace JohnRivera7\FilamentMia\Concerns;

use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;
use JohnRivera7\FilamentMia\Enums\LoginLayout;
use JohnRivera7\FilamentMia\Settings\Contracts\SettingsRepository;
use JohnRivera7\FilamentMia\Settings\ThemeSettings;

/**
 * Trait para personalizar la página de Login en Filament usando Login Studio.
 *
 * Inyecta los estilos y configuraciones de Mía Login Studio ÚNICAMENTE
 * en la pantalla de inicio de sesión, manteniendo la apariencia del panel intacta.
 *
 * Uso en tu clase Login personalizada:
 *
 *     namespace App\Filament\Pages\Auth;
 *
 *     use Filament\Auth\Pages\Login as BaseLogin;
 *     use JohnRivera7\FilamentMia\Concerns\HasLoginStudio;
 *
 *     class Login extends BaseLogin
 *     {
 *         use HasLoginStudio;
 *         ...
 *     }
 */
trait HasLoginStudio
{
    /** @var array<string, mixed>|null */
    protected static ?array $loginStudioSettings = null;

    /**
     * Se ejecuta automáticamente cuando Livewire inicializa el componente de Login.
     */
    public function bootHasLoginStudio(): void
    {
        // 1. Inyectar mia.css EXCLUSIVAMENTE en esta página de Login (scoped a static::class)
        $themeAsset = FilamentAsset::getTheme('mia');
        if ($themeAsset) {
            $href = $themeAsset->getHref();
            FilamentView::registerRenderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString("<link rel=\"stylesheet\" href=\"{$href}\" data-mia-login />"),
                scopes: static::class,
            );
        }

        // 2. Inyectar el escenario de marca y los estilos de Login Studio EXCLUSIVAMENTE en esta página
        $settings = $this->getLoginStudioSettings();
        $layout = $this->getLoginStudioLayout();

        FilamentView::registerRenderHook(
            PanelsRenderHook::SIMPLE_LAYOUT_START,
            fn (): \Illuminate\Contracts\View\View => view('filament-mia::login-stage', [
                'layout' => $layout,
                'tagline' => $settings['login_tagline'] ?? null,
                'heading' => $settings['login_heading'] ?? null,
                'cardGlass' => (bool) ($settings['login_card_glass'] ?? false),
                'showLogo' => (bool) ($settings['login_show_logo'] ?? true),
                'bgType' => (string) ($settings['login_bg_type'] ?? 'gradient'),
                'bgImage' => $settings['login_bg_image'] ?? null,
                'bgOpacity' => (float) ($settings['login_bg_opacity'] ?? 0.85),
                'grain' => (bool) ($settings['login_grain'] ?? true),
                'glassLevel' => (string) ($settings['login_glass_level'] ?? 'none'),
                'headerAlign' => (string) ($settings['login_header_align'] ?? 'center'),
                'mobileBehavior' => (string) ($settings['login_mobile_behavior'] ?? 'stack'),
            ]),
            scopes: static::class,
        );
    }

    /**
     * Obtener las configuraciones guardadas de Login Studio para el panel actual.
     *
     * @return array<string, mixed>
     */
    public function getLoginStudioSettings(): array
    {
        if (static::$loginStudioSettings !== null) {
            return static::$loginStudioSettings;
        }

        $panelId = filament()->getCurrentOrDefaultPanel()?->getId() ?? 'admin';
        $stored = app(SettingsRepository::class)->get($panelId);

        return static::$loginStudioSettings = $stored;
    }

    public function getLoginStudioLayout(): LoginLayout
    {
        $settings = $this->getLoginStudioSettings();
        $layoutValue = $settings['login_layout'] ?? 'card';

        return LoginLayout::fromValue($layoutValue);
    }

    public function getLoginStudioHeading(): ?string
    {
        $settings = $this->getLoginStudioSettings();

        return ! empty($settings['login_heading']) ? (string) $settings['login_heading'] : null;
    }

    public function getLoginStudioTagline(): ?string
    {
        $settings = $this->getLoginStudioSettings();

        return ! empty($settings['login_tagline']) ? (string) $settings['login_tagline'] : null;
    }

    public function getLoginStudioShowLogo(): bool
    {
        $settings = $this->getLoginStudioSettings();

        return (bool) ($settings['login_show_logo'] ?? true);
    }

    /**
     * Control del encabezado: si en Login Studio se configuró un título personalizado,
     * se utiliza; si no, se utiliza el encabezado por defecto de la clase.
     */
    public function getHeading(): string|Htmlable
    {
        $custom = $this->getLoginStudioHeading();

        if (filled($custom)) {
            return $custom;
        }

        return 'Iniciar sesión';
    }

    /**
     * Control del subtítulo / mensaje de bienvenida cuando el layout no usa escenario lateral.
     */
    public function getSubHeading(): string|Htmlable|null
    {
        $tagline = $this->getLoginStudioTagline();
        $layout = $this->getLoginStudioLayout();

        if (filled($tagline) && ! $layout->hasStage()) {
            return $tagline;
        }

        return null;
    }

    /**
     * Control del logo en el formulario:
     * Si show_logo es falso, o si el layout mueve la marca al panel lateral (split o showcase),
     * no se muestra el logo sobre el formulario para evitar duplicidad.
     */
    public function hasLogo(): bool
    {
        if (! $this->getLoginStudioShowLogo()) {
            return false;
        }

        if ($this->getLoginStudioLayout()->movesBrandToStage()) {
            return false;
        }

        return true;
    }
}
