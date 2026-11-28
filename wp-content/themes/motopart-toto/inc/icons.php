<?php
/**
 * Iconos SVG inline.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve un icono SVG.
 *
 * @param string $name  Nombre del icono.
 * @param string $class Clase adicional.
 * @return string
 */
function motopart_get_icon( $name, $class = '' ) {
	$class = trim( 'icon icon--' . $name . ' ' . $class );
	$open  = '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false" ';
	$close = '</svg>';

	$stroke_icons = array(
		'menu'          => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'close'         => '<path d="M6 6l12 12M18 6L6 18"/>',
		'arrow-right'   => '<path d="M4 12h15"/><path d="M13 6l6 6-6 6"/>',
		'arrow-down'    => '<path d="M12 4v15"/><path d="M6 13l6 6 6-6"/>',
		'arrow-up-right'=> '<path d="M7 17L17 7"/><path d="M8 7h9v9"/>',
		'chevron-right' => '<path d="M9 6l6 6-6 6"/>',
		'phone'         => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2 4.2 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8 10a16 16 0 0 0 6 6l1.3-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2z"/>',
		'mail'          => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 6 10-6"/>',
		'pin'           => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
		'clock'         => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'check'         => '<path d="M4 12l5 5L20 6"/>',
		'shield'        => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
		'gear'          => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9L17 7M7 17l-2.1 2.1"/>',
		'bolt'          => '<path d="M13 2 4 14h6l-1 8 9-12h-6l1-8z"/>',
		'calendar'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
		'users'         => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.5a3.2 3.2 0 0 1 0 6.2"/><path d="M17.5 14.3A6 6 0 0 1 21 20"/>',
		'wrench'        => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.3 2.3-2.1-2.1 2.4-2.2z"/>',
		'tag'           => '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.2"/>',
		'moto'          => '<circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M5.5 17.5h4l2.2-5h3.8l3 5"/><path d="M9 7h3.5l1.2 3"/>',
		'download'      => '<path d="M12 3v12"/><path d="M7 11l5 5 5-5"/><path d="M4 21h16"/>',
		'play'          => '<path d="M8 5l11 7-11 7V5z"/>',
		'external'      => '<path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/>',
		'search'        => '<circle cx="11" cy="11" r="7"/><path d="M16.5 16.5 21 21"/>',
		'star'          => '<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L3.5 9.7l5.9-.9L12 3.5z"/>',
		'spark'         => '<path d="M12 3l1.8 4.2L18 9l-4.2 1.8L12 15l-1.8-4.2L6 9l4.2-1.8L12 3z"/><path d="M19 15l.8 1.9L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-1.1L19 15z"/>',
		'chat'          => '<path d="M21 12a8.5 8.5 0 0 1-12.4 7.6L3 21l1.5-5.4A8.5 8.5 0 1 1 21 12z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/>',
	);

	$fill_icons = array(
		'whatsapp' => '<path d="M20.5 3.5A11.4 11.4 0 0 0 12.1 0C5.5 0 .2 5.3.2 11.9c0 2.1.5 4.1 1.6 5.9L.1 24l6.4-1.7a11.9 11.9 0 0 0 5.7 1.5h.1c6.5 0 11.9-5.3 11.9-11.9 0-3.2-1.3-6.2-3.7-8.4zM12.2 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.8 1 1-3.7-.3-.4a9.9 9.9 0 1 1 8.5 4.7zm5.4-7.4c-.3-.2-1.8-.9-2-1s-.5-.1-.7.1-.8 1-1 1.2-.4.2-.7.1a8 8 0 0 1-2.4-1.5 9 9 0 0 1-1.6-2c-.2-.3 0-.5.1-.6l.5-.6.3-.5c.1-.2 0-.4 0-.5l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1 2.9 1.2 3.1c.1.2 2 3.1 4.9 4.3.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.6-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4l-.7-.4z"/>',
		'facebook' => '<path d="M22 12a10 10 0 1 0-11.6 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7A10 10 0 0 0 22 12z"/>',
		'instagram' => '<path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.2 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.2.4.3 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.2 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.2-1 .3-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.2-2.2-.4-.6-.2-1-.5-1.4-.9-.4-.4-.7-.8-.9-1.4-.2-.4-.3-1-.4-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.2-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.2 1-.3 2.2-.4C8.4 2.2 8.8 2.2 12 2.2zm0 3.9A5.9 5.9 0 1 0 12 18a5.9 5.9 0 0 0 0-11.9zm0 9.8A3.9 3.9 0 1 1 12 8a3.9 3.9 0 0 1 0 7.9zm7.5-10a1.4 1.4 0 1 1-2.8 0 1.4 1.4 0 0 1 2.8 0z"/>',
		'tiktok'   => '<path d="M16.6 2h-3.3v13.1a2.8 2.8 0 1 1-2.4-2.8V9a5.9 5.9 0 1 0 5.7 5.9V8.6a7.5 7.5 0 0 0 4.4 1.4V6.8a4.4 4.4 0 0 1-3.7-2.1A4.4 4.4 0 0 1 16.6 2z"/>',
		'youtube'  => '<path d="M23 12a35 35 0 0 0-.2-3.4 3.7 3.7 0 0 0-2.6-2.6C18.2 5.5 12 5.5 12 5.5s-6.2 0-8.2.5a3.7 3.7 0 0 0-2.6 2.6A35 35 0 0 0 1 12c0 1.1.1 2.3.2 3.4a3.7 3.7 0 0 0 2.6 2.6c2 .5 8.2.5 8.2.5s6.2 0 8.2-.5a3.7 3.7 0 0 0 2.6-2.6c.1-1.1.2-2.3.2-3.4zM9.8 15.3V8.7l5.7 3.3-5.7 3.3z"/>',
	);

	if ( isset( $stroke_icons[ $name ] ) ) {
		return $open . 'fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $stroke_icons[ $name ] . $close;
	}

	if ( isset( $fill_icons[ $name ] ) ) {
		return $open . 'fill="currentColor">' . $fill_icons[ $name ] . $close;
	}

	return '';
}

/**
 * Sugiere un icono a partir del título de un elemento de menú.
 *
 * @param string $title Título del menú.
 * @return string
 */
function motopart_menu_icon( $title ) {
	$slug = sanitize_title( remove_accents( (string) $title ) );

	$map = array(
		'inicio'       => 'spark',
		'motocicleta'  => 'moto',
		'moto'         => 'moto',
		'personaliz'   => 'gear',
		'institucional' => 'shield',
		'soluciones'   => 'shield',
		'promocion'    => 'tag',
		'repuesto'     => 'wrench',
		'accesorio'    => 'wrench',
		'servicio'     => 'wrench',
		'experiencia'  => 'calendar',
		'evento'       => 'calendar',
		'nosotros'     => 'users',
		'contacto'     => 'mail',
	);

	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $slug, $needle ) ) {
			return $icon;
		}
	}

	return 'chevron-right';
}

/**
 * Imprime un icono SVG.
 *
 * @param string $name  Nombre del icono.
 * @param string $class Clase adicional.
 */
function motopart_icon( $name, $class = '' ) {
	echo motopart_get_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
