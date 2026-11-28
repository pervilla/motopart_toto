<?php
/**
 * Cotizador: formulario de 3 pasos con consulta de DNI/RUC.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Devuelve los modelos publicados para el selector.
 *
 * @return WP_Post[]
 */
function motopart_cotizador_modelos() {
	$modelos = get_posts(
		array(
			'post_type'              => 'motocicleta',
			'post_status'            => 'publish',
			'posts_per_page'         => 100,
			'orderby'                => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return $modelos;
}

/**
 * Configuración que consume el JavaScript del cotizador.
 *
 * @return array
 */
function motopart_cotizador_config() {
	return array(
		'rest'           => esc_url_raw( rest_url( 'motopart/v1/' ) ),
		'nonceDocumento' => wp_create_nonce( 'motopart_documento' ),
		'nonceCotizacion' => wp_create_nonce( 'motopart_cotizacion' ),
		'consultaActiva' => function_exists( 'motopart_factiliza_activa' ) ? (bool) motopart_factiliza_activa() : false,
		'whatsapp'       => esc_url_raw( motopart_whatsapp_link( 'Hola Motopart Toto, deseo cotizar una motocicleta.' ) ),
		'i18n'           => array(
			'consultando'      => 'Consultando…',
			'consultar'        => 'Consultar',
			'verificado'       => 'Datos verificados con RENIEC/SUNAT',
			'verificadoRuc'    => 'Datos verificados con SUNAT',
			'noVerificado'     => 'No pudimos verificar el documento. Puedes escribir tus datos.',
			'camposPendientes' => 'Completa los campos marcados para continuar.',
			'enviando'         => 'Enviando…',
			'errorEnvio'       => 'No pudimos enviar la solicitud. Inténtalo otra vez o escríbenos por WhatsApp.',
			'errorRed'         => 'Revisa tu conexión e inténtalo de nuevo.',
			'gracias'          => 'Recibimos tu cotización.',
			'documentoRequerido' => 'Ingresa tu DNI o RUC de 8 u 11 dígitos.',
		),
	);
}

/**
 * Renderiza el cotizador.
 *
 * @param int $modelo_id Modelo preseleccionado.
 */
function motopart_cotizador( $modelo_id = 0 ) {
	get_template_part(
		'template-parts/forms/cotizador',
		null,
		array( 'modelo_id' => absint( $modelo_id ) )
	);
}

/**
 * Shortcode: [motopart_cotizador modelo="123"].
 *
 * @param array $atts Atributos.
 * @return string
 */
function motopart_cotizador_shortcode( $atts ) {
	$atts = shortcode_atts(
		array( 'modelo' => 0 ),
		$atts,
		'motopart_cotizador'
	);

	ob_start();
	motopart_cotizador( absint( $atts['modelo'] ) );

	return (string) ob_get_clean();
}
add_shortcode( 'motopart_cotizador', 'motopart_cotizador_shortcode' );

/**
 * Indica si la página actual muestra el cotizador.
 *
 * @return bool
 */
function motopart_needs_cotizador() {
	if ( is_singular( 'motocicleta' ) || is_page_template( 'page-cotiza.php' ) ) {
		return true;
	}

	$post = get_post();

	if ( $post && isset( $post->post_content ) && has_shortcode( (string) $post->post_content, 'motopart_cotizador' ) ) {
		return true;
	}

	return false;
}
