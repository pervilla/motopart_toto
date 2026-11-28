<?php
/**
 * Integración con Factiliza: consulta de DNI y RUC.
 *
 * El token vive únicamente en el servidor (constante en wp-config.php o ajuste
 * guardado). El navegador nunca lo recibe: el frontend llama a un endpoint REST
 * propio que actúa como proxy, aplica validación, límites de uso y caché.
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'MOTOPART_FACTILIZA_API' ) ) {
	define( 'MOTOPART_FACTILIZA_API', 'https://api.factiliza.com/v1/' );
}

/**
 * Devuelve el token configurado.
 *
 * Prioridad: constante MOTOPART_FACTILIZA_TOKEN (wp-config.php) y, si no
 * existe, el ajuste guardado desde el administrador.
 *
 * @return string
 */
function motopart_factiliza_token() {
	if ( defined( 'MOTOPART_FACTILIZA_TOKEN' ) && MOTOPART_FACTILIZA_TOKEN ) {
		return trim( (string) MOTOPART_FACTILIZA_TOKEN );
	}

	return trim( (string) motopart_setting( 'factiliza_token', '' ) );
}

/**
 * Indica si la integración está lista para usarse.
 *
 * @return bool
 */
function motopart_factiliza_activa() {
	return '' !== motopart_factiliza_token();
}

/**
 * Tipos de documento admitidos en el formulario.
 *
 * @return array<string,string>
 */
function motopart_documento_tipos() {
	return array(
		'dni' => 'DNI',
		'ruc' => 'RUC',
	);
}

/**
 * Limpia un número de documento dejando solo dígitos.
 *
 * @param string $numero Número recibido.
 * @return string
 */
function motopart_documento_limpiar( $numero ) {
	return preg_replace( '/\D+/', '', (string) $numero );
}

/**
 * Valida el dígito verificador de un RUC (módulo 11, SUNAT).
 *
 * Evita gastar consultas de la API en números imposibles.
 *
 * @param string $ruc RUC de 11 dígitos.
 * @return bool
 */
function motopart_ruc_valido( $ruc ) {
	$ruc = motopart_documento_limpiar( $ruc );

	if ( 11 !== strlen( $ruc ) || ! ctype_digit( $ruc ) ) {
		return false;
	}

	$prefijos = array( '10', '15', '17', '20' );
	if ( ! in_array( substr( $ruc, 0, 2 ), $prefijos, true ) ) {
		return false;
	}

	$pesos = array( 5, 4, 3, 2, 7, 6, 5, 4, 3, 2 );
	$suma  = 0;

	for ( $i = 0; $i < 10; $i++ ) {
		$suma += (int) $ruc[ $i ] * $pesos[ $i ];
	}

	$resto  = $suma % 11;
	$digito = 11 - $resto;

	if ( 10 === $digito ) {
		$digito = 0;
	} elseif ( 11 === $digito ) {
		$digito = 1;
	}

	return (int) $ruc[10] === $digito;
}

/**
 * Valida tipo y número de documento.
 *
 * @param string $tipo   Tipo: dni o ruc.
 * @param string $numero Número sin formato.
 * @return true|WP_Error
 */
function motopart_documento_validar( $tipo, $numero ) {
	$tipo   = strtolower( (string) $tipo );
	$numero = motopart_documento_limpiar( $numero );

	if ( ! array_key_exists( $tipo, motopart_documento_tipos() ) ) {
		return new WP_Error(
			'motopart_doc_tipo',
			'Selecciona DNI o RUC.',
			array( 'status' => 400 )
		);
	}

	if ( 'dni' === $tipo ) {
		if ( 8 !== strlen( $numero ) || ! ctype_digit( $numero ) || '00000000' === $numero ) {
			return new WP_Error(
				'motopart_doc_invalido',
				'El DNI debe tener 8 dígitos.',
				array( 'status' => 400 )
			);
		}

		return true;
	}

	if ( ! motopart_ruc_valido( $numero ) ) {
		return new WP_Error(
			'motopart_doc_invalido',
			'El RUC no es válido. Verifica los 11 dígitos.',
			array( 'status' => 400 )
		);
	}

	return true;
}

