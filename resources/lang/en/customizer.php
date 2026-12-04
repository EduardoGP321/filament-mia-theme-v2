<?php

return [

    'title' => 'Appearance',

    'subheading' => 'Adjust the theme and see the result as you go. Changes affect this panel for everyone; nothing is stored until you save.',

    'mode' => [
        'label' => 'Preview in',
        'light' => 'Light',
        'dark' => 'Dark',
        'system' => 'System',
        'disabled' => 'This panel is set to a single colour mode.',
    ],

    'presets' => [
        'heading' => 'Presets',
        'description' => 'A complete starting point. Applying one fills the form below, which you can then adjust.',
        'items' => [
            'mia' => [
                'label' => 'Mía',
                'description' => 'Champagne, dusty rose and warm ivory with refined editorial typography.',
            ],
            'atelier' => [
                'label' => 'Atelier',
                'description' => 'Terracotta, rust and sand with an artistic editorial character.',
            ],
            'botanica' => [
                'label' => 'Botanica',
                'description' => 'Sage, olive and soft ivory inspired by botanical design.',
            ],
            'papier' => [
                'label' => 'Papier',
                'description' => 'Stone, taupe and charcoal. A flat editorial interface.',
            ],
            'plain' => [
                'label' => 'Plain',
                'description' => 'Slate, cool gray and white for a clean modern interface.',
            ],
            'midnight' => [
                'label' => 'Midnight',
                'description' => 'Navy, steel blue and ice for a refined corporate interface.',
            ],
            'evergreen' => [
                'label' => 'Evergreen',
                'description' => 'Deep forest green, emerald and mint with a natural character.',
            ],
            'lavender' => [
                'label' => 'Lavender',
                'description' => 'Lavender, muted violet and lilac for a soft creative atmosphere.',
            ],
            'bordeaux' => [
                'label' => 'Bordeaux',
                'description' => 'Wine, plum and dusty rose with a sophisticated editorial feel.',
            ],
            'lagoon' => [
                'label' => 'Lagoon',
                'description' => 'Ocean teal, turquoise and sea foam for a fresh modern interface.',
            ],
            'obsidian' => [
                'label' => 'Obsidian',
                'description' => 'Graphite, charcoal and silver for a sophisticated dark aesthetic.',
            ],
            'cobalt' => [
                'label' => 'Cobalt',
                'description' => 'Electric blue, indigo and crisp white for a modern SaaS experience.',
            ],
        ],
    ],

    'colour' => [
        'heading' => 'Colour',
        'description' => 'Each colour seeds an eleven-shade ramp that keeps its hue and how saturated it is, so an understated colour stays understated.',
        'accent' => 'Accent',
        'accent_help' => 'Buttons, links, focus rings and active navigation.',
        'secondary' => 'Secondary',
        'secondary_help' => 'A supporting colour, used where a component asks for it.',
        'custom_neutral' => 'Replace the neutral',
        'custom_neutral_help' => 'Backgrounds, surfaces, borders and body copy are built from the neutral. The shipped ramp is a warm taupe tuned for cream in light mode and espresso in dark; replace it only if you want a different temperature throughout.',
        'neutral' => 'Neutral',
        'neutral_help' => 'Give a mid tone. The ramp is derived from it.',
        'danger' => 'Danger',
        'warning' => 'Warning',
        'success' => 'Success',
        'info' => 'Info',
    ],

    'type' => [
        'heading' => 'Typography',
        'description' => 'Served from Bunny Fonts, which sets no cookies and logs no IP addresses. The list is short on purpose: these are the families that hold up at the sizes and letter-spacing the theme uses.',
        'sans' => 'Interface',
        'serif' => 'Headings',
        'serif_headings' => 'Set headings in the serif',
        'serif_headings_help' => 'Turn this off to keep the whole interface in the interface family, for a quieter look.',
    ],

    'shape' => [
        'heading' => 'Shape and density',
        'description' => 'Corner radii and row heights, applied over the whole interface at once.',
        'roundness' => 'Roundness',
        'roundness_options' => [
            'sharp' => 'Sharp',
            'subtle' => 'Subtle',
            'soft' => 'Soft',
            'round' => 'Round',
        ],
        'density' => 'Density',
        'density_options' => [
            'compact' => 'Compact',
            'comfortable' => 'Comfortable',
            'spacious' => 'Spacious',
        ],
    ],

    'depth' => [
        'heading' => 'Depth and motion',
        'description' => 'How much the interface lifts off the page, and how it moves.',
        'elevation' => 'Elevation',
        'elevation_help' => 'Scales every shadow. 0 is completely flat. Shadows are tinted with the neutral rather than black at any value.',
        'motion' => 'Motion',
        'motion_help' => 'Entry animations and hover transitions. Independent of the reader\'s reduced-motion setting, which is always honoured.',
    ],

    'sidebar' => [
        'heading' => 'Sidebar',
        'description' => 'Adjust the width and visual appearance of the sidebar navigation.',
        'width' => 'Sidebar Width',
        'width_help' => 'Width on desktop viewports.',
        'width_options' => [
            '16rem' => '16rem (Narrow)',
            '18rem' => '18rem (Standard)',
            '20rem' => '20rem (Wide)',
            '22rem' => '22rem (Extra)',
        ],
        'style' => 'Visual Style',
        'style_help' => 'How the sidebar integrates with the rest of the canvas.',
        'style_options' => [
            'transparent' => 'Seamless (Canvas)',
            'solid' => 'Solid (Surface)',
            'floating' => 'Floating Island',
        ],
    ],

    'topbar' => [
        'heading' => 'Top Bar (Topbar)',
        'description' => 'Customize the finish and visual style of the top navigation bar.',
        'style' => 'Top Bar Style',
        'style_help' => 'Glassmorphism applies a smart translucent blur that harmoniously adapts to the active color palette.',
        'style_options' => [
            'glass' => 'Glass Effect (Glassmorphism)',
            'solid' => 'Solid (Surface)',
            'transparent' => 'Transparent (Canvas)',
        ],
    ],

    'tables_cards' => [
        'heading' => 'Tables and Cards Style',
        'description' => 'Configure row striping, ultra-fine dividers, and container border finishes.',
        'striped_label' => 'Striped rows',
        'striped_help' => 'Alternate rows with subtle shading to improve legibility in data-dense tables.',
        'striped_active' => 'Striped',
        'striped_inactive' => 'Uniform flat',
        'dividers_label' => 'Dividers and borders',
        'dividers_help' => 'Ultra-thin dividing lines (hairlines) between sections or Frameless style (clean cards without borders, elevation only).',
        'dividers_hairline' => 'Hairlines',
        'dividers_frameless' => 'Frameless (No borders / Shadow)',
        'infolist_label' => 'Infolist Layout',
        'infolist_help' => 'Choose how detail-view fields are presented: sunken tiles, horizontal property rows, or accent guides.',
        'infolist_tiles' => 'Subtle Tiles',
        'infolist_editorial' => 'Editorial Hairlines',
        'infolist_property_rows' => 'Property Rows (Linear / iOS)',
        'infolist_left_accent' => 'Interactive Left Accent',
        'infolist_elevated_cards' => 'Elevated Clean Cards',
        'infolist_descriptions' => [
            'tiles' => 'Each entry in a sunken surface cell with a fine hairline border.',
            'editorial' => 'Clean background with subtle bottom hairline dividers that highlight on hover.',
            'property-rows' => 'Label on the left and value on the right in crisp horizontal rows.',
            'left-accent' => 'Minimalist left vertical guide that lights up with your primary accent on hover.',
            'elevated-cards' => 'Luminous raised cards with soft shadows, ideal over neutral backgrounds.',
        ],
    ],

    'notifications_style' => [
        'heading' => 'Notifications & Alerts',
        'description' => 'Choose one of 5 curated presets for floating toast notifications and callout alerts.',
        'preset_label' => 'Notifications & Alerts Style',
        'preset_help' => 'Automatically adapts to status colors (success, danger, warning, info) and dark mode.',
        'test_button' => 'Test live notification',
        'test_title' => 'Your notification preview',
        'test_body' => 'This is a live example of the selected notification and alert preset.',
        'presets' => [
            'accent-rail' => 'Accent Rail (Mía Classic)',
            'tinted-glass' => 'Tinted Glass',
            'solid-bold' => 'Solid High Contrast',
            'minimal-pill' => 'Minimal Pill',
            'editorial-outline' => 'Editorial Outline',
        ],
        'preset_descriptions' => [
            'accent-rail' => 'Raised surface with a crisp 3px vertical status bar on the leading edge.',
            'tinted-glass' => 'Frosted translucent background lightly tinted with the status color.',
            'solid-bold' => 'Vibrant solid status background with crisp white text and icons.',
            'minimal-pill' => 'Clean rounded surface with the icon nested inside a soft tinted badge.',
            'editorial-outline' => 'Clean paper surface framed by a tinted status outline.',
        ],
    ],

    'specimen' => [
        'heading' => 'Specimen',
        'description' => 'The components the settings affect most.',
        'sample_heading' => 'A heading, set in the display family',
        'sample_body' => 'Body copy in the interface family, at the size and measure the theme uses for content. Long enough to judge the pairing, the colour of the text against the page, and how much air the density setting leaves around it.',
        'primary_action' => 'Primary action',
        'secondary_action' => 'Secondary',
        'badge_success' => 'Settled',
        'badge_warning' => 'Pending',
        'badge_danger' => 'Overdue',
        'badge_info' => 'Draft',
    ],

    'actions' => [
        'save' => 'Save',
        'reset' => 'Reset',
        'reset_heading' => 'Reset the appearance?',
        'reset_description' => 'The saved settings are discarded and the panel returns to the values in your configuration file and code. This affects everyone using this panel.',
    ],

    'notifications' => [
        'saved' => 'Appearance saved',
        'reset' => 'Appearance reset',
        'invalid' => 'Those settings could not be saved',
    ],

];
