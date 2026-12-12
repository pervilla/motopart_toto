<?php
/**
 * Paletas de color del tema.
 *
 * La paleta se elige en el administrador. Para revisar una opción sin cambiar
 * la configuración se usa ?paleta=a|b|c en cualquier URL del sitio.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Paletas disponibles.
 *
 * @return array<string,string>
 */
function motopart_paletas_disponibles() {
	return array(
		'a'      => 'A · Corporativo claro (predeterminada)',
		'b'      => 'B · Azul nocturno',
		'c'      => 'C · Claro con rojo',
		'actual' => 'Oscuro (legado · grafito y rojo)',
	);
}

/**
 * Devuelve la paleta activa, considerando la vista previa por URL.
 *
 * @return string
 */
function motopart_paleta_actual() {
	$paleta    = (string) motopart_opt( 'paleta', 'a' );
	$disponibles = motopart_paletas_disponibles();

	if ( isset( $_GET['paleta'] ) ) {
		$preview = sanitize_key( wp_unslash( $_GET['paleta'] ) );

		if ( array_key_exists( $preview, $disponibles ) ) {
			$paleta = $preview;
		}
	}

	return array_key_exists( $paleta, $disponibles ) ? $paleta : 'a';
}

/**
 * Indica si la petición actual es una vista previa de paleta.
 *
 * @return bool
 */
function motopart_paleta_es_vista_previa() {
	return isset( $_GET['paleta'] ) && 'actual' !== motopart_paleta_actual();
}

/**
 * Agrega las clases de paleta al body.
 *
 * @param string[] $clases Clases actuales.
 * @return string[]
 */
function motopart_paleta_body_class( $clases ) {
	$paleta = motopart_paleta_actual();

	if ( 'actual' === $paleta ) {
		return $clases;
	}

	$clases[] = 'paleta-' . $paleta;
	$clases[] = in_array( $paleta, array( 'a', 'c' ), true ) ? 'paleta-clara' : 'paleta-oscura';

	if ( motopart_paleta_es_vista_previa() ) {
		$clases[] = 'paleta-preview';
	}

	return $clases;
}
add_filter( 'body_class', 'motopart_paleta_body_class' );

/**
 * Evita que las vistas previas se indexen.
 */
function motopart_paleta_noindex() {
	if ( motopart_paleta_es_vista_previa() ) {
		header( 'X-Robots-Tag: noindex, nofollow', true );
	}
}
add_action( 'send_headers', 'motopart_paleta_noindex' );
