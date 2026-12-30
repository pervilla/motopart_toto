<?php
/**
 * Funciones de apoyo para las plantillas.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve un ajuste del plugin con respaldo local.
 *
 * @param string $key     Clave.
 * @param mixed  $default Valor por defecto.
 * @return mixed
 */
function motopart_opt( $key, $default = '' ) {
	if ( function_exists( 'motopart_setting' ) ) {
		return motopart_setting( $key, $default );
	}

	return $default;
}

/**
 * Devuelve un metadato de contenido.
 *
 * @param int    $post_id ID.
 * @param string $key     Clave.
 * @param mixed  $default Valor por defecto.
 * @return mixed
 */
function motopart_meta_value( $post_id, $key, $default = '' ) {
	if ( function_exists( 'motopart_get_meta' ) ) {
		return motopart_get_meta( $post_id, $key, $default );
	}

	$value = get_post_meta( (int) $post_id, '_motopart_' . $key, true );

	return '' !== $value ? $value : $default;
}

/**
 * URL de WhatsApp.
 *
 * @param string $message Mensaje.
 * @return string
 */
function motopart_whatsapp_link( $message = '' ) {
	if ( function_exists( 'motopart_whatsapp_url' ) ) {
		return motopart_whatsapp_url( $message );
	}

	$url = 'https://wa.me/';

	return $message ? $url . '?text=' . rawurlencode( $message ) : $url;
}

/**
 * URL de una página por slug, con respaldo.
 *
 * @param string $slug     Slug.
 * @param string $fallback Respaldo.
 * @return string
 */
function motopart_page_url( $slug, $fallback = '' ) {
	$page = get_page_by_path( $slug );

	if ( $page ) {
		return get_permalink( $page );
	}

	return $fallback ? $fallback : home_url( '/' . $slug . '/' );
}

/**
 * URL del catálogo de motocicletas.
 *
 * @return string
 */
function motopart_catalog_url() {
	$url = get_post_type_archive_link( 'motocicleta' );

	return $url ? $url : home_url( '/motocicletas/' );
}

/**
 * URL de las experiencias.
 *
 * @return string
 */
function motopart_experiences_url() {
	$url = get_post_type_archive_link( 'evento' );

	return $url ? $url : home_url( '/experiencias/' );
}

/**
 * Devuelve el logo del sitio.
 *
 * @return string
 */
function motopart_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );

	if ( $custom_logo_id ) {
		$url = wp_get_attachment_image_url( $custom_logo_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	$asset = MOTOPART_THEME_PATH . '/assets/images/logo.jpeg';
	if ( file_exists( $asset ) ) {
		return MOTOPART_THEME_URL . '/assets/images/logo.jpeg';
	}

	return '';
}

/**
 * URL del poster del hero.
 *
 * @return string
 */
function motopart_hero_poster_url() {
	$poster_id = (int) motopart_opt( 'hero_poster_id', 0 );

	if ( $poster_id ) {
		$url = wp_get_attachment_image_url( $poster_id, 'full' );
		if ( $url ) {
			return $url;
		}
	}

	$asset = MOTOPART_THEME_PATH . '/assets/images/hero-poster.webp';
	if ( file_exists( $asset ) ) {
		return MOTOPART_THEME_URL . '/assets/images/hero-poster.webp';
	}

	return '';
}

/**
 * Devuelve una lista de IDs de galería.
 *
 * @param int $post_id ID.
 * @return int[]
 */
function motopart_gallery_ids( $post_id ) {
	$raw = (string) motopart_meta_value( $post_id, 'galeria', '' );

	if ( '' === $raw ) {
		return array();
	}

	return array_values( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) );
}

/**
 * Devuelve la imagen principal o la primera imagen de la galería.
 *
 * @param int    $post_id ID.
 * @param string $size    Tamaño.
 * @return string
 */
function motopart_post_image_url( $post_id, $size = 'motopart-card' ) {
	$url = get_the_post_thumbnail_url( $post_id, $size );

	if ( $url ) {
		return $url;
	}

	$gallery = motopart_gallery_ids( $post_id );

	if ( $gallery ) {
		$url = wp_get_attachment_image_url( $gallery[0], $size );
		if ( $url ) {
			return $url;
		}
	}

	return '';
}

