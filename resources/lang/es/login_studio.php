<?php

return [

    'title' => 'Constructor de Pantalla de Acceso',
    'navigation_label' => 'Pantalla de acceso',
    'subheading' => 'Diseña una experiencia de acceso envolvente, elegante y coherente con tu identidad corporativa. Los cambios son interactivos y se aplican inmediatamente al guardar.',

    'layouts' => [
        'heading' => 'Composiciones de Diseño',
        'description' => 'Selecciona cómo se distribuyen el formulario, el escenario visual de marca y los elementos en el lienzo.',
        'options' => [
            'card' => 'Tarjeta centrada',
            'split' => 'Pantalla partida (50/50)',
            'bleed' => 'Fondo a sangre',
            'editorial' => 'Editorial asimétrica',
            'portal' => 'Portal esbelto',
            'showcase' => 'Showcase / Hero corporativo',
        ],
        'descriptions' => [
            'card' => 'Una tarjeta sobria centrada sobre el lienzo con halos sutiles. La más equilibrada y serena.',
            'split' => 'Dos columnas equilibradas: territorio de marca a un lado y formulario sobre fondo limpio al otro.',
            'bleed' => 'Campo atmosférico completo de borde a borde, con el formulario flotando en cristal esmerilado.',
            'editorial' => 'Diseño asimétrico inspirado en revistas y publicaciones impresas. Elegancia tipográfica pura.',
            'portal' => 'Columna vertical esbelta con medallón de marca sobre la cabecera y lienzo en gradiente suave.',
            'showcase' => 'Ilustración o fotografía protagonista en un lado y formulario con acabado cristal en el otro.',
        ],
    ],

    'atmosphere' => [
        'heading' => 'Fondo y Atmósfera',
        'description' => 'Personaliza el lienzo visual: gradientes cálidos, mallas cromáticas, textura de papel o imágenes corporativas.',
        'bg_type' => 'Tipo de fondo',
        'types' => [
            'gradient' => 'Gradiente Mía',
            'mesh' => 'Malla cromática',
            'image' => 'Imagen / Ilustración',
            'solid' => 'Color sólido',
        ],
        'image_url' => 'URL de la imagen o ilustración',
        'image_help' => 'Puedes ingresar una URL externa o la ruta relativa pública (ej: /images/login-hero.webp).',
        'scrim_opacity' => 'Intensidad del velo de contraste (Scrim)',
        'scrim_help' => 'Garantiza que el texto y los campos se lean perfectamente sobre cualquier imagen o gradiente intenso.',
        'grain_label' => 'Textura de grano de papel',
        'grain_help' => 'Aplica una sutil trama de grano microfino característica del estilo editorial de Mía.',
    ],

    'glass' => [
        'heading' => 'Efecto Cristal (Glassmorphism)',
        'description' => 'Añade profundidad, desenfoque de fondo y reflejos de luz satinada a la tarjeta del formulario.',
        'level_label' => 'Intensidad de desenfoque y cristal',
        'level_help' => 'Regula el nivel de refracción del fondo a través del formulario.',
        'levels' => [
            'none' => 'Desactivado (Opaco)',
            'soft' => 'Cristal sutil (12px)',
            'frosted' => 'Esmerilado (24px)',
            'deep' => 'Profundo (36px)',
        ],
        'card_glass_toggle' => 'Activar acabado cristal',
        'card_glass_help' => 'Aplica transparencia y borde iluminado con luz cenital.',
    ],

    'branding' => [
        'heading' => 'Identidad de Marca y Mensajes',
        'description' => 'Define el logotipo, el mensaje de bienvenida y el alineamiento de los textos principales.',
        'show_logo' => 'Mostrar logotipo de la marca',
        'show_logo_help' => 'Muestra el logotipo del panel configurado en tu aplicación.',
        'align' => 'Alineación de cabecera',
        'align_center' => 'Centrado',
        'align_left' => 'A la izquierda',
        'heading_label' => 'Título de bienvenida personalizado',
        'heading_placeholder' => 'Ej: Iniciar sesión en Intranet SCALA',
        'heading_help' => 'Reemplaza el encabezado predeterminado de Filament.',
        'tagline_label' => 'Línea de presentación / Tagline',
        'tagline_placeholder' => 'Ej: Plataforma de Gestión Operativa y Servicios Empresariales',
        'tagline_help' => 'Texto descriptivo que acompaña la marca en las composiciones con escenario.',
    ],

    'mobile' => [
        'heading' => 'Adaptabilidad en Dispositivos Móviles',
        'description' => 'Decide cómo responde la composición cuando un usuario accede desde un smartphone.',
        'behavior' => 'Comportamiento en pantallas estrechas',
        'behaviors' => [
            'stack' => 'Plegar a banner superior',
            'hide_stage' => 'Ocultar marca y centrar formulario',
            'full_card' => 'Formulario de borde a borde',
        ],
        'descriptions' => [
            'stack' => 'El escenario de marca se pliega como un encabezado compacto sobre el formulario.',
            'hide_stage' => 'Prioriza el formulario directo omitiendo la columna de marca para mayor rapidez.',
            'full_card' => 'Aprovecha todo el ancho de la pantalla móvil con márgenes mínimos de lectura.',
        ],
    ],

    'preview' => [
        'title' => 'Vista previa interactiva',
        'subtitle' => 'Comprueba en tiempo real cómo luce tu pantalla de acceso',
        'viewports' => [
            'desktop' => 'Escritorio',
            'tablet' => 'Tablet',
            'mobile' => 'Móvil',
        ],
        'modes' => [
            'light' => 'Claro',
            'dark' => 'Oscuro',
        ],
        'sample_username' => 'Usuario / Correo electrónico',
        'sample_password' => 'Contraseña',
        'sample_remember' => 'Recordar credenciales',
        'sample_button' => 'Iniciar sesión',
    ],

    'actions' => [
        'save' => 'Guardar pantalla de acceso',
        'reset' => 'Restablecer valores',
        'reset_heading' => '¿Restablecer pantalla de acceso?',
        'reset_description' => 'Se restaurará la configuración visual de la pantalla de inicio de sesión a sus valores iniciales.',
    ],

    'notifications' => [
        'saved' => 'Pantalla de acceso guardada con éxito',
        'reset' => 'Configuración de acceso restablecida',
        'invalid' => 'No se ha podido guardar la configuración',
    ],

];
