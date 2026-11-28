<?php
/**
 * Consultas y cotizaciones: tipo de contenido, endpoint de envío y avisos.
 *
 * Los datos personales se guardan cifrados en la medida de lo posible: la IP
 * solo se almacena como hash y el contenido queda en un tipo de contenido no
 * público, visible solo para el personal con permisos de edición.
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra el tipo de contenido de consultas.
 */
function motopart_register_leads() {
	register_post_type(
		'consulta',
		array(
			'labels'             => array(
				'name'               => 'Consultas',
				'singular_name'      => 'Consulta',
				'menu_name'          => 'Consultas',
				'all_items'          => 'Todas las consultas',
				'edit_item'          => 'Ver consulta',
				'view_item'          => 'Ver consulta',
				'search_items'       => 'Buscar consultas',
				'not_found'          => 'No hay consultas todavía.',
				'not_found_in_trash' => 'No hay consultas en la papelera.',
			),
			'public'             => false,
			'publicly_queryable' => false,
			'exclude_from_search' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => false,
			'menu_icon'          => 'dashicons-email-alt',
			'menu_position'      => 21,
			'supports'           => array( 'title' ),
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
			'has_archive'        => false,
			'rewrite'            => false,
		)
	);
}
add_action( 'init', 'motopart_register_leads' );

/**
 * Estados posibles de una consulta.
 *
 * @return array<string,string>
 */
function motopart_lead_estados() {
	return array(
		'nuevo'      => 'Nuevo',
		'contactado' => 'Contactado',
		'cotizado'   => 'Cotizado',
		'cerrado'    => 'Cerrado',
	);
}

/**
 * Destinatarios del aviso por correo.
 *
 * @return array<int,string>
 */
function motopart_lead_destinatarios() {
	$correo = (string) motopart_setting( 'leads_email', '' );

	if ( ! is_email( $correo ) ) {
		$correo = (string) motopart_setting( 'email', '' );
	}

	if ( ! is_email( $correo ) ) {
		$correo = (string) get_option( 'admin_email' );
	}

	$destinatarios = array_filter( array( $correo ) );

	/**
	 * Permite agregar o cambiar destinatarios de las cotizaciones.
	 *
	 * @param array $destinatarios Correos.
	 */
	return (array) apply_filters( 'motopart_lead_destinatarios', $destinatarios );
}

/**
 * Envía el aviso de una nueva consulta.
 *
 * @param int   $post_id ID de la consulta.
 * @param array $datos   Datos normalizados.
 */
function motopart_lead_enviar_aviso( $post_id, $datos ) {
	$destinatarios = motopart_lead_destinatarios();

	if ( empty( $destinatarios ) ) {
		return;
	}

	$modelo = $datos['modelo_nombre'] ? $datos['modelo_nombre'] : 'Sin modelo';
	$asunto = sprintf( 'Nueva cotización: %s — %s', $datos['nombre'], $modelo );

	$lineas = array(
		'Nueva consulta desde el sitio web.',
		'',
		'Nombre: ' . $datos['nombre'],
		'Documento: ' . strtoupper( $datos['documento_tipo'] ) . ' ' . $datos['documento'],
		'Teléfono: ' . $datos['telefono'],
		'Correo: ' . $datos['email'],
		'Distrito: ' . $datos['distrito'],
		'Modelo: ' . $modelo,
		'Urgencia: ' . $datos['urgencia'],
		'Financiamiento: ' . ( $datos['financiamiento'] ? 'Sí' : 'No' ),
		'Horario preferido: ' . $datos['horario'],
		'',
		'Mensaje:',
		$datos['mensaje'] ? $datos['mensaje'] : '(sin mensaje)',
		'',
		'Ver en el panel: ' . admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' ),
	);

	wp_mail(
		$destinatarios,
		$asunto,
		implode( "\n", $lineas ),
		array(
			'Content-Type: text/plain; charset=UTF-8',
		)
	);
}

/**
 * Valida una petición de cotización.
 *
 * @param array $campos Campos ya saneados.
 * @return true|WP_Error
 */