/**
 * Devuelve la URL de una imagen de motocicleta sin recortar.
 *
 * Las fotos de producto de Yamaha tienen proporciones muy distintas entre sí
 * (cuadradas, 3:2, etc.). Para las motos usamos tamaños proporcionales
 * (medium_large / large) y nunca los tamaños con recorte duro del tema.
 *
 * @param int    $attachment_id ID del adjunto.
 * @param string $context       card|detail.
 * @return string
 */
function motopart_moto_attachment_url( $attachment_id, $context = 'detail' ) {
	$attachment_id = absint( $attachment_id );

	if ( ! $attachment_id ) {
		return '';
	}

	$sizes = 'card' === $context ? array( 'medium_large' ) : array( 'large', 'medium_large' );

	foreach ( $sizes as $size ) {
		$url = wp_get_attachment_image_url( $attachment_id, $size );
		if ( $url ) {
			return (string) $url;
		}
	}

	$url = wp_get_attachment_url( $attachment_id );

	return $url ? (string) $url : '';
}

/**
 * Imagen principal de una motocicleta para tarjetas, sin recortes.
 *
 * @param int $post_id ID de la moto.
 * @return string
 */
function motopart_moto_card_image_url( $post_id ) {
	$attachment_id = (int) get_post_thumbnail_id( $post_id );

	if ( $attachment_id ) {
		$url = motopart_moto_attachment_url( $attachment_id, 'card' );
		if ( $url ) {
			return $url;
		}
	}

	return motopart_post_image_url( $post_id, 'motopart-card' );
}

/**
 * Imagen principal de una motocicleta para la ficha, sin recortes.
 *
 * @param int $post_id ID de la moto.
 * @return string
 */
function motopart_moto_main_image_url( $post_id ) {
	$attachment_id = (int) get_post_thumbnail_id( $post_id );

	if ( $attachment_id ) {
		$url = motopart_moto_attachment_url( $attachment_id, 'detail' );
		if ( $url ) {
			return $url;
		}
	}

	$gallery = motopart_gallery_ids( $post_id );
	if ( $gallery ) {
		$url = motopart_moto_attachment_url( $gallery[0], 'detail' );
		if ( $url ) {
			return $url;
		}
	}

	return motopart_post_image_url( $post_id, 'motopart-wide' );
}

/**
 * Convierte texto en líneas limpias.
 *
 * @param string $value Texto.
 * @return string[]
 */
function motopart_lines( $value ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $value );

	return array_values( array_filter( array_map( 'trim', $lines ) ) );
}

/**
 * Devuelve las características destacadas.
 *
 * @param int $post_id ID.
 * @return string[]
 */
function motopart_features( $post_id ) {
	return motopart_lines( motopart_meta_value( $post_id, 'caracteristicas', '' ) );
}

/**
 * Devuelve las especificaciones como pares nombre/valor.
 *
 * @param int $post_id ID.
 * @return array<int,array{label:string,value:string}>
 */
function motopart_specs( $post_id ) {
	$lines = motopart_lines( motopart_meta_value( $post_id, 'especificaciones', '' ) );
	$specs = array();

	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );

		if ( 2 === count( $parts ) ) {
			$specs[] = array(
				'label' => $parts[0],
				'value' => $parts[1],
			);
		} else {
			$specs[] = array(
				'label' => 'Especificación',
				'value' => $parts[0],
			);
		}
	}

	return $specs;
}

/**
 * Devuelve los colores asociados a una motocicleta.
 *
 * @param int $post_id ID.
 * @return array<int,array<string,mixed>>
 */
function motopart_moto_colors( $post_id ) {
	$raw = motopart_meta_value( $post_id, 'colores', '' );

	if ( is_array( $raw ) ) {
		$rows = $raw;
	} else {
		$rows = json_decode( (string) $raw, true );
	}

	if ( ! is_array( $rows ) ) {
		return array();
	}

	$colors = array();

	foreach ( $rows as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}

		$name  = isset( $row['name'] ) ? trim( (string) $row['name'] ) : '';
		$hex   = isset( $row['hex'] ) ? trim( (string) $row['hex'] ) : '';
		$image = isset( $row['image'] ) ? absint( $row['image'] ) : 0;

		if ( '' === $name && ! $image ) {
			continue;
		}

		if ( $hex && ! preg_match( '/^#[0-9a-f]{3,8}$/i', $hex ) ) {
			$hex = '';
		}

		$colors[] = array(
			'name'      => $name,
			'hex'       => $hex,
			'image'     => $image,
			'image_url' => $image ? motopart_moto_attachment_url( $image, 'detail' ) : '',
			'thumb_url' => $image ? motopart_moto_attachment_url( $image, 'card' ) : '',
		);
	}

	return $colors;
}

