<?php
/**
 * Sincronización del catálogo de motocicletas con Yamaha Motor Perú.
 *
 * Descarga el menú de motos y cada ficha de producto de yamaha-motor.com.pe,
 * extrae precio en dólares, categoría, textos, especificaciones, colores e
 * imágenes, y crea o actualiza las motocicletas del catálogo local.
 *
 * El precio se guarda como número en `_motopart_precio_usd`. No se importan
 * precios en soles ni el tipo de cambio referencial (TCR).
 *
 * Uso:
 *   wp motopart sync-yamaha --dry-run
 *   wp motopart sync-yamaha
 *   wp motopart sync-yamaha --skip-media --only=600010,600033
 *   wp motopart sync-yamaha --cache-dir=C:\ruta\cache
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL base del sitio de Yamaha Motor Perú.
 *
 * @return string
 */
function motopart_yamaha_base_url() {
	return 'https://www.yamaha-motor.com.pe';
}

/**
 * Categorías del menú de Yamaha que se traducen a nombres visibles.
 *
 * @return array<string,string>
 */
function motopart_yamaha_categories_map() {
	return array(
		'Scooter'        => 'Scooter',
		'Street'         => 'Street',
		'Todo Terreno'   => 'Todo Terreno',
		'MT'             => 'MT Series',
		'Super Sport'    => 'Super Sport',
		'Super Touring'  => 'Super Touring',
		'Cross / Enduro' => 'Cross / Enduro',
	);
}

/**
 * Descarga una URL con cabeceras de navegador.
 *
 * @param string $url URL.
 * @return string|WP_Error
 */