function motopart_lead_validar( $campos ) {
	if ( '' === $campos['nombre'] || mb_strlen( $campos['nombre'] ) < 3 ) {
		return new WP_Error( 'motopart_lead_nombre', 'Escribe tu nombre completo.', array( 'status' => 400 ) );
	}

	$documento = motopart_documento_validar( $campos['documento_tipo'], $campos['documento'] );

	if ( is_wp_error( $documento ) ) {
		return $documento;
	}

	if ( ! is_email( $campos['email'] ) ) {
		return new WP_Error( 'motopart_lead_email', 'Revisa el correo electrónico.', array( 'status' => 400 ) );
	}

	$telefono = motopart_documento_limpiar( $campos['telefono'] );

	if ( strlen( $telefono ) < 6 || strlen( $telefono ) > 15 ) {
		return new WP_Error( 'motopart_lead_telefono', 'Revisa el teléfono.', array( 'status' => 400 ) );
	}

	if ( ! in_array( $campos['urgencia'], array( 'ahora', 'mes', 'trimestre' ), true ) ) {
		return new WP_Error( 'motopart_lead_urgencia', 'Indica cuándo piensas comprar.', array( 'status' => 400 ) );
	}

	if ( ! $campos['consent'] ) {
		return new WP_Error( 'motopart_lead_consent', 'Debes aceptar el uso de tus datos para continuar.', array( 'status' => 400 ) );
	}

	return true;
}

/**
 * Endpoint: envío de una cotización.
 *
 * @param WP_REST_Request $request Petición.
 * @return WP_REST_Response|WP_Error
 */
function motopart_rest_cotizacion( $request ) {
	$nonce = (string) $request->get_param( 'nonce' );

	if ( ! wp_verify_nonce( $nonce, 'motopart_cotizacion' ) ) {
		return new WP_Error( 'motopart_nonce', 'La sesión expiró. Recarga la página.', array( 'status' => 403 ) );
	}

	if ( ! motopart_origen_permitido() ) {
		return new WP_Error( 'motopart_origen', 'Solicitud no permitida.', array( 'status' => 403 ) );
	}

	// Trampa antispam: un humano no envía el formulario en menos de 4 segundos.
	$marca = (int) $request->get_param( 'ts' );
	$ahora = time();

	if ( $marca <= 0 || ( $ahora - $marca ) < 4 || ( $ahora - $marca ) > 3 * HOUR_IN_SECONDS ) {
		return new WP_Error( 'motopart_lead_tiempo', 'No pudimos validar el formulario. Recarga la página.', array( 'status' => 400 ) );
	}

	if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
		// Campo oculto: solo los bots lo completan.
		return new WP_Error( 'motopart_lead_spam', 'No pudimos procesar la solicitud.', array( 'status' => 400 ) );
	}

	if ( ! motopart_rate_limit( 'cotizacion', 6, HOUR_IN_SECONDS ) ) {
		return new WP_Error( 'motopart_lead_limite', 'Enviaste varias consultas. Escríbenos por WhatsApp.', array( 'status' => 429 ) );
	}

	$campos = array(
		'nombre'          => sanitize_text_field( (string) $request->get_param( 'nombre' ) ),
		'documento_tipo'  => strtolower( sanitize_text_field( (string) $request->get_param( 'documento_tipo' ) ) ),
		'documento'       => motopart_documento_limpiar( $request->get_param( 'documento' ) ),
		'email'           => sanitize_email( (string) $request->get_param( 'email' ) ),
		'telefono'        => sanitize_text_field( (string) $request->get_param( 'telefono' ) ),
		'distrito'        => sanitize_text_field( (string) $request->get_param( 'distrito' ) ),
		'modelo_id'       => absint( $request->get_param( 'modelo_id' ) ),
		'urgencia'        => sanitize_text_field( (string) $request->get_param( 'urgencia' ) ),
		'financiamiento'  => (bool) $request->get_param( 'financiamiento' ),
		'horario'         => sanitize_text_field( (string) $request->get_param( 'horario' ) ),
		'mensaje'         => sanitize_textarea_field( (string) $request->get_param( 'mensaje' ) ),
		'origen'          => esc_url_raw( (string) $request->get_param( 'origen' ) ),
		'consent'         => (bool) $request->get_param( 'consent' ),
	);

	$campos['modelo_nombre'] = '';

	if ( $campos['modelo_id'] ) {
		$modelo = get_post( $campos['modelo_id'] );

		if ( $modelo && 'motocicleta' === $modelo->post_type && 'publish' === $modelo->post_status ) {
			$campos['modelo_nombre'] = $modelo->post_title;
		} else {
			$campos['modelo_id'] = 0;
		}
	}

	$validacion = motopart_lead_validar( $campos );

	if ( is_wp_error( $validacion ) ) {
		return $validacion;
	}

	$titulo = trim( $campos['nombre'] . ( $campos['modelo_nombre'] ? ' · ' . $campos['modelo_nombre'] : '' ) );

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'consulta',
			'post_status' => 'publish',
			'post_title'  => $titulo,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return new WP_Error( 'motopart_lead_guardar', 'No pudimos guardar la consulta. Inténtalo de nuevo.', array( 'status' => 500 ) );
	}

	$meta = array(
		'nombre'         => $campos['nombre'],
		'documento_tipo' => $campos['documento_tipo'],
		'documento'      => $campos['documento'],
		'email'          => $campos['email'],
		'telefono'       => $campos['telefono'],
		'distrito'       => $campos['distrito'],
		'modelo_id'      => $campos['modelo_id'],
		'modelo_nombre'  => $campos['modelo_nombre'],
		'urgencia'       => $campos['urgencia'],
		'financiamiento' => $campos['financiamiento'] ? 1 : 0,
		'horario'        => $campos['horario'],
		'mensaje'        => $campos['mensaje'],
		'origen'         => $campos['origen'],
		'estado'         => 'nuevo',
		'ip_hash'        => hash_hmac( 'sha256', motopart_client_ip(), wp_salt( 'auth' ) ),
		'user_agent'     => substr( sanitize_text_field( (string) $request->get_header( 'user_agent' ) ), 0, 180 ),
	);

	foreach ( $meta as $clave => $valor ) {
		update_post_meta( $post_id, '_motopart_lead_' . $clave, $valor );
	}

	motopart_lead_enviar_aviso( $post_id, $campos );

	/**
	 * Permite reaccionar a una nueva cotización (CRM, WhatsApp API, etc.).
	 *
	 * @param int   $post_id ID de la consulta.
	 * @param array $campos  Datos validados.
	 */
	do_action( 'motopart_lead_creado', $post_id, $campos );

	$mensaje_whatsapp = 'Hola Motopart Toto, acabo de enviar una cotización'
		. ( $campos['modelo_nombre'] ? ' por la ' . $campos['modelo_nombre'] : '' )
		. '. Mi nombre es ' . $campos['nombre'] . '.';

	return rest_ensure_response(
		array(
			'ok'       => true,
			'id'       => (int) $post_id,
			'whatsapp' => motopart_whatsapp_url( $mensaje_whatsapp ),
			'mensaje'  => 'Recibimos tu cotización. Te contactamos en horario de atención.',
		)
	);
}