/**
 * Extrae la cilindrada en centímetros cúbicos.
 *
 * @param int $post_id ID.
 * @return float
 */
function motopart_moto_displacement( $post_id ) {
	$raw = (string) motopart_meta_value( $post_id, 'cilindrada', '' );

	if ( '' === $raw ) {
		foreach ( motopart_specs( $post_id ) as $spec ) {
			if ( false !== stripos( $spec['label'], 'cilindra' ) ) {
				$raw = $spec['value'];
				break;
			}
		}
	}

	if ( preg_match( '/(\d+(?:[.,]\d+)?)/', $raw, $matches ) ) {
		return (float) str_replace( ',', '.', $matches[1] );
	}

	return 0.0;
}

/**
 * Convierte un texto de rendimiento a km/gal.
 *
 * @param string $text Texto.
 * @return float
 */
function motopart_parse_efficiency( $text ) {
	$text = (string) $text;

	if ( preg_match( '/(\d+(?:[.,]\d+)?)\s*(?:km|kil[oó]metros?)\s*(?:\/|por)\s*(?:gal|gal[oó]n|galones)/iu', $text, $matches ) ) {
		return (float) str_replace( ',', '.', $matches[1] );
	}

	if ( preg_match( '/(\d+(?:[.,]\d+)?)\s*(?:km|kil[oó]metros?)\s*(?:\/|por)\s*(?:l|lt|litro|litros)/iu', $text, $matches ) ) {
		return (float) str_replace( ',', '.', $matches[1] ) * 3.785411784;
	}

	if ( preg_match( '/(\d+(?:[.,]\d+)?)\s*(?:l|lt|litro|litros)\s*(?:\/|por)\s*100\s*(?:km|kil[oó]metros?)/iu', $text, $matches ) ) {
		$per_100 = (float) str_replace( ',', '.', $matches[1] );

		return $per_100 > 0 ? 378.5411784 / $per_100 : 0.0;
	}

	if ( preg_match( '/(\d+(?:[.,]\d+)?)/', $text, $matches ) ) {
		return (float) str_replace( ',', '.', $matches[1] );
	}

	return 0.0;
}

/**
 * Devuelve el perfil de consumo para la calculadora.
 *
 * @param int $post_id ID.
 * @return array<string,mixed>
 */
function motopart_moto_fuel_profile( $post_id ) {
	$city      = motopart_parse_efficiency( (string) motopart_meta_value( $post_id, 'consumo_ciudad', '' ) );
	$route     = motopart_parse_efficiency( (string) motopart_meta_value( $post_id, 'consumo_ruta', '' ) );
	$reference = 0.0;

	if ( ! $city || ! $route ) {
		foreach ( motopart_specs( $post_id ) as $spec ) {
			if ( false !== stripos( $spec['label'], 'rendimiento' ) || false !== stripos( $spec['label'], 'consumo' ) ) {
				$reference = motopart_parse_efficiency( $spec['value'] );

				if ( $reference ) {
					break;
				}
			}
		}
	}

	if ( ! $reference && ! $city && ! $route ) {
		$cc = motopart_moto_displacement( $post_id );

		if ( $cc > 0 ) {
			$reference = 120 * pow( 250 / $cc, 0.75 );
		}
	}

	if ( ! $city && ! $route && ! $reference ) {
		return array();
	}

	if ( ! $city ) {
		$city = $reference ? $reference * 0.85 : $route * 0.8;
	}

	if ( ! $route ) {
		$route = $reference ? $reference * 1.1 : $city * 1.25;
	}

	if ( $route < $city ) {
		$route = $city * 1.1;
	}

	$city_speed  = (float) motopart_opt( 'fuel_city_speed', 30 );
	$route_speed = (float) motopart_opt( 'fuel_route_speed', 80 );

	if ( $city_speed <= 0 ) {
		$city_speed = 30;
	}

	if ( $route_speed <= $city_speed ) {
		$route_speed = $city_speed + 50;
	}

	return array(
		'city'         => round( $city, 2 ),
		'route'        => round( $route, 2 ),
		'city_speed'   => $city_speed,
		'route_speed'  => $route_speed,
		'price'        => (float) motopart_opt( 'fuel_price', 0 ),
		'currency'     => (string) motopart_opt( 'fuel_currency', 'S/' ),
		'displacement' => motopart_moto_displacement( $post_id ),
	);
}

