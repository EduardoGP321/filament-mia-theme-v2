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
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</x-filament-panels::page>