function motopart_yamaha_http_get( $url ) {
	$response = wp_remote_get(
		$url,
		array(
			'timeout'     => 45,
			'redirection' => 5,
			'user-agent'  => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
			'headers'     => array(
				'Accept'          => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
				'Accept-Language' => 'es-PE,es;q=0.9,en;q=0.8',
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return $response;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( 200 !== $code ) {
		return new WP_Error( 'motopart_yamaha_http', sprintf( 'HTTP %d al descargar %s', $code, $url ) );
	}

	return (string) wp_remote_retrieve_body( $response );
}

/**
 * Descarga una página usando caché local opcional.
 *
 * @param string $url        URL.
 * @param string $cache_file Ruta de caché (vacía para no usar caché).
 * @return string|WP_Error
 */
function motopart_yamaha_get_html( $url, $cache_file = '' ) {
	if ( '' !== $cache_file && file_exists( $cache_file ) && filesize( $cache_file ) > 0 ) {
		$cached = file_get_contents( $cache_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		return false === $cached ? new WP_Error( 'motopart_yamaha_cache', 'No se pudo leer la caché ' . $cache_file ) : (string) $cached;
	}

	$html = motopart_yamaha_http_get( $url );
	if ( is_wp_error( $html ) ) {
		return $html;
	}

	if ( '' !== $cache_file ) {
		wp_mkdir_p( dirname( $cache_file ) );
		file_put_contents( $cache_file, $html ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	return $html;
}

/**
 * Extrae las filas del payload RSC de Next.js.
 *
 * @param string $html HTML de la ficha.
 * @return array<string,mixed>
 */
function motopart_yamaha_extract_rsc_rows( $html ) {
	$rows = array();

	if ( ! preg_match_all( '/self\.__next_f\.push\(\[1,"(.*?)"\]\)<\/script>/s', $html, $matches ) ) {
		return $rows;
	}

	$stream = '';
	foreach ( $matches[1] as $chunk ) {
		$decoded = json_decode( '"' . $chunk . '"' );
		if ( is_string( $decoded ) ) {
			$stream .= $decoded;
		}
	}

	foreach ( explode( "\n", $stream ) as $line ) {
		if ( preg_match( '/^([0-9a-f]+):(.*)$/s', $line, $parts ) ) {
			$rows[ $parts[1] ] = json_decode( $parts[2], true );
		}
	}

	return $rows;
}

/**
 * Busca un nodo en una estructura anidada.
 *
 * @param mixed    $node     Nodo.
 * @param callable $callback Devuelve el valor buscado o null.
 * @return mixed
 */
function motopart_yamaha_deep_find( $node, $callback ) {
	if ( ! is_array( $node ) ) {
		return null;
	}

	$result = call_user_func( $callback, $node );
	if ( null !== $result ) {
		return $result;
	}

	foreach ( $node as $value ) {
		if ( is_array( $value ) ) {
			$result = motopart_yamaha_deep_find( $value, $callback );
			if ( null !== $result ) {
				return $result;
			}
		}
	}

	return null;
}

/**
 * Extrae las categorías de motos y sus modelos desde la portada de Yamaha.
 *
 * @param string $html HTML de la portada.
 * @return array<int,array<string,string>>
 */
function motopart_yamaha_parse_catalog( $html ) {
	$items   = array();
	$allowed = motopart_yamaha_categories_map();
	$raw     = str_replace( '\\"', '"', $html );

	$pattern = '/\{"id":\d+,"label":"([^"]*)","href":null,"customLabel":"Todos los modelos \*\*([^*]+)\*\*","submenu":(\[.*?\])\}/s';

	if ( ! preg_match_all( $pattern, $raw, $blocks, PREG_SET_ORDER ) ) {
		return $items;
	}

	foreach ( $blocks as $block ) {
		$label = trim( $block[2] );
		if ( ! isset( $allowed[ $label ] ) ) {
			continue;
		}

		$category = $allowed[ $label ];
		$submenu  = json_decode( $block[3], true );
		if ( ! is_array( $submenu ) ) {
			continue;
		}

		foreach ( $submenu as $entry ) {
			$href = isset( $entry['href'] ) ? (string) $entry['href'] : '';
			if ( '' === $href || ! preg_match( '#^/([a-z0-9\-]+)-(\d{6})$#', $href, $match ) ) {
				continue;
			}

			$items[] = array(
				'category' => $category,
				'label'    => trim( (string) $entry['label'] ),
				'href'     => $href,
				'url'      => motopart_yamaha_base_url() . $href,
				'id'       => $match[2],
				'slug'     => $match[1],
				'subtitle' => trim( (string) ( $entry['subtitle'] ?? '' ) ),
			);
		}
	}

	return $items;
}

/**
 * Parsea una ficha de producto de Yamaha.
 *
 * @param string $html HTML de la ficha.
 * @param string $url  URL de la ficha.
 * @return array<string,mixed>|WP_Error
 */
function motopart_yamaha_parse_product( $html, $url ) {
	$rows    = motopart_yamaha_extract_rsc_rows( $html );
	$product = null;

	foreach ( $rows as $row ) {
		$product = motopart_yamaha_deep_find(
			$row,
			function ( $node ) {
				return ( isset( $node['productId'], $node['productCustomProperties'], $node['productImages'] ) ) ? $node : null;
			}
		);
		if ( $product ) {
			break;
		}
	}

	if ( ! $product ) {
		return new WP_Error( 'motopart_yamaha_no_product', 'La ficha no contiene datos de producto: ' . $url );
	}

	// Título visible (h1); el displayName de la API a veces omite "DELUXE".
	$title = '';
	if ( preg_match( '/<h1[^>]*>(.*?)<\/h1>/su', $html, $title_match ) ) {
		$title = trim( html_entity_decode( wp_strip_all_tags( $title_match[1] ), ENT_QUOTES, 'UTF-8' ) );
	}
	if ( '' === $title ) {
		$title = trim( (string) $product['displayName'] );
	}

	// Descripción de portada de la ficha.
	$intro_row = null;
	foreach ( $rows as $row ) {
		$intro_row = motopart_yamaha_deep_find(
			$row,
			function ( $node ) {
				return ( isset( $node['description'], $node['title'] ) && array_key_exists( 'imageSrc', $node ) ) ? $node : null;
			}
		);
		if ( $intro_row ) {
			break;
		}
	}

	$intro = $intro_row ? trim( (string) $intro_row['description'] ) : '';
	if ( '' === $intro ) {
		$intro = trim( (string) ( $product['description'] ?? '' ) );
	}

	$sentences   = preg_split( '/(?<=[.!?])\s+/u', $intro, 2 );
	$short       = isset( $sentences[0] ) ? trim( $sentences[0] ) : '';
	if ( mb_strlen( $short ) > 190 ) {
		$short = rtrim( mb_substr( $short, 0, 187 ) ) . '…';
	}

	// Características destacadas (tarjetas de la sección de diseño).
	$cards = null;
	foreach ( $rows as $row ) {
		$cards = motopart_yamaha_deep_find(
			$row,
			function ( $node ) {
				return ( isset( $node['cards'] ) && is_array( $node['cards'] ) ) ? $node['cards'] : null;
			}
		);
		if ( $cards ) {
			break;
		}
	}

	$features = array();
	if ( is_array( $cards ) ) {
		foreach ( $cards as $card ) {
			if ( ! empty( $card['title'] ) ) {
				$features[] = trim( (string) $card['title'] );
			}
		}
	}

	// Galería "Conoce más".
	$gallery = array();
	foreach ( $rows as $row ) {
		$images = motopart_yamaha_deep_find(
			$row,
			function ( $node ) {
				return ( isset( $node['images'], $node['images'][0]['src'] ) && is_array( $node['images'] ) ) ? $node['images'] : null;
			}
		);
		if ( $images ) {
			foreach ( $images as $image ) {
				if ( ! empty( $image['src'] ) ) {
					$gallery[] = (string) $image['src'];
				}
			}
			break;
		}
	}

	// Colores con su foto y su código hex (los hex están en los botones del HTML).
	$colors_node = null;
	foreach ( $rows as $row ) {
		$colors_node = motopart_yamaha_deep_find(
			$row,
			function ( $node ) {
				return ( isset( $node['motorcycles']['colors'] ) && is_array( $node['motorcycles']['colors'] ) ) ? $node['motorcycles'] : null;
			}
		);
		if ( $colors_node ) {
			break;
		}
	}

	$hex_map = array();
	if ( preg_match_all( '/style="background-color:(#[0-9a-fA-F]{3,6});[^"]*"[^>]*><\/span>([^<]+)<\/button>/u', $html, $hex_matches, PREG_SET_ORDER ) ) {
		foreach ( $hex_matches as $hex_match ) {
			$hex_map[ mb_strtolower( trim( $hex_match[2] ) ) ] = strtolower( $hex_match[1] );
		}
	}

	$colors = array();
	if ( is_array( $colors_node ) ) {
		foreach ( $colors_node['colors'] as $color ) {
			$name  = trim( (string) $color['label'] );
			$key   = mb_strtolower( $name );
			$hex   = isset( $hex_map[ $key ] ) ? $hex_map[ $key ] : '#cccccc';
			$photo = ! empty( $color['photo'] ) ? (string) $color['photo'] : '';

			if ( '' === $name && '' === $photo ) {
				continue;
			}

			$colors[] = array(
				'name'  => $name,
				'hex'   => sanitize_hex_color( $hex ) ? $hex : '#cccccc',
				'photo' => $photo,
			);
		}
	}

	// Especificaciones y campos de negocio.
	$specs     = array();
	$seen      = array();
	$price     = 0.0;
	$year      = '';
	$cc        = '';

	foreach ( $product['productCustomProperties'] as $property ) {
		$value = trim( (string) ( $property['value'] ?? '' ) );
		if ( '' === $value || in_array( strtolower( $value ), array( 'none', '-' ), true ) ) {
			continue;
		}

		$label    = trim( preg_replace( '/^\[[^\]]+\]\s*/u', '', (string) $property['displayName'] ) );
		$identity = (string) ( $property['fieldIdentity'] ?? '' );

		if ( 'custom_ype_motorcyclePriceDollar' === $identity ) {
			$price = (float) str_replace( ',', '', $value );
		}

		// El cliente solo publica el precio en dólares: no se guardan soles ni TCR.
		if ( in_array( $identity, array( 'custom_ype_motorcyclePriceDollar', 'custom_ype_motorcyclePricePen', 'custom_ype_motorcyclePriceTCR' ), true ) ) {
			continue;
		}

		if ( 'custom_ype_anoModelo' === $identity ) {
			$year = $value;
		}

		if ( 'custom_ype_motorcycleEngineCapacityEngine' === $identity ) {
			$cc = $value;
		}

		if ( '' !== $label && ! isset( $seen[ $label ] ) ) {
			$seen[ $label ] = true;
			$specs[]        = array(
				'label' => str_replace( array( '|', "\r", "\n" ), array( '/', ' ', ' ' ), $label ),
				'value' => str_replace( array( '|', "\r", "\n" ), array( '/', ' ', ' ' ), $value ),
			);
		}
	}

	$featured = '';
	if ( $colors ) {
		$featured = $colors[0]['photo'];
	}
	if ( '' === $featured && ! empty( $product['productImages'][0]['fileDownload'] ) ) {
		$featured = (string) $product['productImages'][0]['fileDownload'];
	}
	if ( '' === $featured && $gallery ) {
		$featured = $gallery[0];
	}

	$warnings = array();
	if ( $price <= 0 ) {
		$warnings[] = 'sin precio USD';
	}
	if ( '' === $cc ) {
		$warnings[] = 'sin cilindrada';
	}
	if ( ! $colors ) {
		$warnings[] = 'sin colores';
	}
	if ( '' === $intro ) {
		$warnings[] = 'sin descripción';
	}

	return array(
		'id'           => (string) $product['productId'],
		'title'        => $title,
		'url'          => $url,
		'intro'        => $intro,
		'short'        => $short,
		'description'  => trim( (string) ( $product['description'] ?? '' ) ),
		'price'        => $price,
		'cilindrada'   => $cc,
		'anio'         => $year,
		'specs'        => $specs,
		'features'     => $features,
		'colors'       => $colors,
		'gallery'      => $gallery,
		'featured'     => $featured,
		'warnings'     => $warnings,
	);
}

/**
 * Busca la motocicleta local asociada a un producto de Yamaha.
 *
 * @param string $yamaha_id ID de producto Yamaha.
 * @param string $slug      Slug base del producto.
 * @return int ID local o 0.
 */
function motopart_yamaha_find_existing_post( $yamaha_id, $slug ) {
	$found = get_posts(
		array(
			'post_type'      => 'motocicleta',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_motopart_yamaha_id',
			'meta_value'     => (string) $yamaha_id,
		)
	);

	if ( $found ) {
		return (int) $found[0];
	}

	// Productos existentes antes de la sincronización.
	$legacy = apply_filters(
		'motopart_yamaha_legacy_slugs',
		array(
			'600010' => 'mt-03',
			'600033' => 'fzs-4-0-abs-deluxe',
		)
	);

	if ( isset( $legacy[ $yamaha_id ] ) ) {
		$post = get_page_by_path( $legacy[ $yamaha_id ], OBJECT, 'motocicleta' );
		if ( $post ) {
			return (int) $post->ID;
		}
	}

	$post = get_page_by_path( $slug, OBJECT, 'motocicleta' );
	return $post ? (int) $post->ID : 0;
}

/**
 * Descarga una imagen remota y la registra en la Biblioteca de Medios.
 *
 * Reutiliza la misma imagen si ya fue descargada antes.
 *
 * @param string $url     URL de la imagen.
 * @param int    $post_id Publicación a la que se adjunta.
 * @param string $alt     Texto alternativo.
 * @return int|WP_Error ID del adjunto.
 */
function motopart_yamaha_import_image( $url, $post_id, $alt = '' ) {
	if ( '' === $url ) {
		return new WP_Error( 'motopart_yamaha_image', 'URL de imagen vacía' );
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_motopart_yamaha_source',
			'meta_value'     => esc_url_raw( $url ),
		)
	);

	if ( $existing ) {
		$attachment_id = (int) $existing[0];
		$file          = get_attached_file( $attachment_id );
		if ( $file && file_exists( $file ) ) {
			return $attachment_id;
		}
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = download_url( $url, 60 );
	if ( is_wp_error( $tmp ) ) {
		return $tmp;
	}

	$path     = wp_parse_url( $url, PHP_URL_PATH );
	$filename = sanitize_file_name( basename( (string) $path ) );
	if ( '' === $filename ) {
		$filename = 'yamaha-' . md5( $url ) . '.jpg';
	}

	$file_array = array(
		'name'     => $filename,
		'tmp_name' => $tmp,
	);

	$attachment_id = media_handle_sideload( $file_array, (int) $post_id, $alt );
	if ( is_wp_error( $attachment_id ) ) {
		if ( file_exists( $tmp ) ) {
			@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		}
		return $attachment_id;
	}

	update_post_meta( $attachment_id, '_motopart_yamaha_source', esc_url_raw( $url ) );
	if ( '' !== $alt ) {
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $alt ) );
	}

	return (int) $attachment_id;
}

/**
 * Elimina los segmentos antiguos que hayan quedado sin motocicletas.
 *
 * @return array<string> Slugs eliminados.
 */
function motopart_yamaha_cleanup_legacy_terms() {
	$deleted = array();
	$legacy  = array( 'urbana', 'sport', 'naked', 'doble-proposito' );

	foreach ( $legacy as $slug ) {
		$term = get_term_by( 'slug', $slug, 'segmento' );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}

		wp_update_term_count_now( array( (int) $term->term_id ), 'segmento' );
		clean_term_cache( (int) $term->term_id, 'segmento' );
		$fresh = get_term( (int) $term->term_id, 'segmento' );

		if ( $fresh && ! is_wp_error( $fresh ) && 0 === (int) $fresh->count ) {
			$result = wp_delete_term( (int) $fresh->term_id, 'segmento' );
			if ( true === $result ) {
				$deleted[] = $slug;
			}
		}
	}

	return $deleted;
}


/**
 * Resumen legible de un producto parseado.
 *
 * @param array $product Producto.
 * @param array $item    Entrada del catálogo.
 * @return string
 */
function motopart_yamaha_product_summary( $product, $item ) {
	return sprintf(
		'%s [%s] %s — %s%s%s',
		$product['title'],
		$item['category'],
		$product['price'] > 0 ? motopart_format_price_usd( $product['price'] ) : 'sin precio',
		count( $product['specs'] ) . ' specs',
		count( $product['colors'] ) ? ', ' . count( $product['colors'] ) . ' colores' : '',
		count( $product['gallery'] ) ? ', ' . min( 4, count( $product['gallery'] ) ) . ' imágenes de galería' : ''
	);
}

/**
 * Crea o actualiza una motocicleta con los datos parseados de Yamaha.
 *
 * @param array $product Producto parseado.
 * @param array $item    Entrada del catálogo (category, slug, url, id, label).
 * @param int   $order   Orden de presentación.
 * @param array $args    Opciones: skip_media (bool), existing_id (int|null).
 * @return array<string,mixed>|WP_Error
 */
function motopart_yamaha_upsert_product( $product, $item, $order, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'skip_media'  => false,
			'existing_id' => null,
		)
	);

	$warnings    = array();
	$existing_id = null === $args['existing_id'] ? motopart_yamaha_find_existing_post( $product['id'], $item['slug'] ) : (int) $args['existing_id'];
	$postarr     = array(
		'post_type'    => 'motocicleta',
		'post_status'  => 'publish',
		'post_title'   => $product['title'],
		'post_content' => $product['intro'],
		'post_excerpt' => $product['short'],
		'menu_order'   => $order,
	);

	if ( $existing_id ) {
		$postarr['ID'] = $existing_id;
		$result        = wp_update_post( $postarr, true );
		$action        = 'updated';
	} else {
		$postarr['post_name'] = $item['slug'];
		$result               = wp_insert_post( $postarr, true );
		$action               = 'created';
	}

	if ( is_wp_error( $result ) || ! $result ) {
		return new WP_Error( 'motopart_yamaha_save', 'No se pudo guardar en WordPress.' );
	}

	$post_id = (int) $result;

	// Categoría (segmento).
	$term = term_exists( $item['category'], 'segmento' );
	if ( ! $term ) {
		$term = wp_insert_term( $item['category'], 'segmento' );
	}
	if ( ! is_wp_error( $term ) ) {
		$term_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		wp_set_object_terms( $post_id, array( $term_id ), 'segmento', false );
	} else {
		$warnings[] = sprintf( 'No se pudo asignar la categoría %s.', $item['category'] );
	}

	// Metadatos del catálogo y del precio.
	update_post_meta( $post_id, '_motopart_yamaha_id', $product['id'] );
	update_post_meta( $post_id, '_motopart_yamaha_url', esc_url_raw( $item['url'] ) );
	update_post_meta( $post_id, '_motopart_yamaha_sync_at', current_time( 'mysql', true ) );
	update_post_meta( $post_id, '_motopart_orden', $order );
	update_post_meta( $post_id, '_motopart_cilindrada', sanitize_text_field( $product['cilindrada'] ) );
	update_post_meta( $post_id, '_motopart_descripcion_corta', sanitize_textarea_field( $product['short'] ) );

	if ( $product['price'] > 0 ) {
		update_post_meta( $post_id, '_motopart_precio_usd', $product['price'] );
	}

	if ( ! empty( $product['anio'] ) ) {
		update_post_meta( $post_id, '_motopart_yamaha_anio', sanitize_text_field( $product['anio'] ) );
	}

	if ( $product['features'] ) {
		update_post_meta( $post_id, '_motopart_caracteristicas', implode( "\n", $product['features'] ) );
	}

	if ( $product['specs'] ) {
		$lines = array();
		foreach ( $product['specs'] as $spec ) {
			$lines[] = $spec['label'] . ' | ' . $spec['value'];
		}
		update_post_meta( $post_id, '_motopart_especificaciones', implode( "\n", $lines ) );
	}

	// Imágenes: colores, galería e imagen principal.
	if ( ! $args['skip_media'] ) {
		$color_rows = array();
		$thumb_id   = 0;

		foreach ( $product['colors'] as $color ) {
			$attachment_id = 0;
			if ( '' !== $color['photo'] ) {
				$imported = motopart_yamaha_import_image( $color['photo'], $post_id, $product['title'] . ' ' . $color['name'] );
				if ( is_wp_error( $imported ) ) {
					$warnings[] = sprintf( 'No se pudo descargar la imagen del color %s (%s).', $color['name'], $imported->get_error_message() );
				} else {
					$attachment_id = (int) $imported;
				}
			}

			$color_rows[] = array(
				'name'  => $color['name'],
				'hex'   => $color['hex'],
				'image' => $attachment_id,
			);

			if ( ! $thumb_id && $attachment_id ) {
				$thumb_id = $attachment_id;
			}
		}

		if ( $color_rows ) {
			update_post_meta( $post_id, '_motopart_colores', wp_json_encode( $color_rows ) );
		}

		$gallery_ids = array();
		foreach ( array_slice( $product['gallery'], 0, 4 ) as $position => $image_url ) {
			$imported = motopart_yamaha_import_image( $image_url, $post_id, $product['title'] . ' ' . ( $position + 1 ) );
			if ( is_wp_error( $imported ) ) {
				$warnings[] = sprintf( 'No se pudo descargar una imagen de galería (%s).', $imported->get_error_message() );
			} else {
				$gallery_ids[] = (int) $imported;
			}
		}

		if ( $gallery_ids ) {
			update_post_meta( $post_id, '_motopart_galeria', implode( ',', $gallery_ids ) );
			if ( ! $thumb_id ) {
				$thumb_id = $gallery_ids[0];
			}
		}

		if ( $thumb_id ) {
			set_post_thumbnail( $post_id, $thumb_id );
		}
	}

	return array(
		'action'   => $action,
		'post_id'  => $post_id,
		'warnings' => $warnings,
	);
}

/**
 * Sincroniza el catálogo completo de motos desde Yamaha Motor Perú.
 *
 * Reimporta todos los campos (textos, especificaciones, colores e imágenes) de
 * los modelos publicados. Para actualizaciones seguras usar el escaneo y las
 * funciones de importación de nuevos / actualización de precios.
 *
 * @param array<string,mixed> $args Opciones: dry_run, skip_media, cache_dir, only, limit.
 * @return array<string,mixed>|WP_Error
 */
function motopart_yamaha_sync_catalog( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'dry_run'    => false,
			'skip_media' => false,
			'cache_dir'  => '',
			'only'       => array(),
			'limit'      => 0,
		)
	);

	$dry_run    = ! empty( $args['dry_run'] );
	$skip_media = ! empty( $args['skip_media'] );
	$cache_dir  = trim( (string) $args['cache_dir'] );
	$only       = array_map( 'strval', (array) $args['only'] );
	$limit      = absint( $args['limit'] );

	$log      = array();
	$warnings = array();
	$created  = 0;
	$updated  = 0;
	$skipped  = 0;
	$index    = 0;

	$home_cache = '' !== $cache_dir ? trailingslashit( $cache_dir ) . '_home.html' : '';
	$home_html  = motopart_yamaha_get_html( motopart_yamaha_base_url() . '/', $home_cache );
	if ( is_wp_error( $home_html ) ) {
		return $home_html;
	}

	$catalog = motopart_yamaha_parse_catalog( $home_html );
	if ( ! $catalog ) {
		return new WP_Error( 'motopart_yamaha_catalog', 'No se encontraron categorías de motos en la portada de Yamaha.' );
	}

	$log[] = sprintf( 'Catálogo Yamaha: %d modelos de motos en %d categorías.', count( $catalog ), count( motopart_yamaha_categories_map() ) );

	foreach ( $catalog as $item ) {
		$index++;

		if ( $only && ! in_array( (string) $item['id'], $only, true ) ) {
			continue;
		}

		if ( $limit > 0 && ( $created + $updated + $skipped ) >= $limit ) {
			break;
		}

		$url        = $item['url'];
		$cache_file = '' !== $cache_dir ? trailingslashit( $cache_dir ) . $item['id'] . '.html' : '';
		$html       = motopart_yamaha_get_html( $url, $cache_file );

		if ( is_wp_error( $html ) ) {
			$warnings[] = sprintf( '%s (%s): %s', $item['label'], $item['id'], $html->get_error_message() );
			$skipped++;
			continue;
		}

		$product = motopart_yamaha_parse_product( $html, $url );
		if ( is_wp_error( $product ) ) {
			$warnings[] = sprintf( '%s (%s): %s', $item['label'], $item['id'], $product->get_error_message() );
			$skipped++;
			continue;
		}

		foreach ( $product['warnings'] as $warning ) {
			$warnings[] = sprintf( '%s (%s): %s', $product['title'], $product['id'], $warning );
		}

		if ( '' === $cache_file ) {
			usleep( 300000 );
		}

		$summary = motopart_yamaha_product_summary( $product, $item );

		if ( $dry_run ) {
			$log[] = '[dry-run] ' . $summary;
			$updated++;
			continue;
		}

		$result = motopart_yamaha_upsert_product(
			$product,
			$item,
			$index,
			array(
				'skip_media'  => $skip_media,
				'existing_id' => null,
			)
		);

		if ( is_wp_error( $result ) ) {
			$warnings[] = sprintf( '%s (%s): %s', $product['title'], $product['id'], $result->get_error_message() );
			$skipped++;
			continue;
		}

		foreach ( $result['warnings'] as $warning ) {
			$warnings[] = sprintf( '%s (%s): %s', $product['title'], $product['id'], $warning );
		}

		if ( 'updated' === $result['action'] ) {
			$updated++;
			$action = 'Actualizado';
		} else {
			$created++;
			$action = 'Creado';
		}

		$log[] = sprintf( '%s #%d: %s', $action, $result['post_id'], $summary );
	}

	if ( ! $dry_run ) {
		$deleted = motopart_yamaha_cleanup_legacy_terms();
		if ( $deleted ) {
			$log[] = 'Segmentos antiguos eliminados: ' . implode( ', ', $deleted );
		}
	}

	return array(
		'log'      => $log,
		'warnings' => $warnings,
		'created'  => $created,
		'updated'  => $updated,
		'skipped'  => $skipped,
		'dry_run'  => $dry_run,
	);
}