/**
 * Renderiza la calculadora de combustible de una motocicleta.
 *
 * @param int $post_id ID.
 */
function motopart_render_fuel_calculator( $post_id ) {
	$profile = motopart_moto_fuel_profile( $post_id );

	if ( empty( $profile ) ) {
		return;
	}

	$currency = $profile['currency'] ? $profile['currency'] : 'S/';
	$price    = (float) $profile['price'];
	?>
	<div class="fuel-calculator" data-fuel-calculator
		data-city-efficiency="<?php echo esc_attr( $profile['city'] ); ?>"
		data-route-efficiency="<?php echo esc_attr( $profile['route'] ); ?>"
		data-city-speed="<?php echo esc_attr( $profile['city_speed'] ); ?>"
		data-route-speed="<?php echo esc_attr( $profile['route_speed'] ); ?>"
		data-currency="<?php echo esc_attr( $currency ); ?>">
		<div class="fuel-calculator__grid">
			<div class="fuel-calculator__field">
				<span class="fuel-calculator__label">Calcular por</span>
				<div class="fuel-tabs" role="group" aria-label="Calcular por">
					<button type="button" class="fuel-tab is-active" data-fuel-mode="distance" aria-pressed="true">Distancia</button>
					<button type="button" class="fuel-tab" data-fuel-mode="time" aria-pressed="false">Tiempo</button>
				</div>
			</div>

			<label class="fuel-calculator__field" data-fuel-field="distance">
				<span class="fuel-calculator__label">Distancia (km)</span>
				<input type="number" min="0" step="1" value="50" data-fuel-distance />
			</label>

			<label class="fuel-calculator__field" data-fuel-field="time" hidden>
				<span class="fuel-calculator__label">Tiempo (minutos)</span>
				<input type="number" min="0" step="1" value="60" data-fuel-time />
			</label>

			<label class="fuel-calculator__field">
				<span class="fuel-calculator__label">Tipo de recorrido</span>
				<select data-fuel-road>
					<option value="city">Ciudad (<?php echo esc_html( $profile['city_speed'] ); ?> km/h)</option>
					<option value="route">Ruta (<?php echo esc_html( $profile['route_speed'] ); ?> km/h)</option>
					<option value="custom">Velocidad personalizada</option>
				</select>
			</label>

			<label class="fuel-calculator__field" data-fuel-field="speed" hidden>
				<span class="fuel-calculator__label">Velocidad promedio (km/h)</span>
				<input type="number" min="5" step="1" value="60" data-fuel-speed />
			</label>

			<label class="fuel-calculator__field">
				<span class="fuel-calculator__label">Precio del galón (<?php echo esc_html( $currency ); ?>)</span>
				<input type="number" min="0" step="0.01" value="<?php echo $price > 0 ? esc_attr( $price ) : ''; ?>" placeholder="Ej. 17.00" data-fuel-price />
			</label>
		</div>

		<div class="fuel-results" aria-live="polite" aria-atomic="true">
			<div class="fuel-result"><span>Combustible</span><strong data-fuel-output="fuel">—</strong></div>
			<div class="fuel-result"><span>Costo estimado</span><strong data-fuel-output="cost">—</strong></div>
			<div class="fuel-result"><span>Distancia</span><strong data-fuel-output="distance">—</strong></div>
			<div class="fuel-result"><span>Tiempo</span><strong data-fuel-output="time">—</strong></div>
			<div class="fuel-result"><span>Rendimiento estimado</span><strong data-fuel-output="efficiency">—</strong></div>
		</div>

		<p class="fuel-calculator__note">Cálculo referencial basado en la cilindrada y el rendimiento declarado. El consumo real depende del estilo de conducción, carga, tráfico y estado de la motocicleta.</p>
	</div>
	<?php
}

/**
 * Preguntas frecuentes de soluciones para empresas e instituciones.
 *
 * @return array<int,array{question:string,answer:string}>
 */
