<div align="center">

# Mía Theme v2

### A warm, editorial design system for Filament PHP v5+

A bespoke, editorial theme that gives Filament panels a calm, tactile and publication-grade identity — over warm cream surfaces, refined typography pairings, organic shadows and an in-panel live customizer, shipped pre-compiled with zero build steps.

[![Status](https://img.shields.io/badge/status-v1.0.0%20%C2%B7%20active-D9A14E?style=flat-square&labelColor=3C3227)](#overview)
[![License](https://img.shields.io/badge/license-MIT-D9A14E?style=flat-square&labelColor=3C3227)](LICENSE.md)
[![PHP](https://img.shields.io/badge/PHP-8.2%20%E2%80%93%208.4-777BB4?style=flat-square&labelColor=3C3227)](https://www.php.net)
[![Laravel](https://img.shields.io/badge/Laravel-11%20%C2%B7%2012%20%C2%B7%2013-FF2D20?style=flat-square&labelColor=3C3227)](https://laravel.com)
[![Filament](https://img.shields.io/badge/Filament-v5.7%2B-F59E0B?style=flat-square&labelColor=3C3227)](https://filamentphp.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-v4.3-06B6D4?style=flat-square&labelColor=3C3227)](https://tailwindcss.com)
[![Languages](https://img.shields.io/badge/languages-en%20%C2%B7%20es-8B9FB0?style=flat-square&labelColor=3C3227)](#languages)

</div>

---

## Overview

**Mía** is not a simple color swap. Rather than merely feeding an accent color into default variables, every surface has been carefully styled by hand:

- **Warm Editorial Aesthetic:** Cream-tinted canvases, balanced type scale with serif headings (`Cormorant Garamond`) and humanist sans (`Jost`).
- **Harmonious Dark Mode:** Deep espresso and umber tones rather than cold generic slate greys, preserving brand temperature across both color schemes.
- **In-Panel Live Customizer:** An interactive appearance page allowing administrators to tweak palettes, fonts, border treatments and shadows on the fly.
- **Built-in Error & Maintenance Pages:** Handled out-of-the-box (403, 404, 419, 500) matching your panel's exact typography and palette.
- **Modular Public Page Builder:** Optional database-backed block builder to publish branded public landing pages right from your panel.
- **Multi-language Support:** Shipped with English and Spanish translations and a seamless runtime locale switcher.
- **No Node/Vite Build Step Required:** Ships fully compiled. Just install via Composer and register the plugin.

---

## Requirements

- **PHP:** `^8.2`, `^8.3` or `^8.4`
- **Laravel:** `^11.0`, `^12.0` or `^13.0`
- **Filament:** `^5.7`

---

## Installation

Install the package via Composer:

```bash
composer require eduardogp321/filament-mia-theme-v2
```

Publish the configuration file (optional, but recommended):

```bash
php artisan vendor:publish --tag="filament-mia-config"
```

Publish the pre-compiled theme stylesheet into your `public/` directory:

```bash
php artisan filament:upgrade
```

---

## Quick Start

Register the plugin in your Filament Panel Provider (usually `app/Providers/Filament/AdminPanelProvider.php`):

```php
namespace App\Providers\Filament;

use EduardoGP321\FilamentMia\MiaTheme;
use Filament\Panel;
use Filament\PanelProvider;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->plugin(
                MiaTheme::make()
            );
    }
}
```

That's it! Your panel now uses Mía's editorial design system and typography.

---

## Features & Configuration

You can configure Mía fluently on the plugin instance or centrally in `config/filament-mia.php`.

### Fluent Configuration Options

```php
use EduardoGP321\FilamentMia\Enums\Density;
use EduardoGP321\FilamentMia\Enums\Roundness;
use EduardoGP321\FilamentMia\MiaTheme;

MiaTheme::make()
    // Brand & Status Colors
    ->accentColor('#D9A14E')
    ->secondaryColor('#E4A987')
    ->neutralColor('#1F1B16') // Custom neutral ramp or null for default warm ramp
    ->statusColors(
        danger: '#C1614F',
        info: '#8B9FB0',
        success: '#8A9A6B',
        warning: '#D9A441',
    )

    // Typography
    ->sansFont('Jost')
    ->serifFont('Cormorant Garamond')
    ->serifHeadings(true)

    // Geometry & Layout
    ->roundness(Roundness::Soft) // None | Subtle | Soft | Rounded | Full
    ->density(Density::Comfortable) // Compact | Comfortable | Spacious
    ->elevation(1.0) // 0.0 (flat) upwards
    ->motion(true) // Micro-interactions and smooth transitions
    ->sidebarWidth('18rem')
    ->sidebarStyle('transparent') // transparent | solid
    ->topbarStyle('glass') // glass | solid
    ->tableStriped(false)
    ->cardBorderStyle('hairline') // hairline | frameless

    // Features
    ->customizer(true) // Enable live appearance editor
    ->pageBuilder(false) // Enable public block page builder
```

---

## Live Appearance Customizer

Mía includes an optional in-panel customizer where authorized users can modify the theme's colors, typography and layout in real-time with an instant preview.

### Enabling the Customizer

```php
MiaTheme::make()
    ->customizer()
    // Restrict access to administrators
    ->customizerAuthorization(fn (): bool => auth()->user()?->can('manage-theme') ?? true)
    // Customise navigation item
    ->customizerNavigation(
        group: 'Settings',
        sort: 10,
        icon: 'heroicon-o-paint-brush'
    );
```

When changes are saved, they are persisted locally and applied dynamically across the panel without modifying code files.

---

## Public Page Builder

Mía includes a modular block page builder for public landing pages. When enabled, it lets you compose pages from structured components (features, navigation bars, content sections) styled in the theme.

### Enabling Page Builder

1. Publish the migration and migrate:
```bash
php artisan vendor:publish --tag="filament-mia-migrations"
php artisan migrate
```

2. Enable in your panel:
```php
MiaTheme::make()
    ->pageBuilder(true, path: '/')
    ->pageBuilderAuthorization(fn (): bool => auth()->user()?->can('manage-pages') ?? true);
```

---

## Branded Error & Maintenance Pages

Mía includes themed HTTP error pages for:
- `403 Forbidden`
- `404 Not Found`
- `419 Session Expired`
- `500 Server Error`
- Maintenance Mode

These pages automatically match your panel's fonts, colors, and presets.

### Publishing Error Views

To customize the views and unlock the interactive UI customizer, publish the error views:

```bash
php artisan vendor:publish --tag="filament-mia-errors"
```

> [!NOTE]
> Once you run this command, a dedicated **"Pantallas de Error"** section will automatically appear inside the in-panel **Theme Customizer (Apariencia)**.

### Customizing Errors via UI (Theme Customizer)

When error views are published, authorized users can customize each error screen directly from the panel without modifying code:

- **Error Type Selector:** Switch between `404`, `403`, `419`, and `500`.
- **Title (Heading) & Body:** Custom copy for each error message.
- **Heroicon Selector:** Choose any default Filament Heroicon (e.g. magnifying glass, shield, bolt, lock, server, etc.).
- **Accent & Halo Color:** Custom status color for the circular icon glow.
- **Action Button Label:** Custom label for the return button (always returns safely to the panel or homepage).
- **Toggle HTTP Code:** Choose whether to display or hide the numeric HTTP status code.
- **Live High-Fidelity Preview:** Instant reactive preview with textured canvas, backdrop blur, matching fonts, and live icon switching.

---

## Locales & Translations

Mía ships with full translations in English and Spanish. You can enable the language switcher in the panel:

```php
MiaTheme::make()
    ->localeSwitcher(['en', 'es']);
```

---

## Publishing Assets & Stubs

You can publish any part of the package to customize it further:

```bash
# Config
php artisan vendor:publish --tag="filament-mia-config"

# Translations
php artisan vendor:publish --tag="filament-mia-translations"

# Views
php artisan vendor:publish --tag="filament-mia-views"

# Error templates
php artisan vendor:publish --tag="filament-mia-errors"

# Page builder migrations
php artisan vendor:publish --tag="filament-mia-migrations"
```

---

## Upgrading

Whenever you update the package version via Composer, run:

```bash
php artisan filament:upgrade
php artisan optimize:clear
```

This ensures the published CSS file in `public/css/eduardogp321/filament-mia-theme-v2/` is up-to-date with your installation.

---

## License

This package is open-source software licensed under the [MIT license](LICENSE.md).