/**
 * Comprueba si queda cuota diaria de consultas.
 *
 * Protege la suscripción frente a un uso masivo desde varias IP.
 *
 * @return bool
 */
function motopart_factiliza_cuota_disponible() {
	$usos = (int) get_transient( 'mp_doc_cuota_' . gmdate( 'Ymd' ) );

	/**
	 * Límite diario de consultas a Factiliza.
	 *
	 * @param int $limite Límite por defecto.
	 */
	$limite = (int) apply_filters( 'motopart_factiliza_daily_limit', 300 );

	return $usos < $limite;
}

/**
 * Registra una consulta contra la cuota diaria.
 */
function motopart_factiliza_consumir_cuota() {
	$clave = 'mp_doc_cuota_' . gmdate( 'Ymd' );
	$usos  = (int) get_transient( $clave );

	set_transient( $clave, $usos + 1, 2 * DAY_IN_SECONDS );
}

/**
 * Devuelve la cuota diaria usada (para el panel).
 *
 * @return int
 */
function motopart_factiliza_cuota_usada() {
	return (int) get_transient( 'mp_doc_cuota_' . gmdate( 'Ymd' ) );
}

/**
 * Construye la URL de consulta.
 *
 * @param string $tipo   Tipo de documento.
 * @param string $numero Número limpio.
 * @return string
 */
function motopart_factiliza_url( $tipo, $numero ) {
	return MOTOPART_FACTILIZA_API . rawurlencode( $tipo ) . '/info/' . rawurlencode( $numero );
}

/**
 * Consulta un documento con caché y manejo de errores.
 *
 * @param string $tipo   Tipo de documento.
 * @param string $numero Número limpio.
 * @return array|WP_Error Datos normalizados o error.
 */
function motopart_factiliza_consultar( $tipo, $numero ) {
	$tipo   = strtolower( (string) $tipo );
	$numero = motopart_documento_limpiar( $numero );
	$clave  = 'mp_doc_' . md5( $tipo . ':' . $numero );
	$cache  = get_transient( $clave );

	if ( is_array( $cache ) ) {
		if ( isset( $cache['__error'] ) ) {
			return new WP_Error(
				'motopart_doc_no_encontrado',
				'No encontramos ese documento. Revisa el número o escribe tus datos manualmente.',
				array( 'status' => 404 )
			);
		}

		return $cache;
	}

	if ( ! motopart_factiliza_activa() ) {
		return new WP_Error(
			'motopart_doc_no_configurado',
			'La consulta de documentos no está configurada.',
			array( 'status' => 503 )
		);
	}

	if ( ! motopart_factiliza_cuota_disponible() ) {
		return new WP_Error(
			'motopart_doc_cuota',
			'El servicio de consulta alcanzó su límite diario. Escribe tus datos manualmente.',
			array( 'status' => 429 )
		);
	}

	motopart_factiliza_consumir_cuota();

	$respuesta = wp_remote_get(
		motopart_factiliza_url( $tipo, $numero ),
		array(
			'timeout'     => 8,
			'redirection' => 0,
			'headers'     => array(
				'Authorization' => 'Bearer ' . motopart_factiliza_token(),
				'Accept'        => 'application/json',
			),
			'user-agent'  => 'MotopartToto/' . ( defined( 'MOTOPART_CORE_VERSION' ) ? MOTOPART_CORE_VERSION : '1.0' ) . '; ' . home_url( '/' ),
		)
	);

	if ( is_wp_error( $respuesta ) ) {
		return new WP_Error(
			'motopart_doc_red',
			'No pudimos consultar el documento. Inténtalo nuevamente en unos minutos.',
			array( 'status' => 503 )
		);
	}

	$codigo = (int) wp_remote_retrieve_response_code( $respuesta );
	$cuerpo = json_decode( wp_remote_retrieve_body( $respuesta ), true );

	if ( 401 === $codigo || 403 === $codigo ) {
		return new WP_Error(
			'motopart_doc_credenciales',
			'El servicio de consulta rechazó las credenciales. Avisa al administrador.',
			array( 'status' => 503 )
		);
	}

	if ( 429 === $codigo ) {
		return new WP_Error(
			'motopart_doc_limite_api',
			'Se alcanzó el límite de consultas por hoy. Escribe tus datos manualmente.',
			array( 'status' => 429 )
		);
	}

	if ( 404 === $codigo || ( is_array( $cuerpo ) && isset( $cuerpo['success'] ) && false === $cuerpo['success'] ) ) {
		set_transient( $clave, array( '__error' => 'no_encontrado' ), 5 * MINUTE_IN_SECONDS );

		return new WP_Error(
			'motopart_doc_no_encontrado',
			'No encontramos ese documento. Revisa el número o escribe tus datos manualmente.',
			array( 'status' => 404 )
		);
	}

	if ( 200 !== $codigo || ! is_array( $cuerpo ) || empty( $cuerpo['data'] ) || ! is_array( $cuerpo['data'] ) ) {
		return new WP_Error(
			'motopart_doc_servicio',
			'El servicio de consulta no está disponible en este momento.',
			array( 'status' => 503 )
		);
	}

	$datos = motopart_factiliza_mapear( $tipo, $cuerpo['data'] );

	if ( empty( $datos['nombre'] ) && empty( $datos['razon_social'] ) ) {
		return new WP_Error(
			'motopart_doc_sin_datos',
			'El documento no devolvió datos. Escríbelos manualmente.',
			array( 'status' => 404 )
		);
	}

	set_transient( $clave, $datos, 12 * HOUR_IN_SECONDS );

	return $datos;
}

