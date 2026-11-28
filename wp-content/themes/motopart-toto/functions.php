<?php
/**
 * Funciones principales del tema Motopart Toto.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOTOPART_THEME_VERSION', '1.1.0' );
define( 'MOTOPART_THEME_PATH', get_template_directory() );
define( 'MOTOPART_THEME_URL', get_template_directory_uri() );

require_once MOTOPART_THEME_PATH . '/inc/setup.php';
require_once MOTOPART_THEME_PATH . '/inc/enqueue.php';
require_once MOTOPART_THEME_PATH . '/inc/icons.php';
require_once MOTOPART_THEME_PATH . '/inc/class-motopart-icon-walker.php';
require_once MOTOPART_THEME_PATH . '/inc/template-tags.php';
require_once MOTOPART_THEME_PATH . '/inc/cotizador.php';
require_once MOTOPART_THEME_PATH . '/inc/paletas.php';
require_once MOTOPART_THEME_PATH . '/inc/seo.php';
require_once MOTOPART_THEME_PATH . '/inc/block-patterns.php';
