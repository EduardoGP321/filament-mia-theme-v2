<?php

return [

    'title' => 'Apariencia',

    'subheading' => 'Ajusta el tema y observa el resultado sobre la marcha. Los cambios afectan a este panel para todo el mundo; no se guarda nada hasta que pulses guardar.',

    'mode' => [
        'label' => 'Previsualizar en',
        'light' => 'Claro',
        'dark' => 'Oscuro',
        'system' => 'Sistema',
        'disabled' => 'Este panel está fijado a un solo modo de color.',
    ],

    'presets' => [
        'heading' => 'Preajustes',
        'description' => 'Un punto de partida completo. Al aplicar uno se rellena el formulario de abajo, que puedes seguir ajustando.',
        'items' => [
            'mia' => [
                'label' => 'Mía',
                'description' => 'Champán, rosa empolvado y marfil cálido con una refinada tipografía editorial.',
            ],
            'atelier' => [
                'label' => 'Atelier',
                'description' => 'Terracota, óxido y arena con un marcado carácter editorial artístico.',
            ],
            'botanica' => [
                'label' => 'Botanica',
                'description' => 'Salvia, oliva y marfil suave inspirados en el diseño botánico.',
            ],
            'papier' => [
                'label' => 'Papier',
                'description' => 'Piedra, topo y carbón. Una interfaz editorial sobria y plana.',
            ],
            'plain' => [
                'label' => 'Plain',
                'description' => 'Pizarra, gris frío y blanco para una interfaz limpia y moderna sin serif.',
            ],
            'midnight' => [
                'label' => 'Midnight',
                'description' => 'Azul marino, azul acero y hielo para una interfaz corporativa refinada.',
            ],
            'evergreen' => [
                'label' => 'Evergreen',
                'description' => 'Verde bosque profundo, esmeralda y menta con carácter natural.',
            ],
            'lavender' => [
                'label' => 'Lavender',
                'description' => 'Lavanda, violeta suave y lila para una atmósfera creativa y relajada.',
            ],
            'bordeaux' => [
                'label' => 'Bordeaux',
                'description' => 'Vino, ciruela y rosa empolvado con una sofisticada estética editorial.',
            ],
            'lagoon' => [
                'label' => 'Lagoon',
                'description' => 'Verde azulado oceánico, turquesa y espuma marina para una experiencia fresca y moderna.',
            ],
            'obsidian' => [
                'label' => 'Obsidian',
                'description' => 'Grafito, carbón y plata para una estética oscura sofisticada.',
            ],
            'cobalt' => [
                'label' => 'Cobalt',
                'description' => 'Azul eléctrico, índigo y blanco nítido para una experiencia SaaS moderna.',
            ],
        ],
    ],

    'colour' => [
        'heading' => 'Color',
        'description' => 'Cada color genera una rampa de once tonos que conserva su matiz y su grado de saturación, de modo que un color discreto sigue siendo discreto.',
        'accent' => 'Acento',
        'accent_help' => 'Botones, enlaces, anillos de foco y navegación activa.',
        'secondary' => 'Secundario',
        'secondary_help' => 'Un color de apoyo, usado allí donde un componente lo pide.',
        'custom_neutral' => 'Reemplazar el neutro',
        'custom_neutral_help' => 'Los fondos, superficies, bordes y el texto se construyen a partir del neutro. La rampa incluida es un taupe cálido afinado para crema en modo claro y espresso en oscuro; reemplázala solo si quieres otra temperatura en todo el panel.',
        'neutral' => 'Neutro',
        'neutral_help' => 'Indica un tono medio. La rampa se deriva de él.',
        'danger' => 'Peligro',
        'warning' => 'Advertencia',
        'success' => 'Éxito',
        'info' => 'Información',
    ],

    'type' => [
        'heading' => 'Tipografía',
        'description' => 'Servida desde Bunny Fonts, que no usa cookies ni registra direcciones IP. La lista es corta a propósito: son las familias que aguantan los tamaños y el espaciado que aplica el tema.',
        'sans' => 'Interfaz',
        'serif' => 'Titulares',
        'serif_headings' => 'Componer los titulares en la serif',
        'serif_headings_help' => 'Desactívalo para mantener toda la interfaz en la familia de interfaz, con un aspecto más sobrio.',
    ],

    'shape' => [
        'heading' => 'Forma y densidad',
        'description' => 'Radios de esquina y altura de fila, aplicados a toda la interfaz a la vez.',
        'roundness' => 'Redondez',
        'roundness_options' => [
            'sharp' => 'Recta',
            'subtle' => 'Sutil',
            'soft' => 'Suave',
            'round' => 'Redondeada',
        ],
        'density' => 'Densidad',
        'density_options' => [
            'compact' => 'Compacta',
            'comfortable' => 'Cómoda',
            'spacious' => 'Amplia',
        ],
    ],

    'depth' => [
        'heading' => 'Profundidad y movimiento',
        'description' => 'Cuánto se despega la interfaz de la página y cómo se mueve.',
        'elevation' => 'Elevación',
        'elevation_help' => 'Escala todas las sombras. 0 deja la interfaz completamente plana. Las sombras se tiñen con el neutro y nunca con negro puro.',
        'motion' => 'Movimiento',
        'motion_help' => 'Animaciones de entrada y transiciones al pasar el cursor. Es independiente de la preferencia de movimiento reducido, que siempre se respeta.',
    ],

    'sidebar' => [
        'heading' => 'Menú Lateral',
        'description' => 'Ajusta el ancho y el estilo visual de la barra de navegación lateral.',
        'width' => 'Ancho del Menú',
        'width_help' => 'Anchura en pantallas de escritorio.',
        'width_options' => [
            '16rem' => '16rem (Estrecho)',
            '18rem' => '18rem (Estándar)',
            '20rem' => '20rem (Amplio)',
            '22rem' => '22rem (Extra)',
        ],
        'style' => 'Estilo Visual',
        'style_help' => 'Forma en que el menú se integra con el contenido.',
        'style_options' => [
            'transparent' => 'Integrado (Lienzo)',
            'solid' => 'Sólido (Superficie)',
            'floating' => 'Isla Flotante',
        ],
    ],

    'topbar' => [
        'heading' => 'Barra Superior (Topbar)',
        'description' => 'Personaliza el acabado y estilo visual de la barra de navegación superior.',
        'style' => 'Estilo de la Barra',
        'style_help' => 'El efecto cristal aplica un desenfoque traslúcido inteligente que se adapta armoniosamente a la paleta activa.',
        'style_options' => [
            'glass' => 'Efecto Cristal (Glassmorphism)',
            'solid' => 'Sólido (Superficie)',
            'transparent' => 'Transparente (Lienzo)',
        ],
    ],

    'tables_cards' => [
        'heading' => 'Estilo de Tablas y Tarjetas',
        'description' => 'Configura el acabado de filas, separadores ultrafinos y bordes en contenedores.',
        'striped_label' => 'Filas cebradas (Striped)',
        'striped_help' => 'Alternar filas con sombreado sutil para facilitar la lectura de tablas con muchos datos.',
        'striped_active' => 'Cebrado activo',
        'striped_inactive' => 'Plano uniforme',
        'dividers_label' => 'Separadores (Dividers)',
        'dividers_help' => 'Líneas divisorias ultrafinas (hairlines) entre secciones o estilo Frameless (tarjetas limpias sin bordes, solo sombra).',
        'dividers_hairline' => 'Líneas ultrafinas (Hairlines)',
        'dividers_frameless' => 'Frameless (Sin bordes / Sombra)',
        'infolist_label' => 'Diseño de Infolists',
        'infolist_help' => 'Elige cómo se presentan los campos en vistas de detalle: tarjetas, filas horizontales o guías.',
        'infolist_tiles' => 'Celdas sutiles (Tarjetas)',
        'infolist_editorial' => 'Editorial con líneas',
        'infolist_property_rows' => 'Ficha de Propiedades (Linear / iOS)',
        'infolist_left_accent' => 'Guía Lateral Interactiva',
        'infolist_elevated_cards' => 'Tarjetas Blancas Elevadas',
        'infolist_descriptions' => [
            'tiles' => 'Cada campo en una celda con fondo suave hundido y borde fino.',
            'editorial' => 'Fondo limpio con separador inferior fino que se ilumina al pasar el cursor.',
            'property-rows' => 'Etiqueta a la izquierda y valor a la derecha en filas horizontales limpias.',
            'left-accent' => 'Guía vertical discreta a la izquierda que resalta con el color primario en hover.',
            'elevated-cards' => 'Tarjetas luminosas elevadas con sombra suave, ideales sobre fondos neutros.',
        ],
    ],

    'notifications_style' => [
        'heading' => 'Notificaciones y Alertas',
        'description' => 'Elige uno de los 5 estilos predefinidos para notificaciones flotantes (toast) y alertas (callouts).',
        'preset_label' => 'Estilo de Notificaciones y Alertas',
        'preset_help' => 'Se adapta automáticamente a los colores de estado (éxito, error, advertencia, info) y al modo noche.',
        'test_button' => 'Probar notificación real',
        'test_title' => 'Así luce tu notificación',
        'test_body' => 'Este es un ejemplo en vivo del estilo seleccionado para notificaciones y alertas.',
        'presets' => [
            'accent-rail' => 'Acento Lateral (Clásico Mía)',
            'tinted-glass' => 'Cristal Tintado (Glass)',
            'solid-bold' => 'Sólido de Alto Contraste',
            'minimal-pill' => 'Píldora Minimalista',
            'editorial-outline' => 'Contorno Editorial',
        ],
        'preset_descriptions' => [
            'accent-rail' => 'Tarjeta elevada con barra vertical de color en el borde izquierdo.',
            'tinted-glass' => 'Fondo translúcido con desenfoque y tinte suave del color de estado.',
            'solid-bold' => 'Fondo sólido vibrante con texto e iconos en blanco puro.',
            'minimal-pill' => 'Superficie limpia y redondeada con icono dentro de un círculo suave.',
            'editorial-outline' => 'Fondo limpio de papel con borde completo teñido en el color de estado.',
        ],
    ],

    'specimen' => [
        'heading' => 'Muestra',
        'description' => 'Los componentes a los que más afectan estos ajustes.',
        'sample_heading' => 'Un titular, compuesto en la familia de display',
        'sample_body' => 'Texto de contenido en la familia de interfaz, al tamaño y con la medida que el tema usa para el cuerpo. Lo bastante largo como para juzgar el emparejamiento, el color del texto sobre la página y cuánto aire deja la densidad a su alrededor.',
        'primary_action' => 'Acción principal',
        'secondary_action' => 'Secundaria',
        'badge_success' => 'Resuelto',
        'badge_warning' => 'Pendiente',
        'badge_danger' => 'Vencido',
        'badge_info' => 'Borrador',
    ],

    'actions' => [
        'save' => 'Guardar',
        'reset' => 'Restablecer',
        'reset_heading' => '¿Restablecer la apariencia?',
        'reset_description' => 'Se descartan los ajustes guardados y el panel vuelve a los valores de tu archivo de configuración y de tu código. Esto afecta a todo el mundo que use este panel.',
    ],

    'notifications' => [
        'saved' => 'Apariencia guardada',
        'reset' => 'Apariencia restablecida',
        'invalid' => 'No se han podido guardar esos ajustes',
    ],

];