/**
 * Normaliza la respuesta de Factiliza y descarta campos innecesarios.
 *
 * Por privacidad solo se conservan los datos que el formulario necesita.
 *
 * @param string $tipo Tipo de documento.
 * @param array  $data Datos crudos.
 * @return array
 */
function motopart_factiliza_mapear( $tipo, $data ) {
	$limpiar = static function ( $valor ) {
		return is_scalar( $valor ) ? sanitize_text_field( (string) $valor ) : '';
	};

	$datos = array(
		'tipo'        => $tipo,
		'numero'      => $limpiar( isset( $data['numero'] ) ? $data['numero'] : '' ),
		'nombre'      => '',
		'razon_social' => '',
		'direccion'   => '',
		'distrito'    => $limpiar( isset( $data['distrito'] ) ? $data['distrito'] : '' ),
		'provincia'   => $limpiar( isset( $data['provincia'] ) ? $data['provincia'] : '' ),
		'departamento' => $limpiar( isset( $data['departamento'] ) ? $data['departamento'] : '' ),
		'estado'      => '',
		'condicion'   => '',
		'fuente'      => 'factiliza',
	);

	if ( 'ruc' === $tipo ) {
		$datos['razon_social'] = $limpiar( isset( $data['nombre_o_razon_social'] ) ? $data['nombre_o_razon_social'] : '' );
		$datos['nombre']       = $datos['razon_social'];
		$datos['direccion']    = $limpiar( isset( $data['direccion_completa'] ) ? $data['direccion_completa'] : ( isset( $data['direccion'] ) ? $data['direccion'] : '' ) );
		$datos['estado']       = $limpiar( isset( $data['estado'] ) ? $data['estado'] : '' );
		$datos['condicion']    = $limpiar( isset( $data['condicion'] ) ? $data['condicion'] : '' );

		return $datos;
	}

	$nombres = $limpiar( isset( $data['nombres'] ) ? $data['nombres'] : '' );
	$paterno = $limpiar( isset( $data['apellido_paterno'] ) ? $data['apellido_paterno'] : '' );
	$materno = $limpiar( isset( $data['apellido_materno'] ) ? $data['apellido_materno'] : '' );

	$datos['nombres']   = $nombres;
	$datos['apellidos'] = trim( $paterno . ' ' . $materno );
	$datos['nombre']    = $limpiar( isset( $data['nombre_completo'] ) ? $data['nombre_completo'] : '' );

	if ( '' === $datos['nombre'] ) {
		$datos['nombre'] = trim( $datos['apellidos'] . ', ' . $nombres );
	}

	return $datos;
}