/**
 * Revisa el catálogo de Yamaha sin modificar el sitio.
 *
 * Devuelve los modelos nuevos, los cambios de precio, los modelos que ya no
 * aparecen en Yamaha y las fichas que no se pudieron leer. No guarda el
 * resultado en un transient salvo que `store` sea verdadero.
 *
 * @param array<string,mixed> $args Opciones: cache_dir, only, limit, store.
 * @return array<string,mixed>|WP_Error
 */
function motopart_yamaha_scan_catalog( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'cache_dir' => '',
			'only'      => array(),
			'limit'     => 0,
			'store'     => true,
		)
	);

	$cache_dir = trim( (string) $args['cache_dir'] );
	$only      = array_map( 'strval', (array) $args['only'] );
	$limit     = absint( $args['limit'] );

	$home_cache = '' !== $cache_dir ? trailingslashit( $cache_dir ) . '_home.html' : '';
	$home_html  = motopart_yamaha_get_html( motopart_yamaha_base_url() . '/', $home_cache );
	if ( is_wp_error( $home_html ) ) {
		return $home_html;
	}

	$catalog = motopart_yamaha_parse_catalog( $home_html );
	if ( ! $catalog ) {
		return new WP_Error( 'motopart_yamaha_catalog', 'No se encontraron categorías de motos en la portada de Yamaha.' );
	}

	$catalog_ids = array();
	foreach ( $catalog as $catalog_item ) {
		$catalog_ids[] = (string) $catalog_item['id'];
	}

	$items       = array();
	$warnings    = array();
	$unavailable = array();
	$index       = 0;
	$processed   = 0;

	foreach ( $catalog as $catalog_item ) {
		$index++;

		if ( $only && ! in_array( (string) $catalog_item['id'], $only, true ) ) {
			continue;
		}

		if ( $limit > 0 && $processed >= $limit ) {
			break;
		}

		$processed++;
		$url        = $catalog_item['url'];
		$cache_file = '' !== $cache_dir ? trailingslashit( $cache_dir ) . $catalog_item['id'] . '.html' : '';
		$html       = motopart_yamaha_get_html( $url, $cache_file );

		if ( '' === $cache_file ) {
			usleep( 300000 );
		}

		if ( is_wp_error( $html ) ) {
			$unavailable[] = array(
				'id'      => (string) $catalog_item['id'],
				'label'   => (string) $catalog_item['label'],
				'url'     => $url,
				'message' => $html->get_error_message(),
			);
			$warnings[]    = sprintf( '%s (%s): %s', $catalog_item['label'], $catalog_item['id'], $html->get_error_message() );
			continue;
		}

		$product = motopart_yamaha_parse_product( $html, $url );
		if ( is_wp_error( $product ) ) {
			$unavailable[] = array(
				'id'      => (string) $catalog_item['id'],
				'label'   => (string) $catalog_item['label'],
				'url'     => $url,
				'message' => $product->get_error_message(),
			);
			$warnings[]    = sprintf( '%s (%s): %s', $catalog_item['label'], $catalog_item['id'], $product->get_error_message() );
			continue;
		}

		foreach ( $product['warnings'] as $warning ) {
			$warnings[] = sprintf( '%s (%s): %s', $product['title'], $product['id'], $warning );
		}

		$existing_id  = motopart_yamaha_find_existing_post( $product['id'], $catalog_item['slug'] );
		$old_price    = $existing_id ? (float) get_post_meta( $existing_id, '_motopart_precio_usd', true ) : 0.0;
		$old_title    = $existing_id ? get_the_title( $existing_id ) : '';
		$old_category = '';

		if ( $existing_id ) {
			$terms = wp_get_post_terms( $existing_id, 'segmento', array( 'fields' => 'names' ) );
			if ( ! is_wp_error( $terms ) && $terms ) {
				$old_category = (string) $terms[0];
			}
		}

		if ( ! $existing_id ) {
			$status = 'new';
		} elseif ( $product['price'] > 0 && abs( $old_price - $product['price'] ) > 0.009 ) {
			$status = 'price_changed';
		} else {
			$status = 'unchanged';
		}

		$items[ (string) $product['id'] ] = array(
			'id'               => (string) $product['id'],
			'category'         => (string) $catalog_item['category'],
			'slug'             => (string) $catalog_item['slug'],
			'url'              => (string) $url,
			'label'            => (string) $catalog_item['label'],
			'title'            => (string) $product['title'],
			'price'            => (float) $product['price'],
			'old_price'        => (float) $old_price,
			'local_id'         => (int) $existing_id,
			'status'           => $status,
			'order'            => $index,
			'title_changed'    => $existing_id && $old_title !== $product['title'],
			'category_changed' => $existing_id && '' !== $old_category && $old_category !== $catalog_item['category'],
			'product'          => $product,
		);
	}

	// Modelos locales que ya no aparecen en el menú de Yamaha.
	$discontinued = array();
	if ( ! $only && ! $limit ) {
		$local_ids = get_posts(
			array(
				'post_type'      => 'motocicleta',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => '_motopart_yamaha_id',
			)
		);

		foreach ( $local_ids as $local_id ) {
			$yamaha_id = (string) get_post_meta( $local_id, '_motopart_yamaha_id', true );
			if ( '' === $yamaha_id ) {
				continue;
			}
			if ( ! in_array( $yamaha_id, $catalog_ids, true ) ) {
				$discontinued[] = array(
					'id'      => $yamaha_id,
					'post_id' => (int) $local_id,
					'title'   => get_the_title( $local_id ),
				);
			}
		}
	}

	$scan = array(
		'scanned_at'    => time(),
		'items'         => $items,
		'warnings'      => $warnings,
		'unavailable'   => $unavailable,
		'discontinued'  => $discontinued,
		'catalog_count' => count( $catalog ),
		'only'          => $only,
		'limit'         => $limit,
	);

	if ( ! empty( $args['store'] ) ) {
		set_transient( 'motopart_yamaha_scan', $scan, 2 * HOUR_IN_SECONDS );
		update_option( 'motopart_yamaha_last_scan', (int) $scan['scanned_at'], false );
	}

	return $scan;
}

