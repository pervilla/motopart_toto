<?php
/**
 * Configuración del tema.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configura los soportes del tema.
 */
function motopart_theme_setup() {
	load_theme_textdomain( 'motopart-toto', MOTOPART_THEME_PATH . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 96,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'motopart-card', 720, 460, true );
	add_image_size( 'motopart-wide', 1440, 810, true );
	add_image_size( 'motopart-square', 900, 900, true );

	register_nav_menus(
		array(
			'primary' => 'Menú principal',
			'footer'  => 'Menú del pie de página',
			'legal'   => 'Menú legal',
		)
	);

	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'motopart_theme_setup' );

/**
 * Ancho de contenido.
 */
function motopart_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'motopart_content_width', 1280 );
}
add_action( 'after_setup_theme', 'motopart_content_width', 0 );

/**
 * Longitud del extracto.
 *
 * @param int $length Longitud actual.
 * @return int
 */
function motopart_excerpt_length( $length ) {
	return 28;
}
add_filter( 'excerpt_length', 'motopart_excerpt_length' );

/**
 * Texto del "seguir leyendo".
 *
 * @param string $more Texto actual.
 * @return string
 */
function motopart_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'motopart_excerpt_more' );

/**
 * Clases adicionales del body.
 *
 * @param array $classes Clases.
 * @return array
 */
function motopart_body_classes( $classes ) {
	$classes[] = 'motopart-theme';

	if ( is_front_page() ) {
		$classes[] = 'is-front';
	}

	return $classes;
}
add_filter( 'body_class', 'motopart_body_classes' );

/**
 * Ajusta las consultas de archivo de motocicletas y proyectos.
 *
 * @param WP_Query $query Consulta.
 */
function motopart_archive_queries( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive() ) {
		return;
	}

	$post_type = $query->get( 'post_type' );

	if ( 'motocicleta' === $post_type ) {
		$query->set( 'posts_per_page', 9 );
		// Respeta el orden del catálogo de Yamaha (Scooter → Street → … → Cross / Enduro).
		$query->set(
			'orderby',
			array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			)
		);
		$query->set( 'order', 'ASC' );

		if ( ! empty( $_GET['segmento'] ) ) {
			$query->set(
				'tax_query',
				array(
					array(
						'taxonomy' => 'segmento',
						'field'    => 'slug',
						'terms'    => sanitize_title( wp_unslash( $_GET['segmento'] ) ),
					),
				)
			);
		}
	}

	if ( 'proyecto' === $post_type ) {
		$query->set( 'posts_per_page', 9 );
		$query->set( 'orderby', 'date' );
		$query->set( 'order', 'DESC' );

		if ( ! empty( $_GET['categoria'] ) ) {
			$query->set(
				'tax_query',
				array(
					array(
						'taxonomy' => 'categoria_proyecto',
						'field'    => 'slug',
						'terms'    => sanitize_title( wp_unslash( $_GET['categoria'] ) ),
					),
				)
			);
		}
	}
}
add_action( 'pre_get_posts', 'motopart_archive_queries' );

/**
 * Elementos del menú de respaldo.
 *
 * @return array<string,string>
 */
function motopart_default_menu_items() {
	$items = array(
		'Inicio'           => home_url( '/' ),
		'Motocicletas'     => get_post_type_archive_link( 'motocicleta' ),
		'Personalización'  => motopart_page_url( 'personalizacion' ),
		'Soluciones empresariales' => motopart_page_url( 'soluciones-empresariales' ),
		'Promociones'      => get_post_type_archive_link( 'promocion' ),
		'Repuestos'        => motopart_page_url( 'repuestos-y-accesorios' ),
		'Servicio'         => motopart_page_url( 'servicio-tecnico' ),
		'Experiencias'     => get_post_type_archive_link( 'evento' ),
		'Nosotros'         => motopart_page_url( 'nosotros' ),
		'Contacto'         => motopart_page_url( 'contacto' ),
	);

	// «Personalización» está oculto mientras el cliente no ofrezca el servicio.
	if ( ! function_exists( 'motopart_opt' ) || ! motopart_opt( 'show_personalizacion_menu', 0 ) ) {
		unset( $items['Personalización'] );
	}

	return $items;
}

/**
 * Menú de respaldo cuando todavía no se configuró un menú.
 *
 * @param array $args Argumentos de wp_nav_menu.
 */
function motopart_fallback_menu( $args = array() ) {
	$class  = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	$active = motopart_current_menu_path();

	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( motopart_default_menu_items() as $label => $url ) {
		if ( ! $url ) {
			continue;
		}

		$is_active = untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) === $active;
		printf(
			'<li class="menu-item%1$s"><a href="%2$s">%3$s</a></li>',
			$is_active ? ' current-menu-item' : '',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Ruta actual normalizada para marcar el elemento activo del menú.
 *
 * @return string
 */
function motopart_current_menu_path() {
	$request = isset( $GLOBALS['wp']->request ) ? (string) $GLOBALS['wp']->request : '';
	$path    = wp_parse_url( home_url( '/' . ltrim( $request, '/' ) ), PHP_URL_PATH );

	return untrailingslashit( '/' . ltrim( (string) $path, '/' ) );
}

/**
 * Menú de respaldo del rail lateral.
 *
 * @param array $args Argumentos de wp_nav_menu.
 */
function motopart_rail_fallback_menu( $args = array() ) {
	$active = motopart_current_menu_path();

	echo '<ul class="rail__menu">';
	foreach ( motopart_default_menu_items() as $label => $url ) {
		if ( ! $url ) {
			continue;
		}

		$is_active = untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) === $active;
		printf(
			'<li class="rail__item"><a class="rail__link%1$s" href="%2$s"><span class="rail__icon">%3$s</span><span class="rail__label">%4$s</span></a></li>',
			$is_active ? ' is-active' : '',
			esc_url( $url ),
			motopart_get_icon( motopart_menu_icon( $label ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}