/**
 * Devuelve la IP del cliente sin confiar en cabeceras falsificables.
 *
 * Si el sitio está detrás de un proxy/CDN, usa el filtro
 * `motopart_client_ip` para leer la cabecera correcta.
 *
 * @return string
 */
function motopart_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '';

	/**
	 * Permite ajustar la IP detectada cuando hay proxy o CDN.
	 *
	 * @param string $ip IP detectada.
	 */
	$ip = (string) apply_filters( 'motopart_client_ip', $ip );

	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : '0.0.0.0';
}

/**
 * Registra un intento y comprueba si se superó el límite.
 *
 * @param string $accion  Identificador de la acción.
 * @param int    $maximo  Intentos permitidos.
 * @param int    $ventana Ventana en segundos.
 * @return bool True si aún está permitido.
 */
function motopart_rate_limit( $accion, $maximo, $ventana ) {
	$clave = 'mp_rl_' . md5( $accion . '|' . motopart_client_ip() );
	$usos  = (int) get_transient( $clave );

	if ( $usos >= $maximo ) {
		return false;
	}

	set_transient( $clave, $usos + 1, $ventana );

	return true;
}

/**
 * Comprueba el origen de la petición (defensa CSRF adicional al nonce).
 *
 * @return bool
 */
function motopart_origen_permitido() {
	$origen = get_http_origin();

	if ( ! $origen ) {
		$referer = wp_get_referer();
		$origen  = $referer ? $referer : '';
	}

	if ( ! $origen ) {
		return true;
	}

	$host_origen = wp_parse_url( $origen, PHP_URL_HOST );

	if ( ! $host_origen ) {
		return false;
	}

	$host_sitio = wp_parse_url( home_url( '/' ), PHP_URL_HOST );

	if ( ! $host_sitio ) {
		return true;
	}

	return strtolower( $host_origen ) === strtolower( $host_sitio );
}

/**
 * Endpoint: consulta de DNI o RUC.
 *
 * @param WP_REST_Request $request Petición.
 * @return WP_REST_Response|WP_Error
 */
function motopart_rest_documento( $request ) {
	$nonce = (string) $request->get_param( 'nonce' );

	if ( ! wp_verify_nonce( $nonce, 'motopart_documento' ) ) {
		return new WP_Error(
			'motopart_nonce',
			'La sesión expiró. Recarga la página e inténtalo de nuevo.',
			array( 'status' => 403 )
		);
	}

	if ( ! motopart_origen_permitido() ) {
		return new WP_Error(
			'motopart_origen',
			'Solicitud no permitida.',
			array( 'status' => 403 )
		);
	}

	// 12 consultas cada 10 minutos por visitante.
	if ( ! motopart_rate_limit( 'documento', 12, 10 * MINUTE_IN_SECONDS ) ) {
		return new WP_Error(
			'motopart_doc_limite',
			'Hiciste demasiadas consultas. Espera unos minutos o escribe tus datos.',
			array( 'status' => 429 )
		);
	}

	$tipo   = strtolower( (string) $request->get_param( 'tipo' ) );
	$numero = motopart_documento_limpiar( $request->get_param( 'numero' ) );

	$validacion = motopart_documento_validar( $tipo, $numero );

	if ( is_wp_error( $validacion ) ) {
		return $validacion;
	}

	$datos = motopart_factiliza_consultar( $tipo, $numero );

	if ( is_wp_error( $datos ) ) {
		return $datos;
	}

	return rest_ensure_response(
		array(
			'ok'   => true,
			'data' => $datos,
		)
	);
}

/**
 * Registra la ruta REST del proxy de documentos.
 */
function motopart_registrar_rutas() {
	register_rest_route(
		'motopart/v1',
		'/documento',
		array(
			'methods'             => 'POST',
			'callback'            => 'motopart_rest_documento',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'motopart_registrar_rutas' );