function motopart_institutional_faqs() {
	return array(
		array(
			'question' => '¿Qué motocicletas se pueden utilizar para flotas empresariales?',
			'answer'   => 'La elección depende de la actividad, el recorrido, la frecuencia de uso, la carga y las condiciones de operación. En MOTOPART TOTO se pueden evaluar alternativas Yamaha y sus configuraciones de acuerdo con las necesidades del proyecto.',
		),
		array(
			'question' => '¿Se pueden equipar motocicletas para Serenazgo municipal?',
			'answer'   => 'Se pueden evaluar configuraciones para vigilancia y patrullaje municipal, considerando accesorios como luces, sistemas de señalización, maleteros, defensas y otros elementos, según compatibilidad y requerimientos aplicables.',
		),
		array(
			'question' => '¿MOTOPART TOTO atiende solicitudes de cotización para instituciones?',
			'answer'   => 'La sección institucional está pensada para recibir requerimientos de municipalidades, empresas e instituciones interesadas en motocicletas y equipamiento. La solicitud puede incluir cantidad de unidades, características y documentos técnicos.',
		),
		array(
			'question' => '¿Se puede solicitar una cotización para una flota de motocicletas?',
			'answer'   => 'Sí. El formulario puede recoger la cantidad de unidades, tipo de operación, ubicación, modelos de interés y equipamiento requerido para evaluar una propuesta comercial.',
		),
		array(
			'question' => '¿Qué información debo enviar para cotizar motocicletas para una institución?',
			'answer'   => 'Es recomendable indicar la institución, cantidad de unidades, ciudad de operación, uso previsto, características deseadas y, cuando corresponda, adjuntar los Términos de Referencia o especificaciones técnicas.',
		),
	);
}

/**
 * Formatea una fecha almacenada como Y-m-d.
 *
 * @param string $date   Fecha.
 * @param string $format Formato.
 * @return string
 */
function motopart_format_date( $date, $format = 'j \d\e F \d\e Y' ) {
	$date = trim( (string) $date );

	if ( '' === $date ) {
		return '';
	}

	$timestamp = strtotime( $date );

	if ( ! $timestamp ) {
		return $date;
	}

	return date_i18n( $format, $timestamp );
}

/**
 * Comprueba si una promoción está vigente.
 *
 * @param int $post_id ID.
 * @return bool
 */
function motopart_promotion_is_active( $post_id ) {
	$estado = motopart_meta_value( $post_id, 'estado', 'activa' );

	if ( 'activa' !== $estado ) {
		return false;
	}

	$today = current_time( 'Y-m-d' );
	$start = motopart_meta_value( $post_id, 'fecha_inicio', '' );
	$end   = motopart_meta_value( $post_id, 'fecha_fin', '' );

	if ( $start && $start > $today ) {
		return false;
	}

	if ( $end && $end < $today ) {
		return false;
	}

	return true;
}

/**
 * Ordena publicaciones por el campo de orden y fecha.
 *
 * @param WP_Post[] $posts Publicaciones.
 * @return WP_Post[]
 */
function motopart_sort_by_order( $posts ) {
	usort(
		$posts,
		function ( $a, $b ) {
			$order_a = (int) get_post_meta( $a->ID, '_motopart_orden', true );
			$order_b = (int) get_post_meta( $b->ID, '_motopart_orden', true );

			$order_a = $order_a ? $order_a : 9999;
			$order_b = $order_b ? $order_b : 9999;

			if ( $order_a === $order_b ) {
				return strcmp( $b->post_date, $a->post_date );
			}

			return $order_a <=> $order_b;
		}
	);

	return $posts;
}

/**
 * Devuelve motocicletas ordenadas.
 *
 * @param int  $limit         Límite.
 * @param bool $featured_only Solo destacadas.
 * @param int  $segment_id    Segmento.
 * @return WP_Post[]
 */
function motopart_get_motos( $limit = 6, $featured_only = false, $segment_id = 0 ) {
	$args = array(
		'post_type'      => 'motocicleta',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
	);

	if ( $featured_only ) {
		$args['meta_query'] = array(
			array(
				'key'   => '_motopart_destacado',
				'value' => '1',
			),
		);
	}

	if ( $segment_id ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'segmento',
				'field'    => 'term_id',
				'terms'    => (int) $segment_id,
			),
		);
	}

	$query = new WP_Query( $args );
	$posts = motopart_sort_by_order( $query->posts );

	if ( $limit > 0 ) {
		$posts = array_slice( $posts, 0, $limit );
	}

	return $posts;
}

