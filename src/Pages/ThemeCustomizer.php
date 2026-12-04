<?php

namespace EduardoGP321\FilamentMia\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use EduardoGP321\FilamentMia\Enums\Density;
use EduardoGP321\FilamentMia\Enums\Roundness;
use EduardoGP321\FilamentMia\Exceptions\InvalidThemeOption;
use EduardoGP321\FilamentMia\MiaTheme;
use EduardoGP321\FilamentMia\Settings\Contracts\SettingsRepository;
use EduardoGP321\FilamentMia\Settings\Presets;
use EduardoGP321\FilamentMia\Settings\ThemeSettings;
use EduardoGP321\FilamentMia\Support\FontLibrary;
use EduardoGP321\FilamentMia\Support\PreviewSheet;
use UnitEnum;

/**
 * Edit the theme from inside the panel.
 *
 * The preview is not an approximation. Every control writes a custom property
 * that the compiled stylesheet already reads, and the same `PreviewSheet` that
 * paints the preview is what the theme emits once the settings are saved, so
 * what is on screen before saving is what the panel becomes after.
 *
 * Nothing here can generate a Tailwind class. That is the constraint that
 * makes a pre-compiled theme configurable at all: the stylesheet is fixed at
 * build time and only the values it reads can change.
 *
 * @property-read Schema $form
 */
class ThemeCustomizer extends Page
{
    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    protected static bool $isDiscovered = false;

