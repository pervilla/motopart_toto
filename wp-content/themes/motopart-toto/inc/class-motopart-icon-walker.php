<?php
/**
 * Walker del menú vertical de escritorio.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Añade iconos y etiquetas al menú lateral.
 */
class Motopart_Icon_Walker_Nav_Menu extends Walker_Nav_Menu {

	/**
	 * No se renderizan submenús en el rail de escritorio.
	 *
	 * @param string   $output Salida.
	 * @param int      $depth  Profundidad.
	 * @param stdClass $args   Argumentos.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
	}

	/**
	 * No se renderizan submenús en el rail de escritorio.
	 *
	 * @param string   $output Salida.
	 * @param int      $depth  Profundidad.
	 * @param stdClass $args   Argumentos.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
	}

	/**
	 * Renderiza un enlace del rail.
	 *
	 * @param string   $output Salida.
	 * @param WP_Post  $item   Elemento del menú.
	 * @param int      $depth  Profundidad.
	 * @param stdClass $args   Argumentos.
	 * @param int      $id     ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		if ( $depth > 0 ) {
			return;
		}

		$icon    = motopart_menu_icon( $item->title );
		$classes = array( 'rail__link' );
		$item_classes = is_array( $item->classes ) ? $item->classes : array();

		if ( in_array( 'current-menu-item', $item_classes, true ) || in_array( 'current_page_item', $item_classes, true ) ) {
			$classes[] = 'is-active';
		}

		$url = ! empty( $item->url ) ? $item->url : '#';

		$output .= '<li class="rail__item">';
		$output .= '<a class="' . esc_attr( implode( ' ', $classes ) ) . '" href="' . esc_url( $url ) . '">';
		$output .= '<span class="rail__icon">' . motopart_get_icon( $icon ) . '</span>';
		$output .= '<span class="rail__label">' . esc_html( $item->title ) . '</span>';
		$output .= '</a>';
	}

	/**
	 * Cierra el elemento del rail.
	 *
	 * @param string   $output Salida.
	 * @param WP_Post  $item   Elemento.
	 * @param int      $depth  Profundidad.
	 * @param stdClass $args   Argumentos.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '</li>';
		}
	}
}
