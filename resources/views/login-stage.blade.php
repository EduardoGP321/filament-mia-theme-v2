{{--
    Injected at `SIMPLE_LAYOUT_START`, so it lands inside `.fi-simple-layout`
    and immediately before the container holding the form.

    The element is always emitted, because the data attribute it carries is
    what selects a composition in the compiled stylesheet.
--}}
@php
    use JohnRivera7\FilamentMia\Enums\LoginLayout;

    /** @var LoginLayout $layout */
    $hasStage = $layout->hasStage();
    $brandOnStage = $layout->movesBrandToStage();
    $bgType = $bgType ?? 'gradient';
    $bgImage = $bgImage ?? null;
    $bgOpacity = $bgOpacity ?? 0.85;
    $grain = $grain ?? true;
    $glassLevel = $glassLevel ?? ($cardGlass ?? false ? 'frosted' : 'none');
    $headerAlign = $headerAlign ?? 'center';
    $mobileBehavior = $mobileBehavior ?? 'stack';
    $showLogo = $showLogo ?? true;
@endphp

<div class="fi-mia-login" data-mia-login="{{ $layout->value }}">
    @if ($hasStage)
        <div
            class="fi-mia-login-stage"
            @if (! $brandOnStage)
                aria-hidden="true"
            @endif
        >
            <div class="fi-mia-login-stage-inner">
                @if ($brandOnStage && filled(filament()->getBrandLogo()))
                    <x-filament-panels::logo class="fi-mia-login-stage-logo" />
                @elseif ($brandOnStage)
                    <p class="fi-mia-login-stage-name">{{ filament()->getBrandName() }}</p>
                @endif

                @if (filled($tagline))
                    <p class="fi-mia-login-stage-tagline">{{ $tagline }}</p>
                @endif
            </div>
        </div>
    @endif
</div>