    protected string $view = 'filament-mia::pages.theme-customizer';

    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return MiaTheme::get()->getCustomizerNavigationIcon() ?? Heroicon::OutlinedSwatch;
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return MiaTheme::get()->getCustomizerNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        return MiaTheme::get()->getCustomizerNavigationSort();
    }

    public static function getNavigationLabel(): string
    {
        return __('filament-mia::customizer.title');
    }

    public function getTitle(): string
    {
        return __('filament-mia::customizer.title');
    }

    public function getSubheading(): ?string
    {
        return __('filament-mia::customizer.subheading');
    }

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::Full;
    }

    public static function canAccess(): bool
    {
        return MiaTheme::get()->isCustomizerAuthorized();
    }

    public function mount(): void
    {
        $settings = $this->currentSettings()->toArray();
        $settings['custom_neutral'] = filled($settings['neutral_color'] ?? null);
        $settings['table_striped'] = ! empty($settings['table_striped']) ? 1 : 0;
        $settings['error_selected_code'] = '404';
        $settings['error_pages'] = ! empty($settings['error_pages'])
            ? array_replace_recursive(ThemeSettings::defaultErrorPages(), $settings['error_pages'])
            : ThemeSettings::defaultErrorPages();

        if (empty($settings['preset'])) {
            $settings['preset'] = Presets::match($settings);
        }

        $this->form->fill($settings);

        $this->refreshPreview();
    }

    public function form(Schema $schema): Schema
    {
        $components = [
            $this->presetSection(),
            $this->colourSection(),
            $this->typographySection(),
            $this->shapeSection(),
            $this->depthSection(),
            $this->sidebarSection(),
            $this->topbarSection(),
            $this->tableAndCardSection(),
            $this->notificationsSection(),
        ];

        if (static::hasPublishedErrors()) {
            $components[] = $this->errorsSection();
        }

        return $schema
            ->statePath('data')
            ->components($components);
    }

    public static function hasPublishedErrors(): bool
    {
        return is_dir(resource_path('views/errors'));
    }

    protected function presetSection(): Section
    {
        return Section::make(__('filament-mia::customizer.presets.heading'))
            ->description(__('filament-mia::customizer.presets.description'))
            ->icon(Heroicon::OutlinedSparkles)
            ->collapsible()
            ->schema([
                Radio::make('preset')
                    ->hiddenLabel()
                    ->options(Presets::options())
                    ->descriptions(Presets::descriptions())
                    ->columns(['default' => 1, 'sm' => 2])
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set): void {
                        if ($state === null || ($settings = Presets::settings($state)) === null) {
                            return;
                        }

                        // Apply the preset's complete design decisions including fonts and status colors
                        foreach ($settings as $key => $value) {
                            if ($key === 'table_striped') {
                                $set($key, ! empty($value) ? 1 : 0);
                                continue;
                            }
                            $set($key, $value);
                        }

                        $set('custom_neutral', filled($settings['neutral_color'] ?? null));

                        $this->refreshPreview();
                    }),
            ]);
    }

    protected function colourSection(): Section
    {
        return Section::make(__('filament-mia::customizer.colour.heading'))
            ->description(__('filament-mia::customizer.colour.description'))
            ->icon(Heroicon::OutlinedSwatch)
            ->collapsible()
            ->columns(2)
            ->schema([
                $this->preview(ColorPicker::make('accent_color'))
                    ->label(__('filament-mia::customizer.colour.accent'))
                    ->helperText(__('filament-mia::customizer.colour.accent_help'))
                    ->required(),

                $this->preview(ColorPicker::make('secondary_color'))
                    ->label(__('filament-mia::customizer.colour.secondary'))
                    ->helperText(__('filament-mia::customizer.colour.secondary_help'))
                    ->required(),

                Toggle::make('custom_neutral')
                    ->label(__('filament-mia::customizer.colour.custom_neutral'))
                    ->helperText(__('filament-mia::customizer.colour.custom_neutral_help'))
                    ->live()
                    ->afterStateUpdated(function (bool $state, Get $get, Set $set): void {
                        if (! $state) {
                            $set('neutral_color', null);
                        } elseif (blank($get('neutral_color'))) {
                            $set('neutral_color', '#8A7F6E');
                        }

                        $this->refreshPreview();
                    })
                    ->columnSpanFull(),

                $this->preview(ColorPicker::make('neutral_color'))
                    ->label(__('filament-mia::customizer.colour.neutral'))
                    ->helperText(__('filament-mia::customizer.colour.neutral_help'))
                    ->visible(fn(Get $get): bool => (bool) $get('custom_neutral'))
                    ->columnSpanFull(),

                $this->preview(ColorPicker::make('danger_color'))
                    ->label(__('filament-mia::customizer.colour.danger'))
                    ->required(),

                $this->preview(ColorPicker::make('warning_color'))
                    ->label(__('filament-mia::customizer.colour.warning'))
                    ->required(),

                $this->preview(ColorPicker::make('success_color'))
                    ->label(__('filament-mia::customizer.colour.success'))
                    ->required(),

                $this->preview(ColorPicker::make('info_color'))
                    ->label(__('filament-mia::customizer.colour.info'))
                    ->required(),
            ]);
    }

    protected function typographySection(): Section
    {
        return Section::make(__('filament-mia::customizer.type.heading'))
            ->description(__('filament-mia::customizer.type.description'))
            ->icon(Heroicon::OutlinedDocumentText)
            ->collapsible()
            ->columns(2)
            ->schema([
                $this->preview(Select::make('sans_font'))
                    ->label(__('filament-mia::customizer.type.sans'))
                    ->options(FontLibrary::sans())
                    ->searchable()
                    ->required(),

                $this->preview(Select::make('serif_font'))
                    ->label(__('filament-mia::customizer.type.serif'))
                    ->options(FontLibrary::serif())
                    ->searchable()
                    ->required(),

                $this->preview(Toggle::make('serif_headings'))
                    ->label(__('filament-mia::customizer.type.serif_headings'))
                    ->helperText(__('filament-mia::customizer.type.serif_headings_help'))
                    ->columnSpanFull(),
            ]);
    }

    protected function shapeSection(): Section
    {
        return Section::make(__('filament-mia::customizer.shape.heading'))
            ->description(__('filament-mia::customizer.shape.description'))
            ->icon(Heroicon::OutlinedSquares2x2)
            ->collapsible()
            ->columns(['default' => 1, 'sm' => 2])
            ->schema([
                $this->preview(ToggleButtons::make('roundness'))
                    ->label(__('filament-mia::customizer.shape.roundness'))
                    ->options(array_combine(
                        Roundness::values(),
                        array_map(
                            fn(string $value): string => __("filament-mia::customizer.shape.roundness_options.{$value}"),
                            Roundness::values(),
                        ),
                    ))
                    ->columns(2) // <-- Reemplaza ->grid(['default' => 3])
                    ->required(),

                $this->preview(ToggleButtons::make('density'))
                    ->label(__('filament-mia::customizer.shape.density'))
                    ->options(array_combine(
                        Density::values(),
                        array_map(
                            fn(string $value): string => __("filament-mia::customizer.shape.density_options.{$value}"),
                            Density::values(),
                        ),
                    ))
                    ->columns(3) // <-- Reemplaza ->grid(['default' => 3])
                    ->required(),
            ]);
    }

    protected function depthSection(): Section
    {
        return Section::make(__('filament-mia::customizer.depth.heading'))
            ->description(__('filament-mia::customizer.depth.description'))
            ->icon(Heroicon::OutlinedCube)
            ->collapsible()
            ->columns(2)
            ->schema([
                $this->preview(Slider::make('elevation'))
                    ->label(__('filament-mia::customizer.depth.elevation'))
                    ->helperText('0.0 (Plano) - 1.0 (Equilibrado) - 2.0 (Máxima elevación)')
                    ->minValue(0.0)
                    ->maxValue(2.0)
                    ->step(0.1)
                    ->decimalPlaces(1)
                    ->tooltips(),

                $this->preview(Toggle::make('motion'))
                    ->label(__('filament-mia::customizer.depth.motion'))
                    ->helperText(__('filament-mia::customizer.depth.motion_help')),
            ]);
    }

    protected function sidebarSection(): Section
    {
        return Section::make(__('filament-mia::customizer.sidebar.heading'))
            ->description(__('filament-mia::customizer.sidebar.description'))
            ->icon(Heroicon::OutlinedBars3BottomLeft)
            ->collapsible()
            ->columns(2)
            ->schema([
                $this->preview(ToggleButtons::make('sidebar_width'))
                    ->label(__('filament-mia::customizer.sidebar.width'))
                    ->helperText(__('filament-mia::customizer.sidebar.width_help'))
                    ->options([
                        '16rem' => __('filament-mia::customizer.sidebar.width_options.16rem'),
                        '18rem' => __('filament-mia::customizer.sidebar.width_options.18rem'),
                        '20rem' => __('filament-mia::customizer.sidebar.width_options.20rem'),
                        '22rem' => __('filament-mia::customizer.sidebar.width_options.22rem'),
                    ])
                    ->inline()
                    ->default('18rem')
                    ->required(),

                $this->preview(ToggleButtons::make('sidebar_style'))
                    ->label(__('filament-mia::customizer.sidebar.style'))
                    ->helperText(__('filament-mia::customizer.sidebar.style_help'))
                    ->options([
                        'transparent' => __('filament-mia::customizer.sidebar.style_options.transparent'),
                        'solid' => __('filament-mia::customizer.sidebar.style_options.solid'),
                        'floating' => __('filament-mia::customizer.sidebar.style_options.floating'),
                    ])
                    ->inline()
                    ->default('transparent')
                    ->required(),
            ]);
    }

    protected function topbarSection(): Section
    {
        return Section::make(__('filament-mia::customizer.topbar.heading'))
            ->description(__('filament-mia::customizer.topbar.description'))
            ->icon(Heroicon::OutlinedSparkles)
            ->collapsible()
            ->columns(1)
            ->schema([
                $this->preview(ToggleButtons::make('topbar_style'))
                    ->label(__('filament-mia::customizer.topbar.style'))
                    ->helperText(__('filament-mia::customizer.topbar.style_help'))
                    ->options([
                        'glass' => __('filament-mia::customizer.topbar.style_options.glass'),
                        'solid' => __('filament-mia::customizer.topbar.style_options.solid'),
                        'transparent' => __('filament-mia::customizer.topbar.style_options.transparent'),
                    ])
                    ->inline()
                    ->default('glass')
                    ->required(),
            ]);
    }

    protected function tableAndCardSection(): Section
    {
        return Section::make(__('filament-mia::customizer.tables_cards.heading'))
            ->description(__('filament-mia::customizer.tables_cards.description'))
            ->icon(Heroicon::OutlinedTableCells)
            ->collapsible()
            ->columns(2)
            ->schema([
                $this->preview(ToggleButtons::make('table_striped'))
                    ->label(__('filament-mia::customizer.tables_cards.striped_label'))
                    ->helperText(__('filament-mia::customizer.tables_cards.striped_help'))
                    ->boolean(
                        trueLabel: __('filament-mia::customizer.tables_cards.striped_active'),
                        falseLabel: __('filament-mia::customizer.tables_cards.striped_inactive'),
                    )
                    ->icons([
                        true => Heroicon::OutlinedBars3,
                        false => Heroicon::OutlinedStop,
                    ])
                    ->default(false),

                $this->preview(ToggleButtons::make('card_border_style'))
                    ->label(__('filament-mia::customizer.tables_cards.dividers_label'))
                    ->helperText(__('filament-mia::customizer.tables_cards.dividers_help'))
                    ->options([
                        'hairline' => __('filament-mia::customizer.tables_cards.dividers_hairline'),
                        'frameless' => __('filament-mia::customizer.tables_cards.dividers_frameless'),
                    ])
                    ->icons([
                        'hairline' => Heroicon::OutlinedSquare2Stack,
                        'frameless' => Heroicon::OutlinedSparkles,
                    ])
                    ->default('hairline')
                    ->required(),

                $this->preview(Radio::make('infolist_style'))
                    ->label(__('filament-mia::customizer.tables_cards.infolist_label'))
                    ->helperText(__('filament-mia::customizer.tables_cards.infolist_help'))
                    ->options([
                        'tiles' => __('filament-mia::customizer.tables_cards.infolist_tiles'),
                        'editorial' => __('filament-mia::customizer.tables_cards.infolist_editorial'),
                        'property-rows' => __('filament-mia::customizer.tables_cards.infolist_property_rows'),
                        'left-accent' => __('filament-mia::customizer.tables_cards.infolist_left_accent'),
                        'elevated-cards' => __('filament-mia::customizer.tables_cards.infolist_elevated_cards'),
                    ])
                    ->descriptions([
                        'tiles' => __('filament-mia::customizer.tables_cards.infolist_descriptions.tiles'),
                        'editorial' => __('filament-mia::customizer.tables_cards.infolist_descriptions.editorial'),
                        'property-rows' => __('filament-mia::customizer.tables_cards.infolist_descriptions.property-rows'),
                        'left-accent' => __('filament-mia::customizer.tables_cards.infolist_descriptions.left-accent'),
                        'elevated-cards' => __('filament-mia::customizer.tables_cards.infolist_descriptions.elevated-cards'),
                    ])
                    ->default('tiles')
                    ->columnSpanFull()
                    ->required(),
            ]);
    }

    protected function notificationsSection(): Section
    {
        return Section::make(__('filament-mia::customizer.notifications_style.heading'))
            ->description(__('filament-mia::customizer.notifications_style.description'))
            ->icon(Heroicon::OutlinedBellAlert)
            ->collapsible()
            ->headerActions([
                Action::make('testNotification')
                    ->label(__('filament-mia::customizer.notifications_style.test_button'))
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->size('xs')
                    ->color('gray')
                    ->action(fn () => $this->sendTestNotification()),
            ])
            ->schema([
                $this->preview(Radio::make('notification_style'))
                    ->label(__('filament-mia::customizer.notifications_style.preset_label'))
                    ->helperText(__('filament-mia::customizer.notifications_style.preset_help'))
                    ->options([
                        'accent-rail' => __('filament-mia::customizer.notifications_style.presets.accent-rail'),
                        'tinted-glass' => __('filament-mia::customizer.notifications_style.presets.tinted-glass'),
                        'solid-bold' => __('filament-mia::customizer.notifications_style.presets.solid-bold'),
                        'minimal-pill' => __('filament-mia::customizer.notifications_style.presets.minimal-pill'),
                        'editorial-outline' => __('filament-mia::customizer.notifications_style.presets.editorial-outline'),
                    ])
                    ->descriptions([
                        'accent-rail' => __('filament-mia::customizer.notifications_style.preset_descriptions.accent-rail'),
                        'tinted-glass' => __('filament-mia::customizer.notifications_style.preset_descriptions.tinted-glass'),
                        'solid-bold' => __('filament-mia::customizer.notifications_style.preset_descriptions.solid-bold'),
                        'minimal-pill' => __('filament-mia::customizer.notifications_style.preset_descriptions.minimal-pill'),
                        'editorial-outline' => __('filament-mia::customizer.notifications_style.preset_descriptions.editorial-outline'),
                    ])
                    ->default('accent-rail')
                    ->required(),
            ]);
    }

    public function sendTestNotification(): void
    {
        $this->refreshPreview();

        Notification::make()
            ->title(__('filament-mia::customizer.notifications_style.test_title'))
            ->body(__('filament-mia::customizer.notifications_style.test_body'))
            ->success()
            ->send();
    }

    protected function errorsSection(): Section
    {
        $codes = ['404', '403', '419', '500'];
        $codeSchemas = [];

        foreach ($codes as $code) {
            $codeSchemas[] = Grid::make(2)
                ->visible(fn (Get $get) => (string) ($get('error_selected_code') ?? '404') === (string) $code)
                ->schema([
                    $this->preview(
                        TextInput::make("error_pages.{$code}.heading")
                            ->label('Título de error (Heading)')
                            ->columnSpan(2)
                    ),
                    $this->preview(
                        Textarea::make("error_pages.{$code}.body")
                            ->label('Descripción / Mensaje')
                            ->rows(2)
                            ->columnSpan(2)
                    ),
                    $this->preview(
                        Select::make("error_pages.{$code}.icon")
                            ->label('Icono de Filament (Heroicons)')
                            ->options([
                                'heroicon-o-magnifying-glass' => 'Lupa (heroicon-o-magnifying-glass)',
                                'heroicon-o-shield-exclamation' => 'Escudo de alerta (heroicon-o-shield-exclamation)',
                                'heroicon-o-lock-closed' => 'Candado (heroicon-o-lock-closed)',
                                'heroicon-o-clock' => 'Reloj (heroicon-o-clock)',
                                'heroicon-o-exclamation-triangle' => 'Advertencia (heroicon-o-exclamation-triangle)',
                                'heroicon-o-server-stack' => 'Servidor (heroicon-o-server-stack)',
                                'heroicon-o-x-circle' => 'Error X (heroicon-o-x-circle)',
                                'heroicon-o-no-symbol' => 'Prohibido (heroicon-o-no-symbol)',
                                'heroicon-o-arrow-path' => 'Recargar (heroicon-o-arrow-path)',
                                'heroicon-o-information-circle' => 'Información (heroicon-o-information-circle)',
                                'heroicon-o-question-mark-circle' => 'Pregunta (heroicon-o-question-mark-circle)',
                                'heroicon-o-bolt' => 'Rayo (heroicon-o-bolt)',
                                'heroicon-o-bug-ant' => 'Bug / Insecto (heroicon-o-bug-ant)',
                            ])
                            ->searchable()
                    ),
                    $this->preview(
                        ColorPicker::make("error_pages.{$code}.color")
                            ->label('Color de estado / acento')
                    ),
                    $this->preview(
                        TextInput::make("error_pages.{$code}.button_text")
                            ->label('Texto del botón de acción')
                    ),
                    $this->preview(
                        Toggle::make("error_pages.{$code}.show_code")
                            ->label('Mostrar número de código HTTP')
                            ->inline(false)
                    ),
                ]);
        }

        return Section::make('Pantallas de Error')
            ->description('Personaliza el contenido, iconos y colores de las páginas de error HTTP.')
            ->icon(Heroicon::OutlinedExclamationTriangle)
            ->collapsible()
            ->schema([
                Select::make('error_selected_code')
                    ->label('Seleccionar tipo de error a personalizar')
                    ->options([
                        '404' => '404 — Página no encontrada (Not Found)',
                        '403' => '403 — Acceso denegado / Prohibido (Forbidden)',
                        '419' => '419 — Sesión expirada (Page Expired)',
                        '500' => '500 — Error interno del servidor (Server Error)',
                    ])
                    ->default('404')
                    ->selectablePlaceholder(false)
                    ->live()
                    ->afterStateUpdated(fn () => $this->refreshPreview()),
                ...$codeSchemas,
            ]);
    }

    /**
     * Make a field drive the preview.
     *
     * Debounced rather than immediate: a colour picker emits a value on every
     * pointer move, and each one costs a round trip to rebuild the ramps.
     *
     * @template TField of Field
     *
     * @param  TField  $field
     * @return TField
     */
    protected function preview(Field $field): Field
    {
        $isImmediate = $field instanceof Toggle || $field instanceof ToggleButtons || $field instanceof Select;

        $configured = $isImmediate ? $field->live() : $field->live(debounce: 150);

        return $configured->afterStateUpdated(function (Set $set, Get $get): void {
            $this->syncPresetState($set, $get);
            $this->refreshPreview();
        });
    }

    protected function syncPresetState(Set $set, Get $get): void
    {
        try {
            $rawState = $this->form->getRawState();
            $matched = Presets::match($rawState);
            $set('preset', $matched);
        } catch (\Throwable) {
            // Ignore during intermediate typing states
        }
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [];
    }

    public function resetAction(): Action
    {
        return Action::make('reset')
            ->label(__('filament-mia::customizer.actions.reset'))
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->color('gray')
            ->size('sm')
            ->outlined()
            ->requiresConfirmation()
            ->modalHeading(__('filament-mia::customizer.actions.reset_heading'))
            ->modalDescription(__('filament-mia::customizer.actions.reset_description'))
            ->action(fn () => $this->reset_());
    }

    public function saveAction(): Action
    {
        return Action::make('save')
            ->label(__('filament-mia::customizer.actions.save'))
            ->icon(Heroicon::OutlinedCheck)
            ->size('sm')
            ->action(fn () => $this->save());
    }

    public function save(): void
    {
        try {
            /** @var array<string, mixed> $state */
            $state = $this->form->getState();

            if (empty($state['custom_neutral'])) {
                $state['neutral_color'] = null;
            }

            $settings = ThemeSettings::fromArray($state);
        } catch (InvalidThemeOption $exception) {
            Notification::make()
                ->title(__('filament-mia::customizer.notifications.invalid'))
                ->body($exception->getMessage())
                ->danger()
                ->send();

            return;
        }

        $this->repository()->put($this->panelId(), $settings->toArray());

        Notification::make()
            ->title(__('filament-mia::customizer.notifications.saved'))
            ->success()
            ->send();
    }

    /**
     * Discard the saved record, returning the panel to the values in
     * `config/filament-mia.php` and the fluent API.
     *
     * Named with a trailing underscore because Livewire's `Component::reset()`
     * is a different thing entirely and overriding it would break the form.
     */
    public function reset_(): void
    {
        $this->repository()->forget($this->panelId());

        $defaults = ThemeSettings::defaults()->toArray();
        $defaults['custom_neutral'] = false;
        $defaults['table_striped'] = ! empty($defaults['table_striped']) ? 1 : 0;
        $defaults['preset'] = Presets::match($defaults);
        $defaults['error_selected_code'] = '404';
        $defaults['error_pages'] = ThemeSettings::defaultErrorPages();

        $this->form->fill($defaults);

        $this->refreshPreview();

        Notification::make()
            ->title(__('filament-mia::customizer.notifications.reset'))
            ->success()
            ->send();
    }

    /**
     * Rebuild the preview stylesheet and hand it to the browser.
     *
     * Invalid input is expected while typing a colour, so a failure here only
     * leaves the previous preview in place rather than raising anything.
     */
    public function refreshPreview(): void
    {
        try {
            /** @var array<string, mixed> $state */
            $state = $this->form->getRawState();

            $settings = ThemeSettings::fromArray($state);
        } catch (InvalidThemeOption) {
            return;
        }

        $sheet = new PreviewSheet($this->panelId(), $settings);

        $this->dispatch(
            'mia-preview',
            css: $sheet->css(),
            fonts: $sheet->fontUrls(),
        );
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
