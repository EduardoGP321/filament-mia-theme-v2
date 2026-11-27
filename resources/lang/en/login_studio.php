<?php

return [

    'title' => 'Sign-in Screen Studio',
    'navigation_label' => 'Sign-in Screen',
    'subheading' => 'Design an immersive, elegant, and brand-coherent sign-in experience. Changes are live and take effect immediately upon saving.',

    'layouts' => [
        'heading' => 'Design Compositions',
        'description' => 'Select how the form, brand territory, and visual canvas are staged.',
        'options' => [
            'card' => 'Centred Card',
            'split' => 'Split Screen (50/50)',
            'bleed' => 'Full Bleed',
            'editorial' => 'Asymmetric Editorial',
            'portal' => 'Tall Portal',
            'showcase' => 'Brand Showcase / Hero',
        ],
        'descriptions' => [
            'card' => 'A calm centred card with soft ambient light pools. The quietest and most balanced.',
            'split' => 'Two balanced columns: brand territory on one side and a clean form on the other.',
            'bleed' => 'An edge-to-edge warm gradient field with the form floating on frosted glass.',
            'editorial' => 'Print-inspired asymmetrical layout with display typography and high negative space.',
            'portal' => 'A slender column with a brand medallion atop the header and a graded canvas.',
            'showcase' => 'A visual hero or photograph on one side with a floating glass form on the other.',
        ],
    ],

    'atmosphere' => [
        'heading' => 'Background & Atmosphere',
        'description' => 'Customise the visual canvas: warm gradients, mesh gradients, paper grain, or corporate imagery.',
        'bg_type' => 'Background Type',
        'types' => [
            'gradient' => 'Mía Gradient',
            'mesh' => 'Mesh Gradient',
            'image' => 'Image / Illustration',
            'solid' => 'Solid Color',
        ],
        'image_url' => 'Image or Illustration URL',
        'image_help' => 'Enter an external URL or a relative public asset path (e.g. /images/login-hero.webp).',
        'scrim_opacity' => 'Contrast Scrim Opacity',
        'scrim_help' => 'Guarantees text and inputs remain completely legible across all backgrounds.',
        'grain_label' => 'Paper grain texture',
        'grain_help' => 'Applies a subtle micro-fine grain texture characteristic of Mía.',
    ],

    'glass' => [
        'heading' => 'Glassmorphism Effect',
        'description' => 'Add depth, backdrop blur, and top-edge satin highlights to the form card.',
        'level_label' => 'Blur & Glass Intensity',
        'level_help' => 'Controls how much of the background is refracted through the form.',
        'levels' => [
            'none' => 'Disabled (Opaque)',
            'soft' => 'Subtle Glass (12px)',
            'frosted' => 'Frosted (24px)',
            'deep' => 'Deep Glass (36px)',
        ],
        'card_glass_toggle' => 'Enable frosted glass finish',
        'card_glass_help' => 'Applies transparency and top-edge specular lighting.',
    ],

    'branding' => [
        'heading' => 'Brand Identity & Copy',
        'description' => 'Set the brand mark visibility, welcome heading, and alignment.',
        'show_logo' => 'Show brand logo',
        'show_logo_help' => 'Displays the logo configured for your panel.',
        'align' => 'Header Alignment',
        'align_center' => 'Centred',
        'align_left' => 'Left-aligned',
        'heading_label' => 'Custom Welcome Heading',
        'heading_placeholder' => 'e.g. Sign in to your account',
        'heading_help' => 'Overrides Filament’s default heading.',
        'tagline_label' => 'Tagline / Supporting Copy',
        'tagline_placeholder' => 'e.g. Enterprise Operations and Secure Portal',
        'tagline_help' => 'Supporting prose shown on compositions with a brand stage.',
    ],

    'mobile' => [
        'heading' => 'Mobile Responsiveness',
        'description' => 'Choose how the staging responds on smaller phone screens.',
        'behavior' => 'Narrow viewport behavior',
        'behaviors' => [
            'stack' => 'Collapse to top banner',
            'hide_stage' => 'Hide stage and focus on form',
            'full_card' => 'Edge-to-edge full width',
        ],
        'descriptions' => [
            'stack' => 'The brand stage folds into a neat banner above the form.',
            'hide_stage' => 'Presents the form directly for maximum speed on mobile.',
            'full_card' => 'Uses full viewport width with comfortable reading margins.',
        ],
    ],

    'preview' => [
        'title' => 'Live Interactive Preview',
        'subtitle' => 'See exactly how your sign-in screen looks across devices',
        'viewports' => [
            'desktop' => 'Desktop',
            'tablet' => 'Tablet',
            'mobile' => 'Mobile',
        ],
        'modes' => [
            'light' => 'Light',
            'dark' => 'Dark',
        ],
        'sample_username' => 'Username / Email',
        'sample_password' => 'Password',
        'sample_remember' => 'Remember credentials',
        'sample_button' => 'Sign in',
    ],

    'actions' => [
        'save' => 'Save Sign-in Screen',
        'reset' => 'Reset to Defaults',
        'reset_heading' => 'Reset sign-in screen?',
        'reset_description' => 'This will revert all sign-in screen adjustments to defaults.',
    ],

    'notifications' => [
        'saved' => 'Sign-in screen saved successfully',
        'reset' => 'Sign-in settings reset',
        'invalid' => 'Could not save sign-in settings',
    ],

];