/**
 * Devuelve promociones vigentes.
 *
 * @param int $limit Límite.
 * @return WP_Post[]
 */
function motopart_get_promotions( $limit = 6 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'promocion',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		)
	);

	$posts = array_values(
		array_filter(
			$query->posts,
			function ( $post ) {
				return motopart_promotion_is_active( $post->ID );
			}
		)
	);

	$posts = motopart_sort_by_order( $posts );

	if ( $limit > 0 ) {
		$posts = array_slice( $posts, 0, $limit );
	}

	return $posts;
}

/**
 * Devuelve promociones finalizadas o inactivas.
 *
 * @param int $limit Límite.
 * @return WP_Post[]
 */
function motopart_get_past_promotions( $limit = 6 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'promocion',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		)
	);

	$posts = array_values(
		array_filter(
			$query->posts,
			function ( $post ) {
				return ! motopart_promotion_is_active( $post->ID );
			}
		)
	);

	if ( $limit > 0 ) {
		$posts = array_slice( $posts, 0, $limit );
	}

	return $posts;
}

/**
 * Devuelve eventos ordenados por fecha.
 *
 * @param int  $limit    Límite.
 * @param bool $upcoming Próximos o pasados.
 * @return WP_Post[]
 */
function motopart_get_events( $limit = 6, $upcoming = true ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'evento',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		)
	);

	$today = current_time( 'Y-m-d' );
	$posts = array();

	foreach ( $query->posts as $post ) {
		$estado = motopart_meta_value( $post->ID, 'estado_evento', 'proximo' );
		$fecha  = motopart_meta_value( $post->ID, 'fecha', '' );

		if ( $upcoming ) {
			$is_future = empty( $fecha ) || $fecha >= $today;
			if ( 'proximo' === $estado && $is_future ) {
				$posts[] = $post;
			}
		} else {
			$is_past = $fecha && $fecha < $today;
			if ( 'finalizado' === $estado || $is_past ) {
				$posts[] = $post;
			}
		}
	}

	usort(
		$posts,
		function ( $a, $b ) use ( $upcoming ) {
			$date_a = motopart_meta_value( $a->ID, 'fecha', '' );
			$date_b = motopart_meta_value( $b->ID, 'fecha', '' );

			if ( $date_a === $date_b ) {
				return 0;
			}

			if ( $upcoming ) {
				return $date_a < $date_b ? -1 : 1;
			}

			return $date_a > $date_b ? -1 : 1;
		}
	);

	if ( $limit > 0 ) {
		$posts = array_slice( $posts, 0, $limit );
	}

	return $posts;
}

/**
 * Devuelve proyectos.
 *
 * @param int    $limit    Límite.
 * @param string $category Slug de categoría de proyecto.
 * @return WP_Post[]
 */
function motopart_get_projects( $limit = 6, $category = '' ) {
	$args = array(
		'post_type'      => 'proyecto',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
	);

	if ( $category ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'categoria_proyecto',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	$query = new WP_Query( $args );
	$posts = motopart_sort_by_order( $query->posts );

	if ( $limit > 0 ) {
		$posts = array_slice( $posts, 0, $limit );
	}

	return $posts;
}

/**
 * Devuelve publicaciones sociales.
 *
 * @param int $limit Límite.
 * @return WP_Post[]
 */
function motopart_get_social_posts( $limit = 3 ) {
	$query = new WP_Query(
		array(
			'post_type'      => 'publicacion',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);

	return $query->posts;
}

/**
 * Devuelve motocicletas relacionadas.
 *
 * @param int $post_id ID.
 * @param int $limit   Límite.
 * @return WP_Post[]
 */
function motopart_related_motos( $post_id, $limit = 3 ) {
	$terms = wp_get_post_terms( $post_id, 'segmento', array( 'fields' => 'ids' ) );
	$args  = array(
		'post_type'      => 'motocicleta',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'post__not_in'   => array( (int) $post_id ),
	);

	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'segmento',
				'field'    => 'term_id',
				'terms'    => $terms,
			),
		);
	}

	$query = new WP_Query( $args );
	$posts = motopart_sort_by_order( $query->posts );

	return array_slice( $posts, 0, $limit );
}