/**
 * Importa los modelos nuevos detectados en un escaneo.
 *
 * @param array $scan         Resultado de motopart_yamaha_scan_catalog().
 * @param array $selected_ids IDs Yamaha a importar (vacío = todos los nuevos).
 * @param array $args         Opciones: skip_media, store.
 * @return array<string,mixed>
 */
function motopart_yamaha_import_new_from_scan( $scan, $selected_ids = array(), $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'skip_media' => false,
			'store'      => true,
		)
	);

	$selected_ids = array_map( 'strval', (array) $selected_ids );
	$log          = array();
	$warnings     = array();
	$count        = 0;

	if ( empty( $scan['items'] ) || ! is_array( $scan['items'] ) ) {
		return array(
			'count'    => 0,
			'log'      => array( 'No hay modelos nuevos para importar.' ),
			'warnings' => array(),
		);
	}

	foreach ( $scan['items'] as $yamaha_id => $entry ) {
		if ( 'new' !== $entry['status'] ) {
			continue;
		}
		if ( $selected_ids && ! in_array( (string) $yamaha_id, $selected_ids, true ) ) {
			continue;
		}

		$item = array(
			'category' => $entry['category'],
			'slug'     => $entry['slug'],
			'url'      => $entry['url'],
			'id'       => $entry['id'],
			'label'    => $entry['label'],
		);

		$result = motopart_yamaha_upsert_product(
			$entry['product'],
			$item,
			(int) $entry['order'],
			array(
				'skip_media'  => ! empty( $args['skip_media'] ),
				'existing_id' => 0,
			)
		);

		if ( is_wp_error( $result ) ) {
			$warnings[] = sprintf( '%s: %s', $entry['title'], $result->get_error_message() );
			continue;
		}

		foreach ( $result['warnings'] as $warning ) {
			$warnings[] = sprintf( '%s: %s', $entry['title'], $warning );
		}

		$scan['items'][ $yamaha_id ]['status']    = 'unchanged';
		$scan['items'][ $yamaha_id ]['local_id']  = (int) $result['post_id'];
		$scan['items'][ $yamaha_id ]['old_price'] = (float) $entry['price'];

		$log[] = sprintf(
			'Creado #%d: %s — %s',
			$result['post_id'],
			$entry['title'],
			motopart_format_price_usd( $entry['price'] )
		);
		$count++;
	}

	if ( ! empty( $args['store'] ) ) {
		set_transient( 'motopart_yamaha_scan', $scan, 2 * HOUR_IN_SECONDS );
	}

	return array(
		'count'    => $count,
		'log'      => $log ? $log : array( 'No se importaron modelos nuevos.' ),
		'warnings' => $warnings,
	);
}

