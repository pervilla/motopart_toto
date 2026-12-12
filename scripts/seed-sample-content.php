<?php
/**
 * Siembra contenido de muestra para previsualizar el tema MOTOPART TOTO.
 *
 * - No publica precios, cuotas, stock ni cifras inventadas.
 * - Es idempotente: no duplica si el slug ya existe.
 *
 * Uso (desde la raíz del proyecto):
 *   C:\xampp\php\php.exe scripts\seed-sample-content.php
 */

define( 'WP_USE_THEMES', false );
$_SERVER['HTTP_HOST'] = 'motopart.local';

require dirname( __DIR__ ) . '/local/wordpress/wp-load.php';

if ( ! function_exists( 'motopart_meta_value' ) ) {
	fwrite( STDERR, "Activa el plugin Motopart Core antes de sembrar contenido.\n" );
	exit( 1 );
}

/**
 * Devuelve el ID de una motocicleta existente por coincidencia de título.
 */
function seed_find_moto( $needle ) {
	$posts = get_posts(
		array(
			'post_type'      => 'motocicleta',
			'post_status'    => 'publish',
			'numberposts'    => -1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);

	foreach ( $posts as $post ) {
		if ( false !== stripos( $post->post_title, $needle ) ) {
			return (int) $post->ID;
		}
	}

	return 0;
}

/**
 * Crea un post si no existe un slug igual para ese tipo.
 */
function seed_post( $type, $slug, $title, $excerpt, $content, $image_id, $meta = array(), $terms = array() ) {
	$existing = get_page_by_path( $slug, OBJECT, $type );

	if ( $existing ) {
		echo "  = existe: {$type}/{$slug}\n";
		return (int) $existing->ID;
	}

	$id = wp_insert_post(
		array(
			'post_type'    => $type,
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_excerpt' => $excerpt,
			'post_content' => $content,
		),
		true
	);

	if ( is_wp_error( $id ) ) {
		echo "  ! error {$type}/{$slug}: " . $id->get_error_message() . "\n";
		return 0;
	}

	$image_id = (int) $image_id;
	if ( $image_id > 0 ) {
		set_post_thumbnail( $id, $image_id );
	}

	foreach ( $meta as $key => $value ) {
		update_post_meta( $id, '_motopart_' . $key, $value );
	}

	foreach ( $terms as $taxonomy => $term_slug ) {
		wp_set_object_terms( $id, $term_slug, $taxonomy );
	}

	echo "  + creado: {$type}/{$slug} (#{$id})\n";
	return (int) $id;
}

$today = current_time( 'Y-m-d' );
$day   = function ( $offset ) {
	return gmdate( 'Y-m-d', strtotime( current_time( 'Y-m-d' ) . ' ' . ( $offset >= 0 ? '+' : '' ) . $offset . ' days' ) );
};

$moto_fzs  = seed_find_moto( 'FZS' );
$moto_mt03 = seed_find_moto( 'MT-03' );

$intro_proyecto = 'Trabajo de personalización realizado en el taller de MOTOPART TOTO. Contenido de muestra para previsualizar el diseño.';

echo "Promociones\n";
seed_post(
	'promocion',
	'kit-mantenimiento',
	'Kit de mantenimiento en tu nueva Yamaha',
	'Revisión y equipamiento de cuidado para el primer tramo de tu motocicleta.',
	'<p>Acompaña la compra de tu motocicleta con una revisión inicial y recomendaciones de cuidado del equipo técnico de MOTOPART TOTO.</p><p>Consulta condiciones y agenda en el showroom.</p>',
	31,
	array(
		'beneficios'        => "Revisión inicial de la unidad\nChequeo de frenos y neumáticos\nRecomendaciones de mantenimiento",
		'condiciones'       => 'Válido al adquirir una motocicleta nueva. Sujeto a disponibilidad y agenda del taller.',
		'fecha_inicio'      => $day( -3 ),
		'fecha_fin'         => $day( 60 ),
		'estado'            => 'activa',
		'modelo_relacionado'=> $moto_fzs,
		'orden'             => 1,
	)
);

seed_post(
	'promocion',
	'equipamiento-de-seguridad',
	'Equipamiento de seguridad para rodar',
	'Accesorios de protección seleccionados para acompañar tu compra.',
	'<p>Conoce las opciones de equipamiento de seguridad disponibles en el showroom y recibe orientación para elegir la talla y el uso adecuado.</p>',
	19,
	array(
		'beneficios'   => "Orientación de equipamiento\nOpciones de protección\nAsesoría de manejo seguro",
		'condiciones'  => 'Stock y tallas sujetos a disponibilidad. Consulta con un asesor.',
		'fecha_inicio' => $day( -10 ),
		'fecha_fin'    => $day( 45 ),
		'estado'       => 'activa',
		'modelo_relacionado' => $moto_mt03,
		'orden'        => 2,
	)
);

echo "Proyectos\n";
seed_post(
	'proyecto',
	'personalizacion-mt-03',
	'Personalización deportiva · MT-03',
	'Equipamiento y ajustes para un uso deportivo en ciudad.',
	'<p>' . $intro_proyecto . '</p><p>Se trabajó en equipamiento de protección y detalles de acabado para el día a día.</p>',
	22,
	array(
		'modelo'      => 'MT-03',
		'equipamiento'=> "Protectores de motor\nKit de arrastre\nDetalles de acabado",
		'fecha'       => $day( -15 ),
		'cliente'     => 'Cliente particular',
		'galeria'     => '22,23,24',
	),
	array( 'categoria_proyecto' => 'personalizacion' )
);

seed_post(
	'proyecto',
	'flota-institucional-fzs',
	'Flota institucional · FZS 4.0',
	'Unidades equipadas para operación institucional.',
	'<p>' . $intro_proyecto . '</p><p>Equipamiento orientado a visibilidad y operación de flota.</p>',
	32,
	array(
		'modelo'      => 'FZS 4.0',
		'equipamiento'=> "Balizas y luces\nMaleteros\nDefensas\nRotulado",
		'fecha'       => $day( -30 ),
		'cliente'     => 'Institución pública (muestra)',
		'galeria'     => '32,33,34',
	),
	array( 'categoria_proyecto' => 'institucional' )
);

seed_post(
	'proyecto',
	'personalizacion-urbana-nmax',
	'Personalización urbana · NMAX',
	'Comodidad y espacio de carga para la ciudad.',
	'<p>' . $intro_proyecto . '</p><p>Se priorizó comodidad, protección y capacidad de carga para el uso diario.</p>',
	37,
	array(
		'modelo'      => 'NMAX',
		'equipamiento'=> "Parabrisas\nBaúl trasero\nProtector de carenado",
		'fecha'       => $day( -7 ),
		'cliente'     => 'Cliente particular',
		'galeria'     => '37',
	),
	array( 'categoria_proyecto' => 'personalizacion' )
);

seed_post(
	'proyecto',
	'personalizacion-viaje',
	'Preparación de viaje · MT-03',
	'Equipamiento para recorridos largos y salidas de fin de semana.',
	'<p>' . $intro_proyecto . '</p><p>Configuración orientada a comodidad y capacidad de carga en ruta.</p>',
	23,
	array(
		'modelo'      => 'MT-03',
		'equipamiento'=> "Cúpula alta\nBaúl trasero\nSoporte para navegador",
		'fecha'       => $day( -18 ),
		'cliente'     => 'Cliente particular',
		'galeria'     => '23,24',
	),
	array( 'categoria_proyecto' => 'personalizacion' )
);

echo "Eventos\n";
seed_post(
	'evento',
	'test-ride-yamaha',
	'Test Ride Yamaha',
	'Prueba modelos seleccionados en un circuito acompañado.',
	'<p>Una jornada para conocer la gama Yamaha y vivir la experiencia de manejo con acompañamiento del equipo.</p>',
	24,
	array(
		'fecha'         => $day( 21 ),
		'ubicacion'     => 'Showroom MOTOPART TOTO',
		'enlace'        => '',
		'estado_evento' => 'proximo',
		'galeria'       => '24,22,23',
	)
);

seed_post(
	'evento',
	'feria-de-motos',
	'Feria de motos y comunidad',
	'Encuentro con la comunidad motera y expositores del rubro.',
	'<p>Compartimos novedades, accesorios y conversaciones con la comunidad en una jornada abierta.</p>',
	33,
	array(
		'fecha'         => $day( -20 ),
		'ubicacion'     => 'Centro de convenciones',
		'enlace'        => '',
		'estado_evento' => 'finalizado',
		'galeria'       => '33,34',
	)
);

seed_post(
	'evento',
	'taller-mantenimiento',
	'Taller abierto de mantenimiento',
	'Aprende el cuidado básico de tu motocicleta junto al equipo técnico.',
	'<p>Una sesión práctica sobre revisión diaria, neumáticos y frenos, con recomendaciones del equipo de taller.</p>',
	19,
	array(
		'fecha'         => $day( 14 ),
		'ubicacion'     => 'Taller MOTOPART TOTO',
		'enlace'        => '',
		'estado_evento' => 'proximo',
		'galeria'       => '19,22',
	)
);

seed_post(
	'evento',
	'ruta-de-comunidad',
	'Ruta de comunidad',
	'Salida guiada para compartir la experiencia de manejar en grupo.',
	'<p>Un recorrido acompañado para conocer a la comunidad y disfrutar de una salida organizada.</p>',
	16,
	array(
		'fecha'         => $day( 35 ),
		'ubicacion'     => 'Punto de encuentro',
		'enlace'        => '',
		'estado_evento' => 'proximo',
		'galeria'       => '16,24',
	)
);

echo "Redes sociales\n";
seed_post(
	'publicacion',
	'instagram-showroom',
	'Así se vive el showroom',
	'Un recorrido por nuestros modelos y novedades.',
	'<p>Contenido de muestra para previsualizar la sección de redes sociales.</p>',
	16,
	array(
		'plataforma' => 'instagram',
		'enlace'     => 'https://www.instagram.com/',
		'fecha'      => $day( -2 ),
		'destacado'  => 1,
	)
);

seed_post(
	'publicacion',
	'facebook-mantenimiento',
	'Consejos de mantenimiento',
	'Pequeños hábitos que cuidan tu motocicleta.',
	'<p>Contenido de muestra para previsualizar la sección de redes sociales.</p>',
	31,
	array(
		'plataforma' => 'facebook',
		'enlace'     => 'https://www.facebook.com/',
		'fecha'      => $day( -5 ),
		'destacado'  => 1,
	)
);

seed_post(
	'publicacion',
	'tiktok-ruta',
	'Ruta de fin de semana',
	'Un recorrido en dos ruedas para inspirar tu próxima salida.',
	'<p>Contenido de muestra para previsualizar la sección de redes sociales.</p>',
	24,
	array(
		'plataforma' => 'tiktok',
		'enlace'     => 'https://www.tiktok.com/',
		'fecha'      => $day( -8 ),
		'destacado'  => 1,
	)
);

echo "\nContenido de muestra listo.\n";