/**
 * Devuelve los términos de segmento.
 *
 * @return WP_Term[]
 */
function motopart_get_segments() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'segmento',
			'hide_empty' => false,
		)
	);

	if ( is_wp_error( $terms ) ) {
		return array();
	}

	// Mismo orden que el menú de motos de Yamaha Motor Perú.
	$order = array_flip( array( 'scooter', 'street', 'todo-terreno', 'mt-series', 'super-sport', 'super-touring', 'cross-enduro' ) );

	usort(
		$terms,
		function ( $a, $b ) use ( $order ) {
			$pos_a = isset( $order[ $a->slug ] ) ? $order[ $a->slug ] : 99;
			$pos_b = isset( $order[ $b->slug ] ) ? $order[ $b->slug ] : 99;

			return $pos_a === $pos_b ? strcmp( $a->name, $b->name ) : $pos_a <=> $pos_b;
		}
	);

	return $terms;
}

/**
 * Indica si hay datos de contacto configurados.
 *
 * @return bool
 */
function motopart_has_contact_config() {
	if ( function_exists( 'motopart_has_contact_data' ) ) {
		return motopart_has_contact_data();
	}

	foreach ( array( 'phone', 'whatsapp', 'email', 'address' ) as $key ) {
		if ( '' !== (string) motopart_opt( $key, '' ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Indica si el visitante puede ver contenido pendiente (administradores/editores).
 *
 * @return bool
 */
function motopart_is_preview() {
	return current_user_can( 'edit_posts' );
}

/**
 * Imprime un aviso de contenido pendiente solo para editores.
 *
 * @param string $message Mensaje.
 */
function motopart_pending_notice( $message = 'Contenido en preparación. Añade elementos desde el administrador de WordPress.' ) {
	if ( ! motopart_is_preview() ) {
		return;
	}

	echo '<p class="pending-notice">' . esc_html( $message ) . '</p>';
}

/**
 * Imprime la cabecera de una sección con etiqueta, título e introducción.
 *
 * @param string $eyebrow     Etiqueta superior.
 * @param string $title       Título.
 * @param string $intro       Introducción.
 * @param string $link_url    Enlace opcional.
 * @param string $link_label  Texto del enlace.
 */
function motopart_section_head( $eyebrow, $title, $intro = '', $link_url = '', $link_label = '' ) {
	?>
	<div class="section-head">
		<div class="section-head__text">
			<?php if ( $eyebrow ) : ?>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $intro ) : ?>
				<p class="section-intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $link_url && $link_label ) : ?>
			<a class="link-arrow" href="<?php echo esc_url( $link_url ); ?>">
				<?php echo esc_html( $link_label ); ?>
				<?php motopart_icon( 'arrow-right' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Devuelve la etiqueta legible de una plataforma.
 *
 * @param string $platform Plataforma.
 * @return string
 */
function motopart_platform_label( $platform ) {
	$labels = array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'tiktok'    => 'TikTok',
		'youtube'   => 'YouTube',
	);

	return isset( $labels[ $platform ] ) ? $labels[ $platform ] : ucfirst( (string) $platform );
}

/**
 * Paginación del tema.
 */
function motopart_pagination() {
	$args = array(
		'mid_size'  => 1,
		'prev_text' => motopart_get_icon( 'chevron-right', 'icon--flip' ) . '<span>Anterior</span>',
		'next_text' => '<span>Siguiente</span>' . motopart_get_icon( 'chevron-right' ),
		'class'     => 'pagination',
	);

	if ( ! empty( $_GET['segmento'] ) ) {
		$args['add_args'] = array( 'segmento' => sanitize_title( wp_unslash( $_GET['segmento'] ) ) );
	}

	if ( ! empty( $_GET['categoria'] ) ) {
		$args['add_args'] = array( 'categoria' => sanitize_title( wp_unslash( $_GET['categoria'] ) ) );
	}

	the_posts_pagination( $args );
}

/**
 * Imprime migas de pan simples.
 *
 * @param string $current Texto actual.
 */
function motopart_breadcrumbs( $current = '' ) {
	?>
	<nav class="breadcrumbs" aria-label="Ruta de navegación">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a>
		<span aria-hidden="true">/</span>
		<span aria-current="page"><?php echo esc_html( $current ? $current : get_the_title() ); ?></span>
	</nav>
	<?php
}
