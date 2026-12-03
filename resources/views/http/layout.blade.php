{{--
    The shared shell for every page the theme draws with no panel around it:
    the four error pages and the maintenance page.

    Self-contained on purpose. The stylesheet is inlined rather than linked,
    because the compiled theme reads colour properties that only a Filament
    panel render emits, and because the maintenance page is served out of
    `storage/framework/maintenance.php` before the framework — and therefore
    the asset URL helper — exists. See `Support\StandaloneSheet`.

    Always addressed as `filament-mia::http.layout`, never as `http.layout`.
    The error views are reachable through Laravel's `errors::` namespace, whose
    hint paths an application can add to, so an unnamespaced include here could
    be answered by a file the application published rather than by this one.

    Expected data:

      code       Status code, or null to omit the eyebrow line entirely.
      title      Document title.
      heading    The one line that says what happened.
      body       A sentence or two on what to do about it.
      actions    Ordered list of ['label' => …, 'url' => …, 'primary' => bool].
      reference  An opaque identifier for whoever reads the logs, or null.
      refresh    Seconds until the page reloads itself, or null.
--}}
@php
    use EduardoGP321\FilamentMia\Support\StandaloneSheet;
    use EduardoGP321\FilamentMia\MiaTheme;
    use EduardoGP321\FilamentMia\Settings\ThemeSettings;

    $settings = StandaloneSheet::resolveSettings();
    $sheet = new StandaloneSheet($settings);

    $code ??= null;
    $actions ??= [];
    $reference ??= null;
    $refresh ??= null;

    $errorConfig = null;
    if ($code !== null) {
        $errorConfig = $settings->errorPages[(string) $code] ?? null;
        if (! $errorConfig) {
            try {
                $errorConfig = MiaTheme::get()->getErrorSettings((string) $code);
            } catch (\Throwable) {
                // Theme may not be initialized in console or isolated exception contexts
            }
        }
    }

    if ($errorConfig) {
        if (! empty($errorConfig['heading'])) {
            $heading = $errorConfig['heading'];
        }
        if (! empty($errorConfig['body'])) {
            $body = $errorConfig['body'];
        }
        if (isset($errorConfig['show_code']) && ! $errorConfig['show_code']) {
            $code = null;
        }
        if (! empty($errorConfig['button_text']) && count($actions) > 0) {
            $actions[0]['label'] = $errorConfig['button_text'];
        }
    }

    $direction = __('filament-panels::layout.direction');
    $direction = in_array($direction, ['ltr', 'rtl'], true) ? $direction : 'ltr';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{--
            These pages are dead ends by definition: a missing address, a
            refused one, or an application that is not answering. None of them
            should be indexed or cached as if they were the real thing.
        --}}
        <meta name="robots" content="noindex, nofollow">

        @if ($refresh !== null)
            <meta http-equiv="refresh" content="{{ $refresh }}">
        @endif

        <title>{{ $title }}</title>

        {{--
            Before the stylesheet, so the mode is decided before the first
            paint and the card cannot flash light on its way to dark. The
            stylesheet resolves `prefers-color-scheme` by itself, so this only
            ever refines the answer.
        --}}
        <script>{!! $sheet->schemeScript() !!}</script>

        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link rel="stylesheet" href="{{ $sheet->fontUrl() }}">

        <style>
            {!! $sheet->css() !!}

            :root {
                --err-custom-color: {{ $errorConfig['color'] ?? 'var(--primary-600)' }};
                --err-color: var(--err-custom-color);
                --err-halo-bg: color-mix(in oklab, var(--err-custom-color) 16%, transparent);
                --err-halo-border: color-mix(in oklab, var(--err-custom-color) 35%, transparent);
                --err-halo-glow: color-mix(in oklab, var(--err-custom-color) 20%, transparent);
            }

            /* Modo noche automático: aclara e ilumina el acento para garantizar alto contraste */
            [data-mia-scheme='dark'],
            .dark {
                --err-color: color-mix(in oklab, var(--err-custom-color) 50%, white) !important;
                --err-halo-bg: color-mix(in oklab, var(--err-custom-color) 26%, transparent) !important;
                --err-halo-border: color-mix(in oklab, var(--err-custom-color) 50%, white) !important;
                --err-halo-glow: color-mix(in oklab, var(--err-custom-color) 35%, white) !important;
            }

            @media (prefers-color-scheme: dark) {
                :root:not([data-mia-scheme='light']) {
                    --err-color: color-mix(in oklab, var(--err-custom-color) 50%, white) !important;
                    --err-halo-bg: color-mix(in oklab, var(--err-custom-color) 26%, transparent) !important;
                    --err-halo-border: color-mix(in oklab, var(--err-custom-color) 50%, white) !important;
                    --err-halo-glow: color-mix(in oklab, var(--err-custom-color) 35%, white) !important;
                }
            }

            .mia-standalone-mark--custom {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                background: var(--err-halo-bg) !important;
                border: 1.5px solid var(--err-halo-border) !important;
                box-shadow: 0 0 24px var(--err-halo-glow) !important;
                color: var(--err-color) !important;
                transition: all 0.2s ease !important;
            }

            .mia-standalone-mark--custom::after {
                display: none !important;
            }

            .mia-standalone-mark--custom svg,
            .mia-standalone-mark--custom .fi-icon {
                width: 2.75rem !important;
                height: 2.75rem !important;
                stroke: currentColor !important;
                stroke-width: 1.75 !important;
            }
        </style>
    </head>

    <body class="mia-standalone">
        <main class="mia-standalone-card">
            @if (! empty($errorConfig['icon']))
                <div class="mia-standalone-mark mia-standalone-mark--custom" aria-hidden="true">
                    <x-filament::icon :icon="$errorConfig['icon']" />
                </div>
            @else
                {{-- Decorative: the words below already say what happened. --}}
                <div class="mia-standalone-mark" aria-hidden="true"></div>
            @endif

            @if (filled($code))
                <p class="mia-standalone-code" style="color: var(--err-color);">{{ $code }}</p>
            @endif

            <h1 class="mia-standalone-heading">{{ $heading }}</h1>

            <p class="mia-standalone-body">{{ $body }}</p>

            @if ($actions !== [])
                <hr class="mia-standalone-rule" style="background-color: color-mix(in oklab, var(--err-color) 35%, transparent);">

                <div class="mia-standalone-actions">
                    @foreach ($actions as $action)
                        <a
                            href="{{ $action['url'] }}"
                            class="{{ ($action['primary'] ?? false) ? 'mia-standalone-button' : 'mia-standalone-link' }}"
                        >{{ $action['label'] }}</a>
                    @endforeach
                </div>
            @endif

            @if (filled($reference))
                <p class="mia-standalone-reference">{{ $reference }}</p>
            @endif
        </main>
    </body>
</html>
