<?php
/**
 * Prueba del cliente Factiliza sin WordPress.
 * Ejecutar: php .tmp/test-factiliza.php
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'MINUTE_IN_SECONDS', 60 );
define( 'HOUR_IN_SECONDS', 3600 );
define( 'DAY_IN_SECONDS', 86400 );
define( 'MOTOPART_CORE_VERSION', 'test' );

$GLOBALS['transients'] = array();
$GLOBALS['http_calls'] = 0;
$GLOBALS['http_log']   = array();

class WP_Error {
	public $code;
	public $message;
	public $data;
	public function __construct( $code = '', $message = '', $data = array() ) {
		$this->code    = $code;
		$this->message = $message;
		$this->data    = $data;
	}
	public function get_error_code() {
		return $this->code;
	}
	public function get_error_message() {
		return $this->message;
	}
	public function get_status() {
		return isset( $this->data['status'] ) ? $this->data['status'] : 0;
	}
}

function is_wp_error( $thing ) {
	return $thing instanceof WP_Error;
}

function motopart_setting( $key, $default = '' ) {
	if ( 'factiliza_token' === $key ) {
		return (string) getenv( 'FACT_TOKEN' );
	}
	return $default;
}

function apply_filters( $tag, $value ) {
	return $value;
}

function get_transient( $key ) {
	return isset( $GLOBALS['transients'][ $key ] ) ? $GLOBALS['transients'][ $key ] : false;
}

function set_transient( $key, $value, $ttl = 0 ) {
	$GLOBALS['transients'][ $key ] = $value;
	return true;
}

function sanitize_text_field( $str ) {
	return trim( preg_replace( '/[\r\n\t]+/', ' ', strip_tags( (string) $str ) ) );
}

function home_url( $path = '/' ) {
	return 'https://motoparttoto.pe' . $path;
}

function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}

function wp_salt( $scheme = 'auth' ) {
	return 'test-salt';
}

function add_action() {}
function register_rest_route() {}
function rest_ensure_response( $data ) {
	return $data;
}
function wp_verify_nonce() {
	return true;
}
function get_http_origin() {
	return '';
}
function wp_get_referer() {
	return '';
}

function wp_remote_get( $url, $args = array() ) {
	if ( false !== strpos( $url, '/info/00000001' ) ) { $GLOBALS['http_calls']++; return array( 'response' => array( 'code' => 404 ), 'body' => '{"status":404,"success":false,"message":"No encontrado"}' ); }
	$GLOBALS['http_calls']++;
	$GLOBALS['http_log'][] = $url;

	$ch = curl_init( $url );
	$headers = array();
	foreach ( $args['headers'] as $k => $v ) {
		$headers[] = $k . ': ' . $v;
	}
	curl_setopt_array(
		$ch,
		array(
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_HTTPHEADER     => $headers,
			CURLOPT_TIMEOUT        => 15,
		)
	);
	$body = curl_exec( $ch );
	$code = (int) curl_getinfo( $ch, CURLINFO_HTTP_CODE );
	curl_close( $ch );

	return array(
		'response' => array( 'code' => $code ),
		'body'     => (string) $body,
	);
}

function wp_remote_retrieve_response_code( $response ) {
	return isset( $response['response']['code'] ) ? $response['response']['code'] : 0;
}

function wp_remote_retrieve_body( $response ) {
	return isset( $response['body'] ) ? $response['body'] : '';
}

require __DIR__ . '/../wp-content/plugins/motopart-core/includes/factiliza.php';

$fallos = 0;

function comprobar( $nombre, $condicion, $detalle = '' ) {
	global $fallos;
	if ( $condicion ) {
		echo "OK   $nombre\n";
	} else {
		$fallos++;
		echo "FALLA $nombre $detalle\n";
	}
}

// 1. Validaciones sin red.
comprobar( 'RUC válido (SUNAT 20552103816)', true === motopart_ruc_valido( '20552103816' ) );
comprobar( 'RUC con dígito alterado', false === motopart_ruc_valido( '20552103817' ) );
comprobar( 'RUC con prefijo inválido', false === motopart_ruc_valido( '99552103816' ) );
comprobar( 'RUC con letras', false === motopart_ruc_valido( '20552A03816' ) );

comprobar( 'DNI válido', true === motopart_documento_validar( 'dni', '27427864' ) );
comprobar( 'DNI corto', is_wp_error( motopart_documento_validar( 'dni', '1234567' ) ) );
comprobar( 'DNI en ceros', is_wp_error( motopart_documento_validar( 'dni', '00000000' ) ) );
comprobar( 'Tipo desconocido', is_wp_error( motopart_documento_validar( 'pasaporte', '12345678' ) ) );

// 2. Consulta real de DNI.
$dni = motopart_factiliza_consultar( 'dni', '27427864' );

if ( is_wp_error( $dni ) ) {
	echo 'ERROR DNI: ' . $dni->get_error_message() . "\n";
} else {
	comprobar( 'DNI nombre completo', 'CASTILLO TERRONES, JOSE PEDRO' === $dni['nombre'], $dni['nombre'] );
	comprobar( 'DNI distrito', 'TACABAMBA' === $dni['distrito'], $dni['distrito'] );
	comprobar( 'DNI sin campo foto', ! array_key_exists( 'foto', $dni ) );
	comprobar( 'DNI sin dirección completa', '' === $dni['direccion'] );
}

// 3. Caché: la segunda consulta no debe generar tráfico.
$llamadas_antes = $GLOBALS['http_calls'];
$repetida       = motopart_factiliza_consultar( 'dni', '27427864' );
comprobar( 'Caché evita segunda llamada', $GLOBALS['http_calls'] === $llamadas_antes );
comprobar( 'Caché devuelve los mismos datos', is_array( $repetida ) && $repetida['nombre'] === $dni['nombre'] );

// 4. Consulta real de RUC.
$ruc = motopart_factiliza_consultar( 'ruc', '20552103816' );

if ( is_wp_error( $ruc ) ) {
	echo 'ERROR RUC: ' . $ruc->get_error_message() . "\n";
} else {
	comprobar( 'RUC razón social', 'AGROLIGHT PERU S.A.C.' === $ruc['razon_social'], $ruc['razon_social'] );
	comprobar( 'RUC estado', 'SUSPENSION TEMPORAL' === $ruc['estado'], $ruc['estado'] );
	comprobar( 'RUC dirección', '' !== $ruc['direccion'] );
	comprobar( 'RUC nombre espeja razón social', $ruc['nombre'] === $ruc['razon_social'] );
}

// 5. Documento inexistente: no debe romper y debe cachear el negativo.
$inexistente = motopart_factiliza_consultar( 'dni', '00000001' );
comprobar( 'DNI inexistente devuelve error', is_wp_error( $inexistente ) );
$llamadas_antes = $GLOBALS['http_calls'];
$reintento      = motopart_factiliza_consultar( 'dni', '00000001' );
comprobar( 'Negativo cacheado sin nueva llamada', $GLOBALS['http_calls'] === $llamadas_antes );
comprobar( 'Negativo cacheado devuelve error', is_wp_error( $reintento ) );

// 6. Cuota diaria agotada.
set_transient( 'mp_doc_cuota_' . gmdate( 'Ymd' ), 300, DAY_IN_SECONDS );
$cuota = motopart_factiliza_consultar( 'dni', '87654321' );
comprobar( 'Cuota agotada bloquea la consulta', is_wp_error( $cuota ) && 'motopart_doc_cuota' === $cuota->get_error_code() );

echo "\nLlamadas HTTP: {$GLOBALS['http_calls']}\n";
echo $fallos ? "\nRESULTADO: $fallos fallo(s)\n" : "\nRESULTADO: todas las pruebas pasaron\n";
exit( $fallos ? 1 : 0 );
