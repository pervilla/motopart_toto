<?php
/**
 * Mejoras de administración.
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enlace de configuración en la lista de plugins.
 *
 * @param array $links Enlaces existentes.
 * @return array
 */
function motopart_plugin_action_links( $links ) {
	$settings = '<a href="' . esc_url( admin_url( 'admin.php?page=motopart-settings' ) ) . '">Configuración</a>';
	array_unshift( $links, $settings );

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( MOTOPART_CORE_FILE ), 'motopart_plugin_action_links' );

/**
 * Columnas de administración por tipo de contenido.
 *
 * @param array  $columns Columnas.
 * @param string $post_type Tipo de contenido.
 * @return array
 */
function motopart_admin_columns( $columns, $post_type ) {
	unset( $columns['comments'] );

	switch ( $post_type ) {
		case 'motocicleta':
			$new = array();
			foreach ( $columns as $key => $label ) {
				$new[ $key ] = $label;
				if ( 'title' === $key ) {
					$new['motopart_cilindrada'] = 'Cilindrada';
					$new['motopart_destacado']  = 'Destacado';
					$new['motopart_orden']      = 'Orden';
				}
			}
			return $new;

		case 'promocion':
			$new = array();
			foreach ( $columns as $key => $label ) {
				$new[ $key ] = $label;
				if ( 'title' === $key ) {
					$new['motopart_vigencia'] = 'Vigencia';
					$new['motopart_estado']   = 'Estado';
				}
			}
			return $new;

		case 'proyecto':
			$new = array();
			foreach ( $columns as $key => $label ) {
				$new[ $key ] = $label;
				if ( 'title' === $key ) {
					$new['motopart_cliente'] = 'Cliente';
					$new['motopart_fecha']   = 'Fecha';
				}
			}
			return $new;

		case 'evento':
			$new = array();
			foreach ( $columns as $key => $label ) {
				$new[ $key ] = $label;
				if ( 'title' === $key ) {
					$new['motopart_fecha_evento'] = 'Fecha';
					$new['motopart_ubicacion']    = 'Ubicación';
					$new['motopart_estado_evento'] = 'Estado';
				}
			}
			return $new;

		case 'publicacion':
			$new = array();
			foreach ( $columns as $key => $label ) {
				$new[ $key ] = $label;
				if ( 'title' === $key ) {
					$new['motopart_plataforma'] = 'Plataforma';
					$new['motopart_fecha_pub']  = 'Fecha';
				}
			}
			return $new;
	}

	return $columns;
}
add_filter( 'manage_posts_columns', 'motopart_admin_columns', 10, 2 );

/**
 * Contenido de las columnas personalizadas.
 *
 * @param string $column  Columna.
 * @param int    $post_id ID.
 */
function motopart_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'motopart_cilindrada':
			echo esc_html( motopart_get_meta( $post_id, 'cilindrada', '—' ) );
			break;
		case 'motopart_destacado':
			echo motopart_get_meta( $post_id, 'destacado' ) ? '<span class="dashicons dashicons-star-filled" title="Destacado"></span>' : '—';
			break;
		case 'motopart_orden':
			echo esc_html( motopart_get_meta( $post_id, 'orden', '0' ) );
			break;
		case 'motopart_vigencia':
			$start = motopart_get_meta( $post_id, 'fecha_inicio' );
			$end   = motopart_get_meta( $post_id, 'fecha_fin' );
			echo esc_html( trim( $start . ' → ' . $end, ' →' ) ?: '—' );
			break;
		case 'motopart_estado':
			$estado = motopart_get_meta( $post_id, 'estado', 'activa' );
			echo '<span class="motopart-badge motopart-badge--' . esc_attr( $estado ) . '">' . esc_html( ucfirst( $estado ) ) . '</span>';
			break;
		case 'motopart_cliente':
			echo esc_html( motopart_get_meta( $post_id, 'cliente', '—' ) );
			break;
		case 'motopart_fecha':
		case 'motopart_fecha_evento':
		case 'motopart_fecha_pub':
			$value = motopart_get_meta( $post_id, 'fecha', '' );
			echo esc_html( $value ? mysql2date( 'd/m/Y', $value ) : '—' );
			break;
		case 'motopart_ubicacion':
			echo esc_html( motopart_get_meta( $post_id, 'ubicacion', '—' ) );
			break;
		case 'motopart_estado_evento':
			$estado = motopart_get_meta( $post_id, 'estado_evento', 'proximo' );
			echo esc_html( 'proximo' === $estado ? 'Próximo' : 'Finalizado' );
			break;
		case 'motopart_plataforma':
			echo esc_html( ucfirst( motopart_get_meta( $post_id, 'plataforma', '—' ) ) );
			break;
	}
}
add_action( 'manage_posts_custom_column', 'motopart_admin_column_content', 10, 2 );

/**
 * Aviso de configuración pendiente en el escritorio.
 */
function motopart_admin_notice_contact() {
	if ( ! current_user_can( 'manage_motopart' ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	$allowed = array( 'dashboard', 'toplevel_page_motopart-settings' );
	if ( ! in_array( $screen->id, $allowed, true ) ) {
		return;
	}

	if ( motopart_has_contact_data() ) {
		return;
	}

	printf(
		'<div class="notice notice-info"><p><strong>Motopart Toto:</strong> aún no se configuraron los datos de contacto. <a href="%s">Completar ahora</a>.</p></div>',
		esc_url( admin_url( 'admin.php?page=motopart-settings' ) )
	);
}
add_action( 'admin_notices', 'motopart_admin_notice_contact' );
