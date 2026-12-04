{{--
    The preview stylesheet is written into `document.head` rather than into
    this template. A `<style>` rendered here would be inside the Livewire
    component, and every re-render would discard it — which is precisely what
    happens on each keystroke that updates the preview.
--}}
<x-filament-panels::page>
    <div x-data="{
        styleId: 'mia-preview',
        currentMode: localStorage.getItem('theme') || 'system',
        open: window.matchMedia('(min-width: 1280px)').matches,
    
        apply(css, fonts) {
            let style = document.getElementById(this.styleId)
    
            if (!style) {
                style = document.createElement('style')
                style.id = this.styleId
                document.head.appendChild(style)
            }
    
            style.textContent = css
    
            fonts.forEach((href) => this.loadFont(href))
        },
    
        loadFont(href) {
            if (document.querySelector(`link[href='${href}']`)) {
                return
            }
    
            const link = document.createElement('link')
            link.rel = 'stylesheet'
            link.href = href
            document.head.appendChild(link)
        },
    
        setMode(mode) {
            this.currentMode = mode
            localStorage.setItem('theme', mode)
    
            if (window.Alpine?.store('theme')) {
                window.Alpine.store('theme', mode)
            }
    
            const isDark = mode === 'dark' || (mode === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)
            document.documentElement.classList.toggle('dark', isDark)
    
            window.dispatchEvent(
                new CustomEvent('theme-changed', { detail: mode }),
            )
        },
    }" x-on:mia-preview.window="apply($event.detail.css, $event.detail.fonts)"
        class="fi-mia-customizer">
        <style>
            .fi-mia-cz {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 1.5rem;
                align-items: start;
            }

            .fi-mia-cz-form {
                min-width: 0;
                display: flex;
                flex-direction: column;
                gap: 1.5rem;
            }

            /* En pantallas estrechas la vista previa va ARRIBA y se puede plegar. */
            .fi-mia-cz-preview {
                order: -1;
                min-width: 0;
            }

            @media (min-width: 1280px) {
                .fi-mia-cz {
                    grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
                    gap: 2rem;
                }

                .fi-mia-cz-preview {
                    order: 0;
                    position: sticky;
                    top: 5.5rem;
                }

                .fi-mia-cz-card {
                    display: flex;
                    flex-direction: column;
                    max-height: calc(100vh - 7rem);
                }

                .fi-mia-cz-body {
                    min-height: 0;
                    overflow-y: auto;
                    overscroll-behavior: contain;
                    scrollbar-width: thin;
                }

                .fi-mia-cz-fold {
                    display: none !important;
                }

                .fi-mia-cz-body {
                    display: flex !important;
                }
            }

            .fi-mia-cz-card {
                background-color: var(--mia-surface, #fff);
                border: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                border-radius: var(--mia-radius-2xl, 1.25rem);
                box-shadow: var(--mia-shadow-md, 0 4px 12px rgb(0 0 0 / .06));
                overflow: hidden;
                isolation: isolate;
            }

            .dark .fi-mia-cz-card {
                background-color: var(--gray-900, #111827);
            }

            .fi-mia-cz-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .75rem;
                padding: .875rem 1.125rem;
                border-bottom: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
            }

            .fi-mia-cz-head-title {
                display: flex;
                align-items: center;
                gap: .625rem;
                min-width: 0;
            }

            .fi-mia-cz-head-icon {
                display: grid;
                place-items: center;
                flex: none;
                width: 2rem;
                height: 2rem;
                border-radius: .625rem;
                background-color: color-mix(in oklab, var(--primary-500) 12%, transparent);
                color: var(--primary-600);
            }

            .dark .fi-mia-cz-head-icon {
                color: var(--primary-300);
            }

            .fi-mia-cz-head h4 {
                font-size: .8125rem;
                font-weight: 600;
                line-height: 1.2;
                color: var(--mia-ink, inherit);
            }

            .fi-mia-cz-head p {
                font-size: .6875rem;
                line-height: 1.3;
                color: var(--mia-ink-muted, #6b7280);
            }

            .fi-mia-cz-fold {
                display: inline-flex;
                align-items: center;
                gap: .25rem;
                font-size: .75rem;
                font-weight: 500;
                padding: .375rem .625rem;
                border-radius: .625rem;
                border: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                color: var(--mia-ink-muted, #6b7280);
            }

            .fi-mia-cz-body {
                display: flex;
                flex-direction: column;
                gap: 1.25rem;
                padding: 1.125rem;
            }

            .fi-mia-cz-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .75rem;
                padding: .875rem 1.125rem;
                border-top: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                background-color: var(--mia-surface-sunken, color-mix(in oklab, var(--gray-500) 4%, transparent));
            }

            /* Selector de modo */
            .fi-mia-cz-modes {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .75rem;
                flex-wrap: wrap;
            }

            .fi-mia-cz-modes-label {
                font-size: .6875rem;
                font-weight: 600;
                letter-spacing: .08em;
                text-transform: uppercase;
                color: var(--mia-ink-muted, #6b7280);
            }

            .fi-mia-cz-seg {
                display: inline-flex;
                padding: .1875rem;
                gap: .125rem;
                border-radius: .75rem;
                background-color: color-mix(in oklab, var(--gray-500) 10%, transparent);
            }

            .fi-mia-cz-seg button {
                display: inline-flex;
                align-items: center;
                gap: .375rem;
                padding: .375rem .75rem;
                border-radius: .5625rem;
                font-size: .75rem;
                font-weight: 500;
                color: var(--mia-ink-muted, #6b7280);
                transition: background-color .15s, color .15s, box-shadow .15s;
            }

            .fi-mia-cz-seg button:hover {
                color: var(--mia-ink, inherit);
            }

            .fi-mia-cz-seg button[aria-pressed='true'] {
                background-color: var(--mia-surface, #fff);
                color: var(--mia-ink, inherit);
                font-weight: 600;
                box-shadow: 0 1px 2px rgb(0 0 0 / .08);
            }

            .dark .fi-mia-cz-seg button[aria-pressed='true'] {
                background-color: var(--gray-700);
            }

            .fi-mia-cz-seg svg {
                width: .875rem;
                height: .875rem;
            }

            .fi-mia-cz-rule {
                height: 1px;
                background-color: var(--mia-hairline, rgb(0 0 0 / .08));
                border: 0;
            }

            .fi-mia-cz-body .fi-mia-specimen-heading {
                font-family: var(--mia-heading-font, var(--font-serif, serif)) !important;
                font-weight: var(--mia-heading-weight, 500) !important;
                letter-spacing: var(--mia-heading-tracking, -0.011em) !important;
                font-size: 1.375rem;
                color: var(--mia-ink, inherit);
                transition: font-family var(--mia-duration, 260ms) ease;
            }

            .fi-mia-cz-body .fi-mia-specimen-body {
                font-family: var(--font-sans, sans-serif) !important;
                font-size: .8125rem;
                line-height: 1.6;
                color: var(--mia-ink-muted, inherit);
                transition: font-family var(--mia-duration, 260ms) ease;
            }

            .fi-mia-specimen,
            .fi-mia-cz-body {
                font-family: var(--font-sans, sans-serif);
            }

            .fi-mia-cz-label {
                display: flex;
                align-items: center;
                gap: .375rem;
                font-size: .6875rem;
                font-weight: 600;
                letter-spacing: .08em;
                text-transform: uppercase;
                color: var(--mia-ink-muted, #6b7280);
                margin-bottom: .5rem;
            }

            .fi-mia-cz-label svg {
                width: .875rem;
                height: .875rem;
            }

            /* Tabla de muestra: una sola pieza, con pie alineado a sus columnas */
            .fi-mia-cz-table-wrap {
                overflow-x: auto;
                border: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                border-radius: var(--mia-radius-xl, 1rem);
                transition: border-color 200ms ease, box-shadow 200ms ease;
            }

            .fi-mia-cz-table {
                width: 100%;
                border-collapse: collapse;
                font-size: .8125rem;
                font-variant-numeric: tabular-nums;
            }

            .fi-mia-cz-table th,
            .fi-mia-cz-table td {
                padding: calc(0.625rem * var(--mia-density, 1)) calc(0.875rem * var(--mia-density, 1));
                text-align: start;
                white-space: nowrap;
                transition: padding 200ms ease, background-color 200ms ease, border-color 200ms ease;
            }

            .fi-mia-cz-table th {
                font-size: .6875rem;
                font-weight: 600;
                letter-spacing: .05em;
                text-transform: uppercase;
                color: var(--mia-ink-muted, #6b7280);
                background-color: color-mix(in oklab, var(--gray-500) 6%, transparent);
            }

            .fi-mia-cz-table tbody tr+tr td {
                border-top: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                transition: border-color 200ms ease;
            }

            .fi-mia-cz-table tbody tr:nth-child(even) td {
                background-color: transparent;
                transition: background-color 200ms ease;
            }

            .fi-mia-cz-table tfoot td {
                border-top: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                font-weight: 600;
            }

            .fi-mia-cz-table .is-num {
                text-align: end;
                font-family: var(--font-mono, ui-monospace, monospace);
            }

            .fi-mia-cz-note {
                margin-top: .375rem;
                font-size: .6875rem;
                color: var(--mia-ink-muted, #6b7280);
                text-align: end;
            }

            /* Espaciado de la muestra: reactivo a la densidad */
            .fi-mia-cz-body .fi-mia-specimen {
                display: flex;
                flex-direction: column;
                gap: calc(1.375rem * var(--mia-density, 1));
                transition: gap 200ms ease;
            }

            .fi-mia-cz-body .fi-mia-specimen-heading {
                margin: 0 0 .625rem;
                line-height: 1.2;
            }

            .fi-mia-cz-body .fi-mia-specimen-body {
                margin: 0;
                line-height: 1.65;
            }

            /* Muestra de error de alta fidelidad */
            .fi-mia-error-preview-canvas {
                position: relative;
                padding: 2.25rem 1.25rem;
                border-radius: var(--mia-radius-2xl, 1rem);
                border: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                background-color: var(--mia-canvas, #FDFBF7);
                background-image:
                    repeating-linear-gradient(0deg, color-mix(in oklab, var(--primary-950, #000) 1.2%, transparent) 0 1px, transparent 1px 5px),
                    repeating-linear-gradient(90deg, color-mix(in oklab, var(--primary-950, #000) 0.8%, transparent) 0 1px, transparent 1px 5px),
                    radial-gradient(60% 50% at 22% 18%, color-mix(in oklab, var(--primary-500) 18%, transparent) 0%, transparent 68%),
                    radial-gradient(55% 45% at 82% 82%, color-mix(in oklab, var(--secondary-500) 14%, transparent) 0%, transparent 70%);
                display: flex;
                justify-content: center;
                align-items: center;
                overflow: hidden;
            }

            .dark .fi-mia-error-preview-canvas {
                background-color: var(--gray-950, #09090b);
                background-image:
                    repeating-linear-gradient(0deg, color-mix(in oklab, white 1%, transparent) 0 1px, transparent 1px 5px),
                    repeating-linear-gradient(90deg, color-mix(in oklab, white 0.7%, transparent) 0 1px, transparent 1px 5px),
                    radial-gradient(60% 50% at 22% 18%, color-mix(in oklab, var(--primary-500) 14%, transparent) 0%, transparent 68%),
                    radial-gradient(55% 45% at 82% 82%, color-mix(in oklab, var(--secondary-500) 10%, transparent) 0%, transparent 70%);
            }

            .fi-mia-error-preview-card {
                position: relative;
                width: 100%;
                max-width: 21rem;
                padding: 1.75rem 1.25rem;
                text-align: center;
                background-color: color-mix(in oklab, var(--mia-surface, #ffffff) 90%, transparent);
                border: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                border-radius: var(--mia-radius-3xl, 1.5rem);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), var(--mia-shadow-lg, 0 10px 25px -5px rgba(0, 0, 0, 0.08));
                backdrop-filter: blur(8px);
                transition: all 200ms ease;
            }

            .dark .fi-mia-error-preview-card {
                background-color: color-mix(in oklab, var(--gray-900, #18181b) 88%, transparent);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05), var(--mia-shadow-lg, 0 10px 25px -5px rgba(0, 0, 0, 0.3));
            }

            .fi-mia-preview-error-mark {
                width: 5.25rem;
                height: 5.25rem;
                border-radius: 9999px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.15rem auto;
                transition: all 200ms ease;

                --err-color: var(--err-custom-color, var(--primary-600));
                --err-bg: color-mix(in oklab, var(--err-custom-color, var(--primary-500)) 16%, transparent);
                --err-border: color-mix(in oklab, var(--err-custom-color, var(--primary-500)) 35%, transparent);
                --err-glow: color-mix(in oklab, var(--err-custom-color, var(--primary-500)) 22%, transparent);

                background: var(--err-bg);
                border: 1.5px solid var(--err-border);
                box-shadow: 0 0 20px var(--err-glow);
                color: var(--err-color);
            }

            .dark .fi-mia-preview-error-mark {
                --err-color: color-mix(in oklab, var(--err-custom-color, var(--primary-400)) 50%, white);
                --err-bg: color-mix(in oklab, var(--err-custom-color, var(--primary-400)) 26%, transparent);
                --err-border: color-mix(in oklab, var(--err-custom-color, var(--primary-400)) 50%, white);
                --err-glow: color-mix(in oklab, var(--err-custom-color, var(--primary-400)) 35%, white);
            }

            .fi-mia-preview-error-mark svg,
            .fi-mia-preview-error-mark .fi-icon {
                width: 2.25rem !important;
                height: 2.25rem !important;
                stroke: currentColor !important;
                stroke-width: 1.75 !important;
            }

            .fi-mia-cz-body .fi-mia-hover-card {
                padding: calc(0.875rem * var(--mia-density, 1)) calc(1.125rem * var(--mia-density, 1)) !important;
                border: 1px solid var(--mia-hairline, rgb(0 0 0 / .08));
                border-radius: var(--mia-radius-xl, 1rem);
                background-color: var(--mia-surface, #fff);
                box-shadow: var(--mia-shadow-md);
                cursor: pointer;
                transition: padding 200ms ease, transform 260ms ease, box-shadow 260ms ease, border-color 200ms ease;
            }

            .fi-mia-cz-body .fi-mia-specimen-row {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: calc(0.75rem * var(--mia-density, 1));
                transition: gap 200ms ease;
            }

            /* Badges con aire propio, también dentro de la tabla */
            .fi-mia-cz-body .fi-badge {
                padding: .25rem .625rem;
                line-height: 1.3;
            }

            .fi-mia-cz-body .fi-mia-cz-table .fi-badge {
                padding: .1875rem .5625rem;
            }

            .fi-mia-cz-body .fi-mia-cz-label {
                margin-bottom: .75rem;
            }

            .fi-mia-cz-body .fi-mia-cz-table th,
            .fi-mia-cz-body .fi-mia-cz-table td {
                padding: calc(0.75rem * var(--mia-density, 1)) calc(1rem * var(--mia-density, 1));
            }

            .fi-mia-cz-body .fi-mia-cz-note {
                margin-top: .625rem;
            }

            .fi-mia-cz-body {
                display: flex;
                flex-direction: column;
                gap: calc(1.375rem * var(--mia-density, 1));
                padding: calc(1.25rem * var(--mia-density, 1));
                transition: padding 200ms ease, gap 200ms ease;
            }
        </style>

        <div class="fi-mia-cz">
            {{-- Formulario --}}
            <div class="fi-mia-cz-form">
                {{ $this->form }}
            </div>

            {{-- Vista previa en vivo: fija junto al formulario en pantallas anchas, arriba y plegable en las estrechas --}}
            <aside class="fi-mia-cz-preview" aria-label="Vista previa en vivo">
                <div class="fi-mia-cz-card">
                    <div class="fi-mia-cz-head">
                        <div class="fi-mia-cz-head-title">
                            <span class="fi-mia-cz-head-icon">
                                <x-filament::icon icon="heroicon-o-eye" class="h-4 w-4" />
                            </span>
                            <div>
                                <h4>{{ __('filament-mia::customizer.specimen.heading') }} en vivo</h4>
                                <p>Los cambios se ven aquí al instante. Pulsa Guardar para publicarlos.</p>
                            </div>
                        </div>

                        <button type="button" class="fi-mia-cz-fold" x-on:click="open = ! open"
                            x-bind:aria-expanded="open">
                            <span x-text="open ? 'Ocultar' : 'Mostrar'"></span>
                        </button>
                    </div>

                    <div class="fi-mia-cz-body" x-show="open" x-cloak>
                        @if (filament()->hasDarkMode())
                            <div class="fi-mia-cz-modes">
                                <span class="fi-mia-cz-modes-label">Modo</span>

                                <div class="fi-mia-cz-seg" role="group" aria-label="Previsualizar modo">
                                    <button type="button" x-on:click="setMode('light')"
                                        x-bind:aria-pressed="currentMode === 'light'">
                                        <x-filament::icon icon="heroicon-m-sun" />
                                        <span>Claro</span>
                                    </button>
                                    <button type="button" x-on:click="setMode('dark')"
                                        x-bind:aria-pressed="currentMode === 'dark'">
                                        <x-filament::icon icon="heroicon-m-moon" />
                                        <span>Oscuro</span>
                                    </button>
                                    <button type="button" x-on:click="setMode('system')"
                                        x-bind:aria-pressed="currentMode === 'system'">
                                        <x-filament::icon icon="heroicon-m-computer-desktop" />
                                        <span>Sistema</span>
                                    </button>
                                </div>
                            </div>

                            <hr class="fi-mia-cz-rule">
                        @endif

                        <div class="fi-mia-specimen">
                            {{-- Tipografía --}}
                            <div>
                                <div class="fi-mia-cz-label">
                                    <x-filament::icon icon="heroicon-m-document-text" />
                                    Tipografía
                                </div>
                                <h3 class="fi-mia-specimen-heading">
                                    {{ __('filament-mia::customizer.specimen.sample_heading') }}</h3>
                                <p class="fi-mia-specimen-body">
                                    {{ __('filament-mia::customizer.specimen.sample_body') }}</p>
                            </div>

                            {{-- Profundidad y movimiento --}}
                            <div class="fi-mia-hover-card fi-mia-card-sample">
                                <div
                                    style="display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .375rem;">
                                    <span class="fi-mia-cz-label" style="margin: 0; color: var(--primary-600);">
                                        <x-filament::icon icon="heroicon-m-cube" />
                                        Profundidad y movimiento
                                    </span>
                                    <x-filament::badge size="xs">Pasa el cursor aquí</x-filament::badge>
                                </div>
                                <p class="fi-mia-specimen-body" style="font-size: .75rem; margin: 0;">
                                    Si <strong>Movimiento</strong> está activo, esta tarjeta y los botones flotan
                                    suavemente al pasar el cursor. Si está apagado, la respuesta es instantánea.
                                </p>
                            </div>

                            {{-- Botones --}}
                            <div class="fi-mia-specimen-row">
                                <x-filament::button
                                    size="sm">{{ __('filament-mia::customizer.specimen.primary_action') }}</x-filament::button>
                                <x-filament::button color="gray" size="sm"
                                    outlined>{{ __('filament-mia::customizer.specimen.secondary_action') }}</x-filament::button>
                            </div>

                            {{-- Badges --}}
                            <div class="fi-mia-specimen-row" style="gap: .5rem;">
                                <x-filament::badge
                                    color="success">{{ __('filament-mia::customizer.specimen.badge_success') }}</x-filament::badge>
                                <x-filament::badge
                                    color="warning">{{ __('filament-mia::customizer.specimen.badge_warning') }}</x-filament::badge>
                                <x-filament::badge
                                    color="danger">{{ __('filament-mia::customizer.specimen.badge_danger') }}</x-filament::badge>
                                <x-filament::badge
                                    color="info">{{ __('filament-mia::customizer.specimen.badge_info') }}</x-filament::badge>
                            </div>

                            {{-- Tabla --}}
                            <div>
                                <div class="fi-mia-cz-label">
                                    <x-filament::icon icon="heroicon-m-table-cells" />
                                    Muestra de tabla
                                </div>

                                <div class="fi-mia-cz-table-wrap fi-mia-card-sample">
                                    <table class="fi-mia-cz-table fi-mia-sample-table">
                                        <thead>
                                            <tr>
                                                <th>Concepto</th>
                                                <th>Estado</th>
                                                <th class="is-num">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Servicio Cloud Pro</td>
                                                <td><x-filament::badge color="success"
                                                        size="xs">Activo</x-filament::badge></td>
                                                <td class="is-num">$120.00</td>
                                            </tr>
                                            <tr>
                                                <td>Mantenimiento Base</td>
                                                <td><x-filament::badge color="warning"
                                                        size="xs">Revisión</x-filament::badge></td>
                                                <td class="is-num">$45.50</td>
                                            </tr>
                                            <tr>
                                                <td>Almacenamiento NVMe</td>
                                                <td><x-filament::badge color="gray"
                                                        size="xs">Listo</x-filament::badge></td>
                                                <td class="is-num">$89.00</td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2">Total</td>
                                                <td class="is-num" style="color: var(--primary-600);">$254.50</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <p class="fi-mia-cz-note">Refleja el cebrado y los separadores.</p>
                            </div>

                            {{-- Muestra de Infolist --}}
                            <div>
                                <div class="fi-mia-cz-label">
                                    <x-filament::icon icon="heroicon-m-identification" />
                                    Muestra de Infolist
                                </div>

                                <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0.625rem;">
                                    <div class="fi-mia-infolist-entry" style="display: grid; row-gap: 0.25rem;">
                                        <div class="fi-mia-infolist-label">Responsable</div>
                                        <div class="fi-mia-infolist-value">Eduardo Palacios</div>
                                    </div>
                                    <div class="fi-mia-infolist-entry" style="display: grid; row-gap: 0.25rem;">
                                        <div class="fi-mia-infolist-label">Departamento</div>
                                        <div class="fi-mia-infolist-value">Tecnología &amp; Diseño</div>
                                    </div>
                                    <div class="fi-mia-infolist-entry" style="grid-column: span 2 / span 2; display: grid; row-gap: 0.25rem;">
                                        <div class="fi-mia-infolist-label">Observaciones</div>
                                        <div class="fi-mia-infolist-placeholder">Sin comentarios registrados</div>
                                    </div>
                                </div>
                                <p class="fi-mia-cz-note">Previsualización en vivo de los 5 estilos de Infolist.</p>
                            </div>

                            {{-- Muestra de Notificaciones y Alertas --}}
                            <div>
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .5rem;">
                                    <div class="fi-mia-cz-label" style="margin-bottom: 0;">
                                        <x-filament::icon icon="heroicon-m-bell-alert" />
                                        Notificaciones y Alertas
                                    </div>
                                    <button type="button" wire:click="sendTestNotification"
                                        style="font-size: .6875rem; font-weight: 600; color: var(--primary-600); background: color-mix(in oklab, var(--primary-500) 10%, transparent); padding: .25rem .625rem; border-radius: 9999px; cursor: pointer;">
                                        Probar toast
                                    </button>
                                </div>

                                <div style="display: flex; flex-direction: column; gap: .625rem;">
                                    <div class="fi-mia-sample-notif" data-status="success"
                                        style="display: flex; align-items: flex-start; gap: .75rem; padding: .75rem .875rem; position: relative; overflow: hidden;">
                                        <span class="fi-mia-sample-icon" style="color: var(--success-600); flex-shrink: 0;">
                                            <x-filament::icon icon="heroicon-o-check-circle" class="w-5 h-5" />
                                        </span>
                                        <div style="min-width: 0; flex: 1;">
                                            <div style="font-size: .8125rem; font-weight: 600; line-height: 1.25;">Cambios guardados</div>
                                            <div class="fi-mia-sample-notif-body" style="font-size: .75rem; opacity: .82; margin-top: .15rem;">Tu panel se actualizó correctamente.</div>
                                        </div>
                                    </div>

                                    <div class="fi-mia-sample-callout" data-status="warning"
                                        style="display: flex; align-items: flex-start; gap: .75rem; padding: .75rem .875rem; position: relative; overflow: hidden;">
                                        <span class="fi-mia-sample-icon" style="color: var(--warning-600); flex-shrink: 0;">
                                            <x-filament::icon icon="heroicon-o-exclamation-triangle" class="w-5 h-5" />
                                        </span>
                                        <div style="min-width: 0; flex: 1;">
                                            <div style="font-size: .8125rem; font-weight: 600; line-height: 1.25;">Alerta de revisión</div>
                                            <div class="fi-mia-sample-notif-body" style="font-size: .75rem; opacity: .82; margin-top: .15rem;">Verifica los datos antes de publicar.</div>
                                        </div>
                                    </div>
                                </div>
                                <p class="fi-mia-cz-note">Previsualización en vivo de los 5 presets.</p>
                            </div>

                            @if (\EduardoGP321\FilamentMia\Pages\ThemeCustomizer::hasPublishedErrors())
                                @php
                                    $previewIcons = [
                                        'heroicon-o-magnifying-glass',
                                        'heroicon-o-shield-exclamation',
                                        'heroicon-o-lock-closed',
                                        'heroicon-o-clock',
                                        'heroicon-o-exclamation-triangle',
                                        'heroicon-o-server-stack',
                                        'heroicon-o-x-circle',
                                        'heroicon-o-no-symbol',
                                        'heroicon-o-arrow-path',
                                        'heroicon-o-information-circle',
                                        'heroicon-o-question-mark-circle',
                                        'heroicon-o-bolt',
                                        'heroicon-o-bug-ant',
                                    ];
                                @endphp
                                {{-- Muestra de Pantalla de Error --}}
                                <div
                                    style="margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--mia-hairline);">
                                    <div class="fi-mia-cz-label"
                                        style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <x-filament::icon icon="heroicon-m-exclamation-triangle" />
                                            <span>Muestra de Pantalla de Error</span>
                                        </div>
                                        <span class="fi-badge fi-color-primary"
                                            style="font-size: 0.7rem; font-weight: 700; padding: 0.15rem 0.5rem; border-radius: 9999px; background: color-mix(in oklab, var(--primary-500) 15%, transparent); color: var(--primary-700);"
                                            x-text="'Error ' + ($wire.data.error_selected_code || '404')"></span>
                                    </div>

                                    <div class="fi-mia-error-preview-canvas"
                                         x-data="{ get err() { return $wire.data.error_pages?.[String($wire.data.error_selected_code || '404')] || {}; } }"
                                         :style="err.color ? ('--err-custom-color: ' + err.color + ';') : ''">
                                        <div class="fi-mia-error-preview-card">
                                            {{-- Halo / Marca circular con icono dinámico y contraste automático en modo noche --}}
                                            <div class="fi-mia-preview-error-mark">
                                                @foreach ($previewIcons as $pIcon)
                                                    <div x-show="(err.icon || 'heroicon-o-magnifying-glass') === '{{ $pIcon }}'"
                                                        style="display: flex; align-items: center; justify-content: center;">
                                                        <x-filament::icon :icon="$pIcon" />
                                                    </div>
                                                @endforeach
                                            </div>

                                            {{-- Código HTTP --}}
                                            <template x-if="err.show_code !== false">
                                                <p style="margin: 0 0 0.45rem 0; font-size: 0.6875rem; font-weight: 600; letter-spacing: 0.14em; text-transform: uppercase; font-variant-numeric: tabular-nums; color: var(--err-color, var(--gray-500));"
                                                    x-text="$wire.data.error_selected_code || '404'"></p>
                                            </template>

                                            {{-- Título / Heading con fuente del tema --}}
                                            <h3 style="margin: 0; font-family: var(--mia-heading-font, var(--font-serif, Georgia, serif)); font-size: 1.35rem; font-weight: var(--mia-heading-weight, 500); letter-spacing: -0.011em; line-height: 1.18; color: var(--gray-900);"
                                                class="dark:text-white"
                                                x-text="err.heading || 'No hay nada en esta dirección'"></h3>

                                            {{-- Descripción / Body --}}
                                            <p style="margin: 0.65rem auto 0; max-width: 17rem; font-size: 0.8125rem; line-height: 1.5; color: var(--gray-600);"
                                                class="dark:text-gray-300"
                                                x-text="err.body || 'La página que buscas no existe o ha sido movida a otra ubicación.'">
                                            </p>

                                            {{-- Línea de separación (Hairline rule) --}}
                                            <hr
                                                style="width: 2.75rem; height: 1px; margin: 1.25rem auto; border: 0; background-color: color-mix(in oklab, var(--err-color, var(--primary-500)) 35%, transparent);">

                                            {{-- Botón de acción con estilo idéntico a la página de error --}}
                                            <div style="display: flex; justify-content: center;">
                                                <span
                                                    style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.55rem 1.25rem; font-size: 0.8125rem; font-weight: 500; border-radius: var(--mia-radius-lg, 0.625rem); color: #ffffff; background-color: var(--primary-600); box-shadow: var(--mia-shadow-sm); cursor: default;"
                                                    x-text="err.button_text || 'Regresar al inicio'"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="fi-mia-cz-note" style="margin-top: 0.4rem;">Vista previa de alta
                                        fidelidad para <code>resource_path('views/errors')</code>.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="fi-mia-cz-foot">
                        {{ $this->resetAction }}
                        {{ $this->saveAction }}
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-filament-panels::page>