/**
 * Registra la ruta REST de cotizaciones.
 */
function motopart_registrar_ruta_cotizacion() {
	register_rest_route(
		'motopart/v1',
		'/cotizacion',
		array(
			'methods'             => 'POST',
			'callback'            => 'motopart_rest_cotizacion',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'motopart_registrar_ruta_cotizacion' );

/**
 * Columnas del listado de consultas.
 *
 * @param array $columnas Columnas actuales.
 * @return array
 */
function motopart_lead_columnas( $columnas ) {
	return array(
		'cb'             => $columnas['cb'],
		'title'          => 'Consulta',
		'lead_documento' => 'Documento',
		'lead_contacto'  => 'Contacto',
		'lead_modelo'    => 'Modelo',
		'lead_urgencia'  => 'Urgencia',
		'lead_estado'    => 'Estado',
		'date'           => 'Fecha',
	);
}
add_filter( 'manage_consulta_posts_columns', 'motopart_lead_columnas' );

/**
 * Contenido de las columnas personalizadas.
 *
 * @param string $columna Nombre de la columna.
 * @param int    $post_id ID.
 */
function motopart_lead_columna_contenido( $columna, $post_id ) {
	switch ( $columna ) {
		case 'lead_documento':
			$tipo = (string) get_post_meta( $post_id, '_motopart_lead_documento_tipo', true );
			echo esc_html( strtoupper( $tipo ) . ' ' . (string) get_post_meta( $post_id, '_motopart_lead_documento', true ) );
			break;

		case 'lead_contacto':
			$telefono = (string) get_post_meta( $post_id, '_motopart_lead_telefono', true );
			$correo   = (string) get_post_meta( $post_id, '_motopart_lead_email', true );
			echo esc_html( $telefono );
			if ( $correo ) {
				echo '<br><small>' . esc_html( $correo ) . '</small>';
			}
			break;

		case 'lead_modelo':
			echo esc_html( (string) get_post_meta( $post_id, '_motopart_lead_modelo_nombre', true ) );
			break;

		case 'lead_urgencia':
			$etiquetas = array(
				'ahora'     => 'Ya mismo',
				'mes'       => 'Este mes',
				'trimestre' => 'En 3 meses',
			);
			$urgencia  = (string) get_post_meta( $post_id, '_motopart_lead_urgencia', true );
			echo esc_html( isset( $etiquetas[ $urgencia ] ) ? $etiquetas[ $urgencia ] : '—' );
			break;

		case 'lead_estado':
			$estados = motopart_lead_estados();
			$estado  = (string) get_post_meta( $post_id, '_motopart_lead_estado', true );
			echo esc_html( isset( $estados[ $estado ] ) ? $estados[ $estado ] : 'Nuevo' );
			break;
	}
}
add_action( 'manage_consulta_posts_custom_column', 'motopart_lead_columna_contenido', 10, 2 );

/**
 * Agrega el panel de detalle de la consulta.
 */
function motopart_lead_meta_box() {
	add_meta_box(
		'motopart_lead_detalle',
		'Detalle de la consulta',
		'motopart_lead_render_meta_box',
		'consulta',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'motopart_lead_meta_box' );

/**
 * Renderiza el detalle y el selector de estado.
 *
 * @param WP_Post $post Consulta.
 */
function motopart_lead_render_meta_box( $post ) {
	wp_nonce_field( 'motopart_lead_estado', 'motopart_lead_estado_nonce' );

	$campos = array(
		'Nombre'         => '_motopart_lead_nombre',
		'Documento'      => '_motopart_lead_documento',
		'Teléfono'       => '_motopart_lead_telefono',
		'Correo'         => '_motopart_lead_email',
		'Distrito'       => '_motopart_lead_distrito',
		'Modelo'         => '_motopart_lead_modelo_nombre',
		'Horario'        => '_motopart_lead_horario',
		'Origen'         => '_motopart_lead_origen',
		'Mensaje'        => '_motopart_lead_mensaje',
	);
	?>
	<table class="widefat striped">
		<tbody>
			<?php foreach ( $campos as $etiqueta => $clave ) : ?>
				<?php $valor = (string) get_post_meta( $post->ID, $clave, true ); ?>
				<tr>
					<th style="width:160px"><?php echo esc_html( $etiqueta ); ?></th>
					<td><?php echo $valor ? nl2br( esc_html( $valor ) ) : '—'; ?></td>
				</tr>
			<?php endforeach; ?>
			<tr>
				<th>Financiamiento</th>
				<td><?php echo get_post_meta( $post->ID, '_motopart_lead_financiamiento', true ) ? 'Sí' : 'No'; ?></td>
			</tr>
			<tr>
				<th><label for="motopart_lead_estado">Estado</label></th>
				<td>
					<select name="motopart_lead_estado" id="motopart_lead_estado">
						<?php foreach ( motopart_lead_estados() as $valor => $etiqueta ) : ?>
							<option value="<?php echo esc_attr( $valor ); ?>" <?php selected( (string) get_post_meta( $post->ID, '_motopart_lead_estado', true ), $valor ); ?>>
								<?php echo esc_html( $etiqueta ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
		</tbody>
	</table>
	<?php
}

/**
 * Guarda el estado de la consulta.
 *
 * @param int $post_id ID.
 */
function motopart_lead_guardar_estado( $post_id ) {
	if ( ! isset( $_POST['motopart_lead_estado_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['motopart_lead_estado_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'motopart_lead_estado' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	$estado = isset( $_POST['motopart_lead_estado'] ) ? sanitize_text_field( wp_unslash( $_POST['motopart_lead_estado'] ) ) : '';

	if ( array_key_exists( $estado, motopart_lead_estados() ) ) {
		update_post_meta( $post_id, '_motopart_lead_estado', $estado );
	}
}
add_action( 'save_post_consulta', 'motopart_lead_guardar_estado' );
