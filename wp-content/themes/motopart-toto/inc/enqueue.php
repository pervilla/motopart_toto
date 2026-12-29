<?php
/**
 * Carga de estilos y scripts.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve la versión de un archivo del tema.
 *
 * @param string $relative Ruta relativa al tema.
 * @return string
 */
function motopart_asset_version( $relative ) {
	$file = MOTOPART_THEME_PATH . '/' . ltrim( $relative, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : MOTOPART_THEME_VERSION;
}

/**
 * Encola los recursos del frontend.
 */
function motopart_enqueue_assets() {
	wp_enqueue_style(
		'motopart-fonts',
		'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'motopart-main',
		MOTOPART_THEME_URL . '/assets/css/main.css',
		array( 'motopart-fonts' ),
		motopart_asset_version( 'assets/css/main.css' )
	);

	wp_enqueue_script(
		'motopart-main',
		MOTOPART_THEME_URL . '/assets/js/main.js',
		array(),
		motopart_asset_version( 'assets/js/main.js' ),
		true
	);
	wp_script_add_data( 'motopart-main', 'strategy', 'defer' );

	if ( function_exists( 'motopart_paleta_actual' ) && 'actual' !== motopart_paleta_actual() ) {
		wp_enqueue_style(
			'motopart-paletas',
			MOTOPART_THEME_URL . '/assets/css/paletas.css',
			array( 'motopart-main' ),
			motopart_asset_version( 'assets/css/paletas.css' )
		);
	}

	if ( function_exists( 'motopart_needs_cotizador' ) && motopart_needs_cotizador() ) {
		wp_enqueue_style(
			'motopart-cotizador',
			MOTOPART_THEME_URL . '/assets/css/cotizador.css',
			array( 'motopart-main' ),
			motopart_asset_version( 'assets/css/cotizador.css' )
		);

		wp_enqueue_script(
			'motopart-cotizador',
			MOTOPART_THEME_URL . '/assets/js/cotizador.js',
			array(),
			motopart_asset_version( 'assets/js/cotizador.js' ),
			true
		);
		wp_script_add_data( 'motopart-cotizador', 'strategy', 'defer' );

		wp_localize_script( 'motopart-cotizador', 'motopartCotizador', motopart_cotizador_config() );
	}
}
add_action( 'wp_enqueue_scripts', 'motopart_enqueue_assets' );

/**
 * Precarga los pesos principales de Estricta para evitar el parpadeo de títulos.
 */
function motopart_preload_fonts() {
	$fonts = array(
		'estricta-bold.woff2'  => 'font/woff2',
		'estricta-black.woff2' => 'font/woff2',
	);

	foreach ( $fonts as $file => $type ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="%s" crossorigin />' . "\n",
			esc_url( MOTOPART_THEME_URL . '/assets/fonts/' . $file ),
			esc_attr( $type )
		);
	}
}
add_action( 'wp_head', 'motopart_preload_fonts', 1 );

/**
 * Agrega preconnect para las fuentes.
 */
function motopart_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.googleapis.com',
			'crossorigin' => 'anonymous',
		);
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}

	return $urls;
}
add_filter( 'wp_resource_hints', 'motopart_resource_hints', 10, 2 );

/**
 * Estilos del editor de bloques.
 */
function motopart_block_editor_assets() {
	wp_enqueue_style(
		'motopart-editor-fonts',
		'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'motopart-editor',
		MOTOPART_THEME_URL . '/assets/css/editor.css',
		array( 'motopart-editor-fonts' ),
		motopart_asset_version( 'assets/css/editor.css' )
	);
}
add_action( 'enqueue_block_editor_assets', 'motopart_block_editor_assets' );