/**
 * Aplica los cambios de precio detectados en un escaneo.
 *
 * Solo actualiza `_motopart_precio_usd` y la fecha de sincronización; no toca
 * textos, especificaciones, colores ni imágenes editadas por el cliente.
 *
 * @param array $scan         Resultado de motopart_yamaha_scan_catalog().
 * @param array $selected_ids IDs Yamaha a actualizar (vacío = todos los cambiados).
 * @param array $args         Opciones: store.
 * @return array<string,mixed>
 */
function motopart_yamaha_apply_price_updates( $scan, $selected_ids = array(), $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'store' => true,
		)
	);

	$selected_ids = array_map( 'strval', (array) $selected_ids );
	$log          = array();
	$warnings     = array();
	$count        = 0;

	if ( empty( $scan['items'] ) || ! is_array( $scan['items'] ) ) {
		return array(
			'count'    => 0,
			'log'      => array( 'No hay cambios de precio para aplicar.' ),
			'warnings' => array(),
		);
	}

	foreach ( $scan['items'] as $yamaha_id => $entry ) {
		if ( 'price_changed' !== $entry['status'] ) {
			continue;
		}
		if ( $selected_ids && ! in_array( (string) $yamaha_id, $selected_ids, true ) ) {
			continue;
		}

		$local_id = (int) $entry['local_id'];
		$new      = (float) $entry['price'];

		if ( ! $local_id || $new <= 0 ) {
			$warnings[] = sprintf( '%s: no se pudo actualizar el precio.', $entry['title'] );
			continue;
		}

		$old = (float) get_post_meta( $local_id, '_motopart_precio_usd', true );

		update_post_meta( $local_id, '_motopart_precio_usd', $new );
		update_post_meta( $local_id, '_motopart_yamaha_sync_at', current_time( 'mysql', true ) );

		$scan['items'][ $yamaha_id ]['old_price'] = $new;
		$scan['items'][ $yamaha_id ]['status']    = 'unchanged';

		$log[] = sprintf(
			'%s: %s → %s',
			get_the_title( $local_id ),
			$old > 0 ? motopart_format_price_usd( $old ) : 'sin precio',
			motopart_format_price_usd( $new )
		);
		$count++;
	}

	if ( ! empty( $args['store'] ) ) {
		set_transient( 'motopart_yamaha_scan', $scan, 2 * HOUR_IN_SECONDS );
	}

	return array(
		'count'    => $count,
		'log'      => $log ? $log : array( 'No hay cambios de precio para aplicar.' ),
		'warnings' => $warnings,
	);
}

