<x-filament-panels::page>
    <div
        x-data="{
            viewport: 'desktop',
            previewMode: localStorage.getItem('theme') || 'system',

            get isDark() {
                if (this.previewMode === 'dark') return true;
                if (this.previewMode === 'light') return false;
                return window.matchMedia('(prefers-color-scheme: dark)').matches;
            },

            // Valores reactivos del formulario Livewire
            get layout() {
                return $wire.get('data.login_layout') || 'card';
            },
            get bgType() {
                return $wire.get('data.login_bg_type') || 'gradient';
            },
            get bgImage() {
                return $wire.get('data.login_bg_image') || '';
            },
            get bgOpacity() {
                const val = $wire.get('data.login_bg_opacity');
                return val !== undefined ? Number(val) : 0.85;
            },
            get grain() {
                const val = $wire.get('data.login_grain');
                return val !== undefined ? Boolean(val) : true;
            },
            get glassLevel() {
                return $wire.get('data.login_glass_level') || 'none';
            },
            get showLogo() {
                const val = $wire.get('data.login_show_logo');
                return val !== undefined ? Boolean(val) : true;
            },
            get heading() {
                const val = $wire.get('data.login_heading');
                return (val && val.trim() !== '') ? val : 'Iniciar sesión';
            },
            get tagline() {
                const val = $wire.get('data.login_tagline');
                return (val && val.trim() !== '') ? val : 'Ingresa tus credenciales para acceder.';
            },
            get headerAlign() {
                return $wire.get('data.login_header_align') || 'center';
            },
            get mobileBehavior() {
                return $wire.get('data.login_mobile_behavior') || 'stack';
            },

            // Cálculo dinámico de estilos de fondo
            get backgroundStyle() {
                let style = '';
                if (this.bgType === 'image' && this.bgImage) {
                    const overlay = this.isDark
                        ? `rgba(15, 23, 42, ${this.bgOpacity})`
                        : `rgba(253, 251, 247, ${this.bgOpacity})`;
                    style = `background-image: linear-gradient(${overlay}, ${overlay}), url('${this.bgImage}'); background-size: cover; background-position: center;`;
                } else if (this.bgType === 'mesh') {
                    if (this.isDark) {
                        style = 'background: radial-gradient(at 0% 0%, var(--primary-900, #312e81) 0px, transparent 50%), radial-gradient(at 100% 0%, var(--secondary-900, #701a75) 0px, transparent 50%), radial-gradient(at 100% 100%, var(--primary-950, #172554) 0px, transparent 50%), #0f172a;';
                    } else {
                        style = 'background: radial-gradient(at 0% 0%, var(--primary-200, #c7d2fe) 0px, transparent 50%), radial-gradient(at 100% 0%, var(--secondary-200, #f5d0fe) 0px, transparent 50%), radial-gradient(at 50% 100%, var(--primary-100, #e0e7ff) 0px, transparent 50%), #fdfbf7;';
                    }
                } else if (this.bgType === 'solid') {
                    style = this.isDark ? 'background-color: var(--gray-950, #09090b);' : 'background-color: var(--gray-50, #fdfbf7);';
                }
                return style;
            }
        }"
        class="fi-mia-login-studio space-y-6"
    >
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">
            {{-- Columna Izquierda: Formulario de Configuración --}}
            <div class="xl:col-span-7 space-y-6">
                {{ $this->form }}
            </div>

            {{-- Columna Derecha: Previsualizador en Vivo Multi-dispositivo (Sticky) --}}
            <div class="xl:col-span-5 xl:sticky xl:top-6 space-y-4">
                {{-- Barra de herramientas del simulador --}}
                <div class="fi-section rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-3.5 shadow-sm">
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        {{-- Selector de dispositivo (Viewport) --}}
                        <div class="inline-flex items-center gap-1 p-1 bg-gray-100 dark:bg-gray-800 rounded-xl border border-gray-200/60 dark:border-gray-700/60">
                            <button
                                type="button"
                                x-on:click="viewport = 'desktop'"
                                class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-lg transition-all"
                                :class="viewport === 'desktop' ? 'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-xs font-semibold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'"
                            >
                                <x-filament::icon icon="heroicon-m-computer-desktop" class="w-3.5 h-3.5" />
                                <span>{{ __('filament-mia::login_studio.preview.viewports.desktop') }}</span>
                            </button>
                            <button
                                type="button"
                                x-on:click="viewport = 'tablet'"
                                class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-lg transition-all"
                                :class="viewport === 'tablet' ? 'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-xs font-semibold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'"
                            >
                                <x-filament::icon icon="heroicon-m-device-tablet" class="w-3.5 h-3.5" />
                                <span>{{ __('filament-mia::login_studio.preview.viewports.tablet') }}</span>
                            </button>
                            <button
                                type="button"
                                x-on:click="viewport = 'mobile'"
                                class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-lg transition-all"
                                :class="viewport === 'mobile' ? 'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-xs font-semibold' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white'"
                            >
                                <x-filament::icon icon="heroicon-m-device-phone-mobile" class="w-3.5 h-3.5" />
                                <span>{{ __('filament-mia::login_studio.preview.viewports.mobile') }}</span>
                            </button>
                        </div>

                        {{-- Selector de Modo Claro/Oscuro del simulador --}}
                        <div class="inline-flex items-center p-1 bg-gray-100 dark:bg-gray-800 rounded-xl border border-gray-200/60 dark:border-gray-700/60">
                            <button
                                type="button"
                                x-on:click="previewMode = 'light'"
                                class="p-1.5 rounded-lg transition-all"
                                :class="previewMode === 'light' ? 'bg-white dark:bg-gray-700 text-amber-500 shadow-xs' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-200'"
                                title="{{ __('filament-mia::login_studio.preview.modes.light') }}"
                            >
                                <x-filament::icon icon="heroicon-m-sun" class="w-3.5 h-3.5" />
                            </button>
                            <button
                                type="button"
                                x-on:click="previewMode = 'dark'"
                                class="p-1.5 rounded-lg transition-all"
                                :class="previewMode === 'dark' ? 'bg-white dark:bg-gray-700 text-indigo-400 shadow-xs' : 'text-gray-400 hover:text-gray-600 dark:hover:text-gray-200'"
                                title="{{ __('filament-mia::login_studio.preview.modes.dark') }}"
                            >
                                <x-filament::icon icon="heroicon-m-moon" class="w-3.5 h-3.5" />
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Marco del Simulador (Preview Frame) --}}
                <div class="w-full flex justify-center overflow-hidden transition-all duration-300">
                    <div
                        class="border border-gray-200/80 dark:border-gray-800 rounded-2xl shadow-xl overflow-hidden transition-all duration-300"
                        :class="{
                            'w-full max-w-full': viewport === 'desktop',
                            'w-[480px]': viewport === 'tablet',
                            'w-[340px]': viewport === 'mobile',
                            'dark': isDark
                        }"
                    >
                        {{-- Barra superior de ventana simulada --}}
                        <div class="h-7 bg-gray-100 dark:bg-gray-800/90 border-b border-gray-200 dark:border-gray-700/80 px-3 flex items-center justify-between select-none">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-400/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400/80"></span>
                            </div>
                            <span class="text-[10px] text-gray-500 dark:text-gray-400 truncate max-w-[140px]">
                                login
                            </span>
                            <div class="w-8"></div>
                        </div>

                        {{-- Lienzo de la pantalla de login simulada --}}
                        <div
                            class="fi-mia-preview-layout relative min-h-[500px] flex items-center justify-center p-4 transition-all duration-300"
                            :style="backgroundStyle"
                            :data-mia-login="layout"
                            :class="{
                                'has-grain': grain,
                                'viewport-mobile': viewport === 'mobile'
                            }"
                        >
                            {{-- Stage de marca para Split, Editorial y Showcase --}}
                            <div
                                class="fi-mia-login-stage-simulated"
                                x-show="['split', 'editorial', 'showcase'].includes(layout) && (viewport !== 'mobile' || mobileBehavior !== 'hide_stage')"
                                :class="{
                                    'stage-split': layout === 'split',
                                    'stage-editorial': layout === 'editorial',
                                    'stage-showcase': layout === 'showcase',
                                    'mobile-banner': viewport === 'mobile' && mobileBehavior === 'stack'
                                }"
                            >
                                <div class="stage-inner p-6">
                                    <div class="stage-logo mb-3" x-show="showLogo && (layout === 'split' || layout === 'showcase')">
                                        <x-filament-panels::logo />
                                    </div>
                                    <h2 class="stage-brand-name text-2xl font-serif font-semibold text-white drop-shadow-sm">
                                        {{ filament()->getBrandName() }}
                                    </h2>
                                    <p class="stage-tagline text-xs text-white/80 mt-1 max-w-[24ch] leading-relaxed" x-text="tagline"></p>
                                </div>
                            </div>

                            {{-- Formulario de acceso interactivo --}}
                            <div class="fi-simple-main-ctn w-full max-w-[380px] z-10 transition-all duration-300">
                                <div
                                    class="fi-simple-main rounded-2xl p-6 transition-all duration-300"
                                    :class="{
                                        'bg-white/95 dark:bg-gray-900/95 shadow-xl border border-gray-200/80 dark:border-gray-800': glassLevel === 'none',
                                        'bg-white/75 dark:bg-gray-900/75 backdrop-blur-md shadow-2xl border border-white/40 dark:border-white/10': glassLevel === 'soft',
                                        'bg-white/60 dark:bg-gray-900/60 backdrop-blur-xl shadow-2xl border border-white/50 dark:border-white/15': glassLevel === 'frosted',
                                        'bg-white/45 dark:bg-gray-900/45 backdrop-blur-2xl shadow-2xl border border-white/60 dark:border-white/20': glassLevel === 'deep',
                                        'border-none shadow-none bg-transparent !p-2': layout === 'editorial' || layout === 'portal'
                                    }"
                                >
                                    {{-- Cabecera con Logo y Título --}}
                                    <div
                                        class="mb-5 space-y-2"
                                        :class="headerAlign === 'center' ? 'text-center' : 'text-left'"
                                    >
                                        {{-- Medallón en layout Portal --}}
                                        <div
                                            x-show="showLogo && layout !== 'split' && layout !== 'showcase'"
                                            class="inline-flex items-center justify-center"
                                            :class="{
                                                'p-3 rounded-2xl bg-white dark:bg-gray-800 shadow-md border border-gray-200/60 dark:border-gray-700 mx-auto mb-2': layout === 'portal'
                                            }"
                                        >
                                            <x-filament-panels::logo />
                                        </div>

                                        <h1 class="text-xl font-bold tracking-tight text-gray-900 dark:text-white" x-text="heading"></h1>
                                        <p class="text-xs text-gray-500 dark:text-gray-400" x-text="tagline" x-show="layout !== 'split' && layout !== 'showcase'"></p>
                                    </div>

                                    {{-- Campos simulados idénticos a los de Intranet --}}
                                    <div class="space-y-3.5">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-gray-700 dark:text-gray-300 mb-1">
                                                Correo electrónico
                                            </label>
                                            <input
                                                type="text"
                                                disabled
                                                placeholder="Correo electrónico"
                                                class="w-full px-3 py-1.5 text-xs rounded-lg border border-gray-300/80 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 text-gray-900 dark:text-white shadow-xs pointer-events-none"
                                            />
                                        </div>

                                        <div>
                                            <div class="flex items-center justify-between mb-1">
                                                <label class="block text-[11px] font-semibold text-gray-700 dark:text-gray-300">
                                                    Contraseña
                                                </label>
                                            </div>
                                            <input
                                                type="password"
                                                disabled
                                                value="••••••••••••"
                                                class="w-full px-3 py-1.5 text-xs rounded-lg border border-gray-300/80 dark:border-gray-700 bg-white/70 dark:bg-gray-800/70 text-gray-900 dark:text-white shadow-xs pointer-events-none"
                                            />
                                        </div>

                                        {{-- Botón de autenticación --}}
                                        <div class="pt-2">
                                            <x-filament::button class="w-full justify-center text-xs py-2 shadow-md">
                                                {{ __('filament-mia::login_studio.preview.sample_button') }}
                                            </x-filament::button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Estilos encapsulados para las 6 composiciones en el simulador --}}
    <style>
        .fi-mia-preview-layout.has-grain::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                repeating-linear-gradient(0deg, rgba(0, 0, 0, 0.015) 0 1px, transparent 1px 4px),
                repeating-linear-gradient(90deg, rgba(0, 0, 0, 0.01) 0 1px, transparent 1px 4px);
            pointer-events: none;
            z-index: 1;
        }

        .dark .fi-mia-preview-layout.has-grain::before {
            background-image:
                repeating-linear-gradient(0deg, rgba(255, 255, 255, 0.015) 0 1px, transparent 1px 4px),
                repeating-linear-gradient(90deg, rgba(255, 255, 255, 0.01) 0 1px, transparent 1px 4px);
        }

        /* 1. Card */
        .fi-mia-preview-layout[data-mia-login='card'] {
            justify-content: center;
        }

        /* 2. Split */
        .fi-mia-preview-layout[data-mia-login='split']:not(.viewport-mobile) {
            display: grid;
            grid-template-columns: 1fr 1fr;
            padding: 0;
            align-items: stretch;
        }

        .fi-mia-preview-layout[data-mia-login='split'] .stage-split {
            background: linear-gradient(145deg, #1e1b4b 0%, #312e81 60%, #4c1d95 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        /* 3. Bleed */
        .fi-mia-preview-layout[data-mia-login='bleed'] {
            background: radial-gradient(circle at 20% 20%, var(--primary-300, #c7d2fe) 0%, transparent 60%),
                        radial-gradient(circle at 80% 80%, var(--secondary-300, #f5d0fe) 0%, transparent 60%),
                        #fdfbf7;
        }

        .dark .fi-mia-preview-layout[data-mia-login='bleed'] {
            background: radial-gradient(circle at 20% 20%, var(--primary-900, #1e1b4b) 0%, transparent 60%),
                        radial-gradient(circle at 80% 80%, var(--secondary-900, #581c87) 0%, transparent 60%),
                        #09090b;
        }

        /* 4. Editorial */
        .fi-mia-preview-layout[data-mia-login='editorial']:not(.viewport-mobile) {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            padding: 0;
            align-items: stretch;
        }

        .fi-mia-preview-layout[data-mia-login='editorial'] .stage-editorial {
            border-left: 1px solid var(--mia-hairline, rgba(0, 0, 0, 0.1));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* 5. Portal */
        .fi-mia-preview-layout[data-mia-login='portal'] {
            background: linear-gradient(180deg, color-mix(in oklab, var(--primary-200) 30%, transparent) 0%, transparent 60%);
        }

        /* 6. Showcase */
        .fi-mia-preview-layout[data-mia-login='showcase']:not(.viewport-mobile) {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            padding: 0;
            align-items: stretch;
        }

        .fi-mia-preview-layout[data-mia-login='showcase'] .stage-showcase {
            background: linear-gradient(135deg, rgba(30, 27, 75, 0.95), rgba(67, 56, 202, 0.85));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile behavior */
        .fi-mia-preview-layout.viewport-mobile {
            display: flex !important;
            flex-direction: column !important;
            padding: 1.25rem !important;
        }

        .fi-mia-preview-layout.viewport-mobile .stage-inner {
            padding: 1rem !important;
            text-align: center !important;
        }

        .fi-mia-preview-layout.viewport-mobile .mobile-banner {
            width: 100% !important;
            margin-bottom: 1rem !important;
            border-radius: 1rem !important;
        }
    </style>
</x-filament-panels::page>
