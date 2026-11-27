<?php

namespace JohnRivera7\FilamentMia\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use JohnRivera7\FilamentMia\Enums\LoginLayout;
use JohnRivera7\FilamentMia\Exceptions\InvalidThemeOption;
use JohnRivera7\FilamentMia\MiaTheme;
use JohnRivera7\FilamentMia\Settings\Contracts\SettingsRepository;
use JohnRivera7\FilamentMia\Settings\ThemeSettings;
use UnitEnum;

/**
 * Constructor de Pantalla de Acceso (Login Studio).
 *
 * Permite diseñar, previsualizar y publicar la experiencia de inicio de sesión
 * con múltiples composiciones, efectos glassmorphism, fondos atmosféricos
 * y adaptabilidad responsiva para dispositivos móviles.
 *
 * @property-read Schema $form
 */
class LoginStudio extends Page
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected static bool $isDiscovered = false;

    protected string $view = 'filament-mia::pages.login-studio';

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return MiaTheme::get()->getLoginStudioNavigationIcon() ?? Heroicon::OutlinedLockClosed;
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return MiaTheme::get()->getLoginStudioNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        return MiaTheme::get()->getLoginStudioNavigationSort() ?? 99;
    }

    public static function getNavigationLabel(): string
    {
        return __('filament-mia::login_studio.navigation_label');
    }

    public function getTitle(): string
    {
        return __('filament-mia::login_studio.title');
    }

    public function getSubheading(): ?string
    {
        return __('filament-mia::login_studio.subheading');
    }

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    public static function canAccess(): bool
    {
        return MiaTheme::get()->isLoginStudioAuthorized();
    }

    public function mount(): void
    {
        $settings = $this->currentSettings()->toArray();
        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                $this->layoutSection(),
                $this->atmosphereSection(),
                $this->glassmorphismSection(),
                $this->brandingAndCopySection(),
                $this->mobileSection(),
            ]);
    }

    protected function layoutSection(): Section
    {
        return Section::make(__('filament-mia::login_studio.layouts.heading'))
            ->description(__('filament-mia::login_studio.layouts.description'))
            ->icon(Heroicon::OutlinedSquares2x2)
            ->schema([
                Radio::make('login_layout')
                    ->hiddenLabel()
                    ->options([
                        'card' => __('filament-mia::login_studio.layouts.options.card'),
                        'split' => __('filament-mia::login_studio.layouts.options.split'),
                        'bleed' => __('filament-mia::login_studio.layouts.options.bleed'),
                        'editorial' => __('filament-mia::login_studio.layouts.options.editorial'),
                        'portal' => __('filament-mia::login_studio.layouts.options.portal'),
                        'showcase' => __('filament-mia::login_studio.layouts.options.showcase'),
                    ])
                    ->descriptions([
                        'card' => __('filament-mia::login_studio.layouts.descriptions.card'),
                        'split' => __('filament-mia::login_studio.layouts.descriptions.split'),
                        'bleed' => __('filament-mia::login_studio.layouts.descriptions.bleed'),
                        'editorial' => __('filament-mia::login_studio.layouts.descriptions.editorial'),
                        'portal' => __('filament-mia::login_studio.layouts.descriptions.portal'),
                        'showcase' => __('filament-mia::login_studio.layouts.descriptions.showcase'),
                    ])
                    ->columns(['default' => 1, 'sm' => 2, 'xl' => 3])
                    ->live()
                    ->required(),
            ]);
    }

    protected function atmosphereSection(): Section
    {
        return Section::make(__('filament-mia::login_studio.atmosphere.heading'))
            ->description(__('filament-mia::login_studio.atmosphere.description'))
            ->icon(Heroicon::OutlinedSparkles)
            ->collapsible()
            ->columns(['default' => 1, 'sm' => 2])
            ->schema([
                ToggleButtons::make('login_bg_type')
                    ->label(__('filament-mia::login_studio.atmosphere.bg_type'))
                    ->options([
                        'gradient' => __('filament-mia::login_studio.atmosphere.types.gradient'),
                        'mesh' => __('filament-mia::login_studio.atmosphere.types.mesh'),
                        'image' => __('filament-mia::login_studio.atmosphere.types.image'),
                        'solid' => __('filament-mia::login_studio.atmosphere.types.solid'),
                    ])
                    ->icons([
                        'gradient' => Heroicon::OutlinedSwatch,
                        'mesh' => Heroicon::OutlinedSparkles,
                        'image' => Heroicon::OutlinedPhoto,
                        'solid' => Heroicon::OutlinedSquare2Stack,
                    ])
                    ->default('gradient')
                    ->columns(['default' => 2, 'sm' => 4])
                    ->live()
                    ->columnSpanFull()
                    ->required(),

                TextInput::make('login_bg_image')
                    ->label(__('filament-mia::login_studio.atmosphere.image_url'))
                    ->helperText(__('filament-mia::login_studio.atmosphere.image_help'))
                    ->placeholder('https://images.unsplash.com/... o /images/fondo.webp')
                    ->live(debounce: 300)
                    ->visible(fn(Get $get): bool => $get('login_bg_type') === 'image')
                    ->columnSpanFull(),

                Slider::make('login_bg_opacity')
                    ->label(__('filament-mia::login_studio.atmosphere.scrim_opacity'))
                    ->helperText(__('filament-mia::login_studio.atmosphere.scrim_help'))
                    ->minValue(0.1)
                    ->maxValue(1.0)
                    ->step(0.05)
                    ->decimalPlaces(2)
                    ->default(0.85)
                    ->live(debounce: 150)
                    ->tooltips(),

                Toggle::make('login_grain')
                    ->label(__('filament-mia::login_studio.atmosphere.grain_label'))
                    ->helperText(__('filament-mia::login_studio.atmosphere.grain_help'))
                    ->default(true)
                    ->live(),
            ]);
    }

    protected function glassmorphismSection(): Section
    {
        return Section::make(__('filament-mia::login_studio.glass.heading'))
            ->description(__('filament-mia::login_studio.glass.description'))
            ->icon(Heroicon::OutlinedEye)
            ->collapsible()
            ->columns(['default' => 1, 'sm' => 2])
            ->schema([
                ToggleButtons::make('login_glass_level')
                    ->label(__('filament-mia::login_studio.glass.level_label'))
                    ->helperText(__('filament-mia::login_studio.glass.level_help'))
                    ->options([
                        'none' => __('filament-mia::login_studio.glass.levels.none'),
                        'soft' => __('filament-mia::login_studio.glass.levels.soft'),
                        'frosted' => __('filament-mia::login_studio.glass.levels.frosted'),
                        'deep' => __('filament-mia::login_studio.glass.levels.deep'),
                    ])
                    ->default('none')
                    ->columns(4)
                    ->live()
                    ->columnSpanFull()
                    ->afterStateUpdated(function (string $state, callable $set): void {
                        $set('login_card_glass', $state !== 'none');
                    })
                    ->required(),

                Toggle::make('login_card_glass')
                    ->label(__('filament-mia::login_studio.glass.card_glass_toggle'))
                    ->helperText(__('filament-mia::login_studio.glass.card_glass_help'))
                    ->live()
                    ->afterStateUpdated(function (bool $state, callable $set, Get $get): void {
                        if ($state && $get('login_glass_level') === 'none') {
                            $set('login_glass_level', 'frosted');
                        } elseif (! $state) {
                            $set('login_glass_level', 'none');
                        }
                    }),
            ]);
    }

    protected function brandingAndCopySection(): Section
    {
        return Section::make(__('filament-mia::login_studio.branding.heading'))
            ->description(__('filament-mia::login_studio.branding.description'))
            ->icon(Heroicon::OutlinedDocumentText)
            ->collapsible()
            ->columns(['default' => 1, 'sm' => 2])
            ->schema([
                Toggle::make('login_show_logo')
                    ->label(__('filament-mia::login_studio.branding.show_logo'))
                    ->helperText(__('filament-mia::login_studio.branding.show_logo_help'))
                    ->default(true)
                    ->live(),

                ToggleButtons::make('login_header_align')
                    ->label(__('filament-mia::login_studio.branding.align'))
                    ->options([
                        'center' => __('filament-mia::login_studio.branding.align_center'),
                        'left' => __('filament-mia::login_studio.branding.align_left'),
                    ])
                    ->icons([
                        'center' => Heroicon::OutlinedBars3,
                        'left' => Heroicon::OutlinedBars3BottomLeft,
                    ])
                    ->default('center')
                    ->inline()
                    ->live(),

                TextInput::make('login_heading')
                    ->label(__('filament-mia::login_studio.branding.heading_label'))
                    ->placeholder(__('filament-mia::login_studio.branding.heading_placeholder'))
                    ->helperText(__('filament-mia::login_studio.branding.heading_help'))
                    ->maxLength(80)
                    ->live(debounce: 300)
                    ->columnSpanFull(),

                TextInput::make('login_tagline')
                    ->label(__('filament-mia::login_studio.branding.tagline_label'))
                    ->placeholder(__('filament-mia::login_studio.branding.tagline_placeholder'))
                    ->helperText(__('filament-mia::login_studio.branding.tagline_help'))
                    ->maxLength(140)
                    ->live(debounce: 300)
                    ->columnSpanFull(),
            ]);
    }

    protected function mobileSection(): Section
    {
        return Section::make(__('filament-mia::login_studio.mobile.heading'))
            ->description(__('filament-mia::login_studio.mobile.description'))
            ->icon(Heroicon::OutlinedDevicePhoneMobile)
            ->collapsible()
            ->schema([
                Radio::make('login_mobile_behavior')
                    ->label(__('filament-mia::login_studio.mobile.behavior'))
                    ->options([
                        'stack' => __('filament-mia::login_studio.mobile.behaviors.stack'),
                        'hide_stage' => __('filament-mia::login_studio.mobile.behaviors.hide_stage'),
                        'full_card' => __('filament-mia::login_studio.mobile.behaviors.full_card'),
                    ])
                    ->descriptions([
                        'stack' => __('filament-mia::login_studio.mobile.descriptions.stack'),
                        'hide_stage' => __('filament-mia::login_studio.mobile.descriptions.hide_stage'),
                        'full_card' => __('filament-mia::login_studio.mobile.descriptions.full_card'),
                    ])
                    ->default('stack')
                    ->columns(['default' => 1, 'sm' => 3])
                    ->live(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('reset')
                ->label(__('filament-mia::login_studio.actions.reset'))
                ->icon(Heroicon::OutlinedArrowUturnLeft)
                ->color('gray')
                ->link()
                ->requiresConfirmation()
                ->modalHeading(__('filament-mia::login_studio.actions.reset_heading'))
                ->modalDescription(__('filament-mia::login_studio.actions.reset_description'))
                ->action(fn() => $this->resetSettings()),

            Action::make('save')
                ->label(__('filament-mia::login_studio.actions.save'))
                ->icon(Heroicon::OutlinedCheck)
                ->action(fn() => $this->saveSettings()),
        ];
    }

    public function saveSettings(): void
    {
        try {
            /** @var array<string, mixed> $state */
            $state = $this->form->getState();

            // Combinar con la configuración actual del panel para no perder colores ni tipografías
            $current = $this->currentSettings()->toArray();
            $merged = array_merge($current, $state);

            $settings = ThemeSettings::fromArray($merged);
        } catch (InvalidThemeOption $exception) {
            Notification::make()
                ->title(__('filament-mia::login_studio.notifications.invalid'))
                ->body($exception->getMessage())
                ->danger()
                ->send();

            return;
        }

        $this->repository()->put($this->panelId(), $settings->toArray());

        Notification::make()
            ->title(__('filament-mia::login_studio.notifications.saved'))
            ->success()
            ->send();
    }

    public function resetSettings(): void
    {
        $defaults = ThemeSettings::defaults()->toArray();

        // Extraer únicamente los campos de login de los valores por defecto
        $loginDefaults = [
            'login_layout' => $defaults['login_layout'],
            'login_tagline' => $defaults['login_tagline'],
            'login_heading' => $defaults['login_heading'],
            'login_card_glass' => $defaults['login_card_glass'],
            'login_show_logo' => $defaults['login_show_logo'],
            'login_bg_type' => $defaults['login_bg_type'],
            'login_bg_image' => $defaults['login_bg_image'],
            'login_bg_opacity' => $defaults['login_bg_opacity'],
            'login_grain' => $defaults['login_grain'],
            'login_glass_level' => $defaults['login_glass_level'],
            'login_header_align' => $defaults['login_header_align'],
            'login_mobile_behavior' => $defaults['login_mobile_behavior'],
        ];

        $this->form->fill($loginDefaults);

        Notification::make()
            ->title(__('filament-mia::login_studio.notifications.reset'))
            ->success()
            ->send();
    }

    protected function currentSettings(): ThemeSettings
    {
        return ThemeSettings::fromArray(
            $this->repository()->get($this->panelId()),
            MiaTheme::get()->toSettings(),
        );
    }

    protected function repository(): SettingsRepository
    {
        return app(SettingsRepository::class);
    }

    protected function panelId(): string
    {
        return filament()->getCurrentOrDefaultPanel()?->getId() ?? 'default';
    }
}