<style>
    /* Asegurar que el contenedor del marcador no altere la estructura de Grid / Flex */
    .fi-mia-login {
        display: contents !important;
    }

    {{-- Fondo Atmosférico --}}
    @if ($bgType === 'solid')
        .fi-simple-layout {
            background-image: {{ $grain ? 'var(--mia-grain)' : 'none' }} !important;
            background-color: var(--mia-canvas) !important;
        }
    @elseif ($bgType === 'mesh')
        .fi-simple-layout {
            background-image:
                {{ $grain ? 'var(--mia-grain),' : '' }}
                radial-gradient(at 10% 20%, color-mix(in oklab, var(--primary-400) 35%, transparent) 0px, transparent 50%),
                radial-gradient(at 90% 15%, color-mix(in oklab, var(--secondary-400) 40%, transparent) 0px, transparent 50%),
                radial-gradient(at 30% 85%, color-mix(in oklab, var(--primary-300) 30%, transparent) 0px, transparent 50%),
                radial-gradient(at 80% 80%, color-mix(in oklab, var(--secondary-300) 35%, transparent) 0px, transparent 50%),
                linear-gradient(135deg, var(--mia-canvas) 0%, color-mix(in oklab, var(--primary-100) 40%, var(--mia-canvas)) 100%) !important;
        }
        .dark .fi-simple-layout {
            background-image:
                {{ $grain ? 'var(--mia-grain),' : '' }}
                radial-gradient(at 10% 20%, color-mix(in oklab, var(--primary-600) 25%, transparent) 0px, transparent 50%),
                radial-gradient(at 90% 15%, color-mix(in oklab, var(--secondary-600) 25%, transparent) 0px, transparent 50%),
                radial-gradient(at 30% 85%, color-mix(in oklab, var(--primary-700) 20%, transparent) 0px, transparent 50%),
                radial-gradient(at 80% 80%, color-mix(in oklab, var(--secondary-700) 25%, transparent) 0px, transparent 50%),
                linear-gradient(135deg, var(--mia-canvas) 0%, color-mix(in oklab, var(--primary-950) 50%, var(--mia-canvas)) 100%) !important;
        }
    @elseif ($bgType === 'image' && filled($bgImage))
        .fi-simple-layout {
            background-image:
                linear-gradient(
                    rgba(15, 18, 25, {{ $bgOpacity }}),
                    rgba(15, 18, 25, {{ $bgOpacity }})
                ),
                url('{{ $bgImage }}') !important;
            background-size: cover !important;
            background-position: center !important;
            background-attachment: fixed !important;
        }
    @elseif ($bgType === 'gradient')
        .fi-simple-layout {
            background-image:
                {{ $grain ? 'var(--mia-grain),' : '' }}
                radial-gradient(60% 50% at 22% 18%, color-mix(in oklab, var(--primary-200) 46%, transparent) 0%, transparent 68%),
                radial-gradient(55% 45% at 82% 82%, color-mix(in oklab, var(--secondary-200) 40%, transparent) 0%, transparent 70%) !important;
        }
        .dark .fi-simple-layout {
            background-image:
                {{ $grain ? 'var(--mia-grain),' : '' }}
                radial-gradient(60% 50% at 22% 18%, color-mix(in oklab, var(--primary-500) 15%, transparent) 0%, transparent 68%),
                radial-gradient(55% 45% at 82% 82%, color-mix(in oklab, var(--secondary-500) 12%, transparent) 0%, transparent 70%) !important;
        }
    @elseif (! $grain)
        .fi-body, .fi-simple-layout {
            --mia-grain: none !important;
        }
    @endif

    {{-- Efectos de Glassmorphism --}}
    @if ($glassLevel === 'soft' || $glassLevel === 'subtle')
        .fi-simple-main {
            background-color: color-mix(in oklab, var(--mia-surface, #fff) 85%, transparent) !important;
            backdrop-filter: blur(8px) !important;
            -webkit-backdrop-filter: blur(8px) !important;
            border: 1px solid color-mix(in oklab, white 25%, transparent) !important;
        }
        .dark .fi-simple-main {
            border-color: color-mix(in oklab, white 10%, var(--mia-hairline)) !important;
        }
    @elseif ($glassLevel === 'medium')
        .fi-simple-main {
            background-color: color-mix(in oklab, var(--mia-surface, #fff) 70%, transparent) !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
            border: 1px solid color-mix(in oklab, white 30%, transparent) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25), var(--mia-shadow-lg) !important;
        }
        .dark .fi-simple-main {
            border-color: color-mix(in oklab, white 12%, var(--mia-hairline)) !important;
        }
    @elseif ($glassLevel === 'frosted')
        .fi-simple-main {
            background-color: color-mix(in oklab, var(--mia-surface, #fff) 55%, transparent) !important;
            backdrop-filter: blur(24px) saturate(180%) !important;
            -webkit-backdrop-filter: blur(24px) saturate(180%) !important;
            border: 1px solid color-mix(in oklab, white 40%, transparent) !important;
            box-shadow: inset 0 1px 1px 0 rgba(255, 255, 255, 0.45), var(--mia-shadow-xl) !important;
        }
        .dark .fi-simple-main {
            border-color: color-mix(in oklab, white 15%, var(--mia-hairline)) !important;
        }
    @elseif ($glassLevel === 'deep')
        .fi-simple-main {
            background-color: color-mix(in oklab, var(--mia-surface, #fff) 38%, transparent) !important;
            backdrop-filter: blur(40px) saturate(200%) !important;
            -webkit-backdrop-filter: blur(40px) saturate(200%) !important;
            border: 1px solid color-mix(in oklab, white 50%, transparent) !important;
            box-shadow: inset 0 1px 2px 0 rgba(255, 255, 255, 0.6), 0 25px 50px -12px rgba(0, 0, 0, 0.35) !important;
        }
        .dark .fi-simple-main {
            border-color: color-mix(in oklab, white 18%, var(--mia-hairline)) !important;
        }
    @endif

    {{-- Alineación de Cabecera del Formulario --}}
    @if ($headerAlign === 'left')
        .fi-simple-header {
            align-items: flex-start !important;
            text-align: left !important;
        }
        .fi-simple-header-heading, .fi-simple-header-subheading {
            text-align: left !important;
        }
        .fi-simple-header::after {
            margin-inline: 0 auto !important;
        }
    @elseif ($headerAlign === 'right')
        .fi-simple-header {
            align-items: flex-end !important;
            text-align: right !important;
        }
        .fi-simple-header-heading, .fi-simple-header-subheading {
            text-align: right !important;
        }
        .fi-simple-header::after {
            margin-inline: auto 0 !important;
        }
    @endif

    {{-- Visibilidad del Logotipo --}}
    @if (! $showLogo)
        .fi-simple-header .fi-logo,
        .fi-mia-login-stage-logo {
            display: none !important;
        }
    @endif

    {{-- Cuando la marca va en el Stage (Split / Showcase), ocultamos el logo duplicado sobre el formulario --}}
    @if ($brandOnStage)
        .fi-simple-header .fi-logo {
            display: none !important;
        }
    @endif

    {{-- Composición: Showcase --}}
    @if ($layout->value === 'showcase')
        @media (min-width: 1024px) {
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='showcase']) {
                display: grid !important;
                grid-template-columns: minmax(360px, 1.15fr) minmax(340px, 0.85fr) !important;
                min-height: 100vh !important;
                padding: 0 !important;
                align-items: stretch !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='showcase']) .fi-mia-login-stage {
                display: flex !important;
                flex-direction: column !important;
                justify-content: space-between !important;
                padding: clamp(2.5rem, 5vw, 5rem) !important;
                background-image: var(--mia-stage) !important;
                position: relative;
                overflow: hidden;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='showcase']) .fi-simple-main-ctn {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                padding: clamp(2rem, 4vw, 4rem) !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='showcase']) .fi-simple-main {
                width: 100% !important;
                max-width: 28rem !important;
            }
        }
    @endif

    {{-- Composición: Split --}}
    @if ($layout->value === 'split')
        @media (min-width: 1024px) {
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='split']) {
                display: grid !important;
                grid-template-columns: minmax(360px, 1fr) minmax(360px, 1fr) !important;
                min-height: 100vh !important;
                padding: 0 !important;
                align-items: stretch !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='split']) .fi-mia-login-stage {
                display: flex !important;
                flex-direction: column !important;
                justify-content: center !important;
                background-image: var(--mia-stage) !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='split']) .fi-simple-main-ctn {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                padding: clamp(2rem, 4vw, 4rem) !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='split']) .fi-simple-main {
                background: transparent !important;
                border: 0 !important;
                box-shadow: none !important;
                max-width: 26rem !important;
            }
        }
    @endif

    {{-- Composición: Bleed --}}
    @if ($layout->value === 'bleed')
        @media (min-width: 1024px) {
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='bleed']) .fi-simple-main {
                max-width: 52rem !important;
                padding: clamp(2.5rem, 4vw, 3.5rem) !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='bleed']) .fi-simple-page-content {
                display: grid !important;
                grid-template-columns: minmax(0, 0.85fr) minmax(0, 1.15fr) !important;
                column-gap: clamp(2rem, 4vw, 3.5rem) !important;
                align-items: center !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='bleed']) .fi-simple-header {
                align-items: flex-start !important;
                text-align: left !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='bleed']) .fi-simple-header-heading,
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='bleed']) .fi-simple-header-subheading {
                text-align: left !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='bleed']) .fi-simple-header::after {
                margin-inline: 0 auto !important;
            }
            .fi-simple-layout:has(.fi-mia-login[data-mia-login='bleed']) .fi-simple-page-content > :not(.fi-simple-header) {
                padding-inline-start: clamp(2rem, 4vw, 3.5rem) !important;
                border-inline-start: 1px solid var(--mia-hairline) !important;
            }
        }
    @endif

    {{-- Composición: Portal --}}
    @if ($layout->value === 'portal')
        .fi-simple-layout:has(.fi-mia-login[data-mia-login='portal']) .fi-simple-main {
            max-width: 25rem !important;
            background: transparent !important;
            border: 0 !important;
            box-shadow: none !important;
        }
        .fi-simple-layout:has(.fi-mia-login[data-mia-login='portal']) .fi-logo {
            background: var(--mia-surface, #fff);
            padding: 0.75rem 1.25rem;
            border-radius: var(--mia-radius-xl, 1rem);
            border: 1px solid var(--mia-hairline, rgba(0,0,0,0.1));
            box-shadow: var(--mia-shadow-md);
            margin-inline: auto;
            width: fit-content;
        }
        .dark .fi-simple-layout:has(.fi-mia-login[data-mia-login='portal']) .fi-logo {
            background: var(--gray-900, #111827);
            border-color: var(--mia-hairline, rgba(255,255,255,0.1));
        }
    @endif

    {{-- Comportamientos Móviles --}}
    @if ($mobileBehavior === 'hide_stage')
        @media (max-width: 1023px) {
            .fi-mia-login-stage {
                display: none !important;
            }
        }
    @elseif ($mobileBehavior === 'full_card' || $mobileBehavior === 'full_width')
        @media (max-width: 767px) {
            .fi-simple-main {
                max-width: 100% !important;
                border-radius: 0 !important;
                border-inline: 0 !important;
                box-shadow: none !important;
                margin-inline: 0 !important;
            }
            .fi-simple-layout {
                padding: 0 !important;
            }
        }
    @elseif ($mobileBehavior === 'stack')
        @media (max-width: 1023px) {
            .fi-simple-layout {
                display: flex !important;
                flex-direction: column !important;
            }
            .fi-mia-login-stage {
                width: 100% !important;
                min-height: auto !important;
                padding: 2rem 1.5rem !important;
            }
            .fi-mia-login-stage-inner {
                min-height: auto !important;
                padding: 0 !important;
            }
        }
    @endif
</style>

{{-- Sincronización de Textos (Título y Mensaje/Tagline) respetando personalizaciones del usuario --}}
<script>
    (function () {
        const applyCustomTexts = () => {
            const customHeading = @js($heading);
            const customTagline = @js($tagline);
            const hasStage = @js($hasStage);

            if (customHeading && customHeading.trim() !== '') {
                const headingEl = document.querySelector('.fi-simple-header-heading');
                if (headingEl) {
                    headingEl.textContent = customHeading;
                }
            }

            if (customTagline && customTagline.trim() !== '' && !hasStage) {
                let subheadingEl = document.querySelector('.fi-simple-header-subheading');
                if (!subheadingEl) {
                    const headingEl = document.querySelector('.fi-simple-header-heading');
                    if (headingEl) {
                        subheadingEl = document.createElement('p');
                        subheadingEl.className = 'fi-simple-header-subheading';
                        headingEl.insertAdjacentElement('afterend', subheadingEl);
                    }
                }
                if (subheadingEl) {
                    subheadingEl.textContent = customTagline;
                }
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', applyCustomTexts);
        } else {
            applyCustomTexts();
        }

        document.addEventListener('livewire:navigated', applyCustomTexts);
    })();
</script>