/**
 * Comando WP-CLI: wp motopart sync-yamaha.
 *
 * Modos:
 *  - Sin opciones: reimportación completa del catálogo.
 *  - --new-only: importa solo los modelos nuevos.
 *  - --prices-only: actualiza solo los precios cambiados.
 *  - --dry-run: muestra lo que haría sin aplicar cambios.
 *
 * @param array $args       Argumentos posicionales.
 * @param array $assoc_args Opciones.
 */
function motopart_yamaha_cli_sync( $args, $assoc_args ) {
	$only = array();
	if ( ! empty( $assoc_args['only'] ) ) {
		$only = array_filter( array_map( 'trim', explode( ',', (string) $assoc_args['only'] ) ) );
	}

	$dry_run    = ! empty( $assoc_args['dry-run'] );
	$skip_media = ! empty( $assoc_args['skip-media'] );
	$cache_dir  = isset( $assoc_args['cache-dir'] ) ? (string) $assoc_args['cache-dir'] : '';
	$limit      = isset( $assoc_args['limit'] ) ? absint( $assoc_args['limit'] ) : 0;
	$new_only   = ! empty( $assoc_args['new-only'] );
	$prices_only = ! empty( $assoc_args['prices-only'] );

	if ( $new_only && $prices_only ) {
		WP_CLI::error( 'Usa solo uno de estos modos: --new-only o --prices-only.' );
	}

	if ( $new_only || $prices_only ) {
		$scan = motopart_yamaha_scan_catalog(
			array(
				'cache_dir' => $cache_dir,
				'only'      => $only,
				'limit'     => $limit,
				'store'     => false,
			)
		);

		if ( is_wp_error( $scan ) ) {
			WP_CLI::error( $scan->get_error_message() );
		}

		foreach ( $scan['warnings'] as $warning ) {
			WP_CLI::warning( $warning );
		}

		if ( $prices_only ) {
			if ( $dry_run ) {
				$changes = 0;
				foreach ( $scan['items'] as $entry ) {
					if ( 'price_changed' !== $entry['status'] ) {
						continue;
					}
					WP_CLI::log(
						sprintf(
							'[dry-run] %s: %s → %s',
							$entry['title'],
							$entry['old_price'] > 0 ? motopart_format_price_usd( $entry['old_price'] ) : 'sin precio',
							motopart_format_price_usd( $entry['price'] )
						)
					);
					$changes++;
				}
				WP_CLI::success( sprintf( 'Simulación terminada: %d cambio(s) de precio.', $changes ) );
				return;
			}

			$result = motopart_yamaha_apply_price_updates( $scan, array(), array( 'store' => false ) );
			foreach ( $result['log'] as $line ) {
				WP_CLI::log( $line );
			}
			foreach ( $result['warnings'] as $warning ) {
				WP_CLI::warning( $warning );
			}
			WP_CLI::success( sprintf( 'Precios actualizados: %d.', $result['count'] ) );
			return;
		}

		if ( $dry_run ) {
			$news = 0;
			foreach ( $scan['items'] as $entry ) {
				if ( 'new' !== $entry['status'] ) {
					continue;
				}
				WP_CLI::log(
					sprintf(
						'[dry-run] Nuevo: %s',
						motopart_yamaha_product_summary(
							$entry['product'],
							array(
								'category' => $entry['category'],
							)
						)
					)
				);
				$news++;
			}
			WP_CLI::success( sprintf( 'Simulación terminada: %d modelo(s) nuevo(s).', $news ) );
			return;
		}

		$result = motopart_yamaha_import_new_from_scan(
			$scan,
			array(),
			array(
				'skip_media' => $skip_media,
				'store'      => false,
			)
		);
		foreach ( $result['log'] as $line ) {
			WP_CLI::log( $line );
		}
		foreach ( $result['warnings'] as $warning ) {
			WP_CLI::warning( $warning );
		}
		WP_CLI::success( sprintf( 'Modelos nuevos importados: %d.', $result['count'] ) );
		return;
	}

	$result = motopart_yamaha_sync_catalog(
		array(
			'dry_run'    => $dry_run,
			'skip_media' => $skip_media,
			'cache_dir'  => $cache_dir,
			'only'       => $only,
			'limit'      => $limit,
		)
	);

	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}

	foreach ( $result['log'] as $line ) {
		WP_CLI::log( $line );
	}

	foreach ( $result['warnings'] as $warning ) {
		WP_CLI::warning( $warning );
	}

	$message = $result['dry_run']
		? sprintf( 'Simulación terminada: %d modelos revisados, %d omitidos.', $result['updated'], $result['skipped'] )
		: sprintf( 'Sincronización terminada: %d creados, %d actualizados, %d omitidos.', $result['created'], $result['updated'], $result['skipped'] );

	WP_CLI::success( $message );
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'motopart sync-yamaha', 'motopart_yamaha_cli_sync' );
}
