<?php

namespace EduardoGP321\FilamentMia\Settings;

/**
 * Named starting points for the customiser.
 *
 * Each preset is a complete set of design decisions — palette, pairing, shape,
 * density, depth and sign-in composition — rather than a colour swap, because
 * those choices depend on each other: a high-contrast serif wants more air
 * around it, a flat interface needs firmer borders to keep its edges, and a
 * palette this warm carries a brand stage better than a pale one does.
 * Applying a preset fills the form; nothing is saved until the form is.
 *
 * All of them stay inside the theme's warm range. A preset is a variation on
 * Mía, not an escape from it; anything can still be overridden by hand
 * afterwards.
 */
class Presets
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'mia' => [
                'label' => 'Mía',
                'description' => 'Champagne, dusty rose and warm ivory with refined editorial typography.',
                'settings' => [
                    'accent_color' => '#B98B62',
                    'secondary_color' => '#D7AFA5',
                    'neutral_color' => '#645A52',
                    'danger_color' => '#C15C4D',
                    'warning_color' => '#D49B44',
                    'success_color' => '#7A9960',
                    'info_color' => '#7895A5',
                    'sans_font' => 'Jost',
                    'serif_font' => 'Cormorant Garamond',
                    'serif_headings' => true,
                    'roundness' => 'soft',
                    'density' => 'comfortable',
                    'elevation' => 1.0,
                    'motion' => true,
                    'table_striped' => false,
                    'card_border_style' => 'hairline',
                ],
            ],

            'atelier' => [
                'label' => 'Atelier',
                'description' => 'Terracotta, rust and sand with an artistic editorial character.',
                'settings' => [
                    'accent_color' => '#A9563F',
                    'secondary_color' => '#D29A7D',
                    'neutral_color' => '#5C4E48',
                    'danger_color' => '#B84534',
                    'warning_color' => '#D9822B',
                    'success_color' => '#638C58',
                    'info_color' => '#5C8299',
                    'sans_font' => 'Outfit',
                    'serif_font' => 'Fraunces',
                    'serif_headings' => true,
                    'roundness' => 'subtle',
                    'density' => 'comfortable',
                    'elevation' => 0.8,
                    'motion' => true,
                    'table_striped' => false,
                    'card_border_style' => 'hairline',
                ],
            ],

            'botanica' => [
                'label' => 'Botanica',
                'description' => 'Sage, olive and soft ivory inspired by botanical design.',
                'settings' => [
                    'accent_color' => '#71866B',
                    'secondary_color' => '#A4B49A',
                    'neutral_color' => '#4A544A',
                    'danger_color' => '#B34E44',
                    'warning_color' => '#C69736',
                    'success_color' => '#4E8C52',
                    'info_color' => '#4D8582',
                    'sans_font' => 'Figtree',
                    'serif_font' => 'EB Garamond',
                    'serif_headings' => true,
                    'roundness' => 'round',
                    'density' => 'spacious',
                    'elevation' => 1.2,
                    'motion' => true,
                    'table_striped' => false,
                    'card_border_style' => 'frameless',
                ],
            ],

            'papier' => [
                'label' => 'Papier',
                'description' => 'Stone, taupe and charcoal. A flat editorial interface.',
                'settings' => [
                    'accent_color' => '#71665A',
                    'secondary_color' => '#A99B8B',
                    'neutral_color' => '#4E4B47',
                    'danger_color' => '#9E3A33',
                    'warning_color' => '#B57C2A',
                    'success_color' => '#557855',
                    'info_color' => '#566E7C',
                    'sans_font' => 'Work Sans',
                    'serif_font' => 'Playfair Display',
                    'serif_headings' => true,
                    'roundness' => 'sharp',
                    'density' => 'compact',
                    'elevation' => 0.0,
                    'motion' => true,
                    'table_striped' => true,
                    'card_border_style' => 'frameless',
                ],
            ],

            'plain' => [
                'label' => 'Plain',
                'description' => 'Slate, cool gray and white for a clean modern interface.',
                'settings' => [
                    'accent_color' => '#64748B',
                    'secondary_color' => '#94A3B8',
                    'neutral_color' => '#475569',
                    'danger_color' => '#EF4444',
                    'warning_color' => '#F59E0B',
                    'success_color' => '#10B981',
                    'info_color' => '#3B82F6',
                    'sans_font' => 'Manrope',
                    'serif_font' => 'Newsreader',
                    'serif_headings' => false,
                    'roundness' => 'soft',
                    'density' => 'comfortable',
                    'elevation' => 1.0,
                    'motion' => true,
                    'table_striped' => true,
                    'card_border_style' => 'hairline',
                ],
            ],

            'midnight' => [
                'label' => 'Midnight',
                'description' => 'Navy, steel blue and ice for a refined corporate interface.',
                'settings' => [
                    'accent_color' => '#345B85',
                    'secondary_color' => '#7298BC',
                    'neutral_color' => '#334155',
                    'danger_color' => '#E11D48',
                    'warning_color' => '#D97706',
                    'success_color' => '#059669',
                    'info_color' => '#0284C7',
                    'sans_font' => 'Inter',
                    'serif_font' => 'DM Serif Display',
                    'serif_headings' => false,
                    'roundness' => 'subtle',
                    'density' => 'comfortable',
                    'elevation' => 1.0,
                    'motion' => true,
                    'table_striped' => true,
                    'card_border_style' => 'hairline',
                ],
            ],

            'evergreen' => [
                'label' => 'Evergreen',
                'description' => 'Deep forest green, emerald and mint with a natural character.',
                'settings' => [
                    'accent_color' => '#28745B',
                    'secondary_color' => '#69A58A',
                    'neutral_color' => '#2D4037',
                    'danger_color' => '#BE3B34',
                    'warning_color' => '#C98D2E',
                    'success_color' => '#15803D',
                    'info_color' => '#1E8077',
                    'sans_font' => 'DM Sans',
                    'serif_font' => 'Lora',
                    'serif_headings' => true,
                    'roundness' => 'soft',
                    'density' => 'comfortable',
                    'elevation' => 1.1,
                    'motion' => true,
                    'table_striped' => false,
                    'card_border_style' => 'hairline',
                ],
            ],

            'lavender' => [
                'label' => 'Lavender',
                'description' => 'Lavender, muted violet and lilac for a soft creative atmosphere.',
                'settings' => [
                    'accent_color' => '#8066A8',
                    'secondary_color' => '#B3A0CC',
                    'neutral_color' => '#50445C',
                    'danger_color' => '#B33966',
                    'warning_color' => '#C78138',
                    'success_color' => '#528F66',
                    'info_color' => '#6167AF',
                    'sans_font' => 'Plus Jakarta Sans',
                    'serif_font' => 'Cinzel',
                    'serif_headings' => true,
                    'roundness' => 'round',
                    'density' => 'spacious',
                    'elevation' => 1.2,
                    'motion' => true,
                    'table_striped' => false,
                    'card_border_style' => 'frameless',
                ],
            ],

            'bordeaux' => [
                'label' => 'Bordeaux',
                'description' => 'Wine, plum and dusty rose with a sophisticated editorial feel.',
                'settings' => [
                    'accent_color' => '#873E52',
                    'secondary_color' => '#B77D8A',
                    'neutral_color' => '#543D45',
                    'danger_color' => '#9F1D35',
                    'warning_color' => '#B86F28',
                    'success_color' => '#4A7C59',
                    'info_color' => '#655787',
                    'sans_font' => 'Urbanist',
                    'serif_font' => 'Bodoni Moda',
                    'serif_headings' => true,
                    'roundness' => 'subtle',
                    'density' => 'comfortable',
                    'elevation' => 1.0,
                    'motion' => true,
                    'table_striped' => false,
                    'card_border_style' => 'hairline',
                ],
            ],

            'lagoon' => [
                'label' => 'Lagoon',
                'description' => 'Ocean teal, turquoise and sea foam for a fresh modern interface.',
                'settings' => [
                    'accent_color' => '#167F83',
                    'secondary_color' => '#64B7B0',
                    'neutral_color' => '#2A464A',
                    'danger_color' => '#C2414C',
                    'warning_color' => '#D29124',
                    'success_color' => '#0D9488',
                    'info_color' => '#0891B2',
                    'sans_font' => 'Nunito Sans',
                    'serif_font' => 'Spectral',
                    'serif_headings' => false,
                    'roundness' => 'round',
                    'density' => 'comfortable',
                    'elevation' => 1.0,
                    'motion' => true,
                    'table_striped' => true,
                    'card_border_style' => 'frameless',
                ],
            ],

            'obsidian' => [
                'label' => 'Obsidian',
                'description' => 'Graphite, charcoal and silver for a sophisticated dark aesthetic.',
                'settings' => [
                    'accent_color' => '#AEB5BE',
                    'secondary_color' => '#777F89',
                    'neutral_color' => '#374151',
                    'danger_color' => '#F87171',
                    'warning_color' => '#FBBF24',
                    'success_color' => '#34D399',
                    'info_color' => '#60A5FA',
                    'sans_font' => 'Karla',
                    'serif_font' => 'Crimson Pro',
                    'serif_headings' => false,
                    'roundness' => 'subtle',
                    'density' => 'compact',
                    'elevation' => 0.5,
                    'motion' => true,
                    'table_striped' => true,
                    'card_border_style' => 'hairline',
                ],
            ],

            'cobalt' => [
                'label' => 'Cobalt',
                'description' => 'Electric blue, indigo and crisp white for a modern SaaS experience.',
                'settings' => [
                    'accent_color' => '#3659D9',
                    'secondary_color' => '#7189EE',
                    'neutral_color' => '#2A344D',
                    'danger_color' => '#E63946',
                    'warning_color' => '#FB8500',
                    'success_color' => '#2A9D8F',
                    'info_color' => '#4361EE',
                    'sans_font' => 'Space Grotesk',
                    'serif_font' => 'Manrope',
                    'serif_headings' => false,
                    'roundness' => 'soft',
                    'density' => 'comfortable',
                    'elevation' => 1.0,
                    'motion' => true,
                    'table_striped' => true,
                    'card_border_style' => 'frameless',
                ],
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return static::translated('label');
    }

    /**
     * @return array<string, string>
     */
    public static function descriptions(): array
    {
        return static::translated('description');
    }

    /**
     * A preset's name and description in the panel's language.
     *
     * The English text above is the fallback rather than the value: it is what
     * a preset added by an application carries, and what any locale without a
     * published translation falls back to.
     *
     * @return array<string, string>
     */
    protected static function translated(string $key): array
    {
        $translated = [];

        foreach (static::all() as $name => $preset) {
            $line = "filament-mia::customizer.presets.items.{$name}.{$key}";

            $translated[$name] = trans()->has($line)
                ? __($line)
                : $preset[$key];
        }

        return $translated;
    }

    /**
     * The settings a preset applies, or null if the name is not one.
     *
     * @return array<string, mixed>|null
     */
    public static function settings(string $name): ?array
    {
        return static::all()[$name]['settings'] ?? null;
    }

    /**
     * @return array<string>
     */
    public static function names(): array
    {
        return array_keys(static::all());
    }

    /**
     * Check if a set of configuration values matches any preset.
     *
     * @param  array<string, mixed>  $values
     */
    public static function match(array $values): ?string
    {
        foreach (static::all() as $name => $preset) {
            $matches = true;

            foreach ($preset['settings'] as $key => $expected) {
                if (! array_key_exists($key, $values)) {
                    $matches = false;
                    break;
                }

                $actual = $values[$key];

                if ($actual instanceof \BackedEnum) {
                    $actual = $actual->value;
                }

                if (is_string($expected) && is_string($actual) && str_starts_with($expected, '#') && str_starts_with($actual, '#')) {
                    if (strcasecmp($expected, $actual) !== 0) {
                        $matches = false;
                        break;
                    }
                    continue;
                }

                if (is_numeric($expected) && is_numeric($actual)) {
                    if (abs((float) $expected - (float) $actual) > 0.01) {
                        $matches = false;
                        break;
                    }
                    continue;
                }

                if ($expected !== $actual) {
                    $matches = false;
                    break;
                }
            }

            if ($matches) {
                return $name;
            }
        }

        return null;
    }
}
