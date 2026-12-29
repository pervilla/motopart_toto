<?php
/**
 * Plugin Name:       Motopart Core
 * Plugin URI:        https://motoparttoto.pe/
 * Description:       Funcionalidades de negocio de MOTOPART TOTO: tipos de contenido, taxonomías, campos personalizados y configuración comercial.
 * Version:           1.5.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            MOTOPART TOTO S.A.C.
 * Text Domain:       motopart-core
 * Domain Path:       /languages
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOTOPART_CORE_VERSION', '1.5.0' );
define( 'MOTOPART_CORE_FILE', __FILE__ );
define( 'MOTOPART_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'MOTOPART_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once MOTOPART_CORE_PATH . 'includes/helpers.php';
require_once MOTOPART_CORE_PATH . 'includes/content-types.php';
require_once MOTOPART_CORE_PATH . 'includes/meta-boxes.php';
require_once MOTOPART_CORE_PATH . 'includes/settings.php';
require_once MOTOPART_CORE_PATH . 'includes/factiliza.php';
require_once MOTOPART_CORE_PATH . 'includes/leads.php';
require_once MOTOPART_CORE_PATH . 'includes/admin.php';
require_once MOTOPART_CORE_PATH . 'includes/yamaha-sync.php';
require_once MOTOPART_CORE_PATH . 'includes/yamaha-admin.php';

/**
 * Activación del plugin.
 *
 * Registra los tipos de contenido, asigna capacidades y refresca las reglas
 * de reescritura para que los archivos funcionen de inmediato.
 */
function motopart_core_activate() {
	motopart_register_content_types();
	motopart_register_taxonomies();
	motopart_create_default_terms();
	motopart_create_default_pages();
	motopart_grant_capabilities();
	flush_rewrite_rules();
	update_option( 'motopart_core_version', MOTOPART_CORE_VERSION );
}
register_activation_hook( __FILE__, 'motopart_core_activate' );

/**
 * Desactivación del plugin.
 */
function motopart_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'motopart_core_deactivate' );

/**
 * Asigna la capacidad de gestión a administradores y editores.
 */
function motopart_grant_capabilities() {
	foreach ( array( 'administrator', 'editor' ) as $role_name ) {
		$role = get_role( $role_name );
		if ( $role ) {
			$role->add_cap( 'manage_motopart' );
		}
	}
}

/**
 * Mantiene capacidades y enlaces actualizados en cada cambio de versión.
 */
function motopart_core_maybe_upgrade() {
	$stored = get_option( 'motopart_core_version' );

	if ( MOTOPART_CORE_VERSION === $stored ) {
		return;
	}

	motopart_register_content_types();
	motopart_register_taxonomies();
	motopart_create_default_terms();
	motopart_create_default_pages();
	motopart_grant_capabilities();
	flush_rewrite_rules();
	update_option( 'motopart_core_version', MOTOPART_CORE_VERSION );
}
add_action( 'admin_init', 'motopart_core_maybe_upgrade' );
