<?php
/**
 * Funciones auxiliares y valores por defecto del plugin.
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores por defecto de la configuración general.
 *
 * Los textos iniciales son institucionales y no contienen datos comerciales
 * ficticios. Los datos de contacto quedan vacíos hasta que el cliente los
 * configure en el administrador.
 *
 * @return array
 */
function motopart_settings_defaults() {
	return array(
		// Empresa.
		'company_name'             => 'MOTOPART TOTO S.A.C.',
		'company_tagline'          => 'Concesionario Yamaha',
		'company_concept'          => 'Evolucionamos contigo.',
		'company_about'            => '',

		// Contacto.
		'phone'                    => '',
		'phone_secondary'          => '',
		'whatsapp'                 => '',
		'email'                    => '',
		'address'                  => '',
		'hours'                    => '',
		'maps_url'                 => '',

		// Redes sociales.
		'facebook_url'             => '',
		'instagram_url'            => '',
		'tiktok_url'               => '',
		'youtube_url'              => '',

		// Documentos legales.
		'privacy_url'              => '',
		'terms_url'                => '',
		'claims_url'               => '',

		// Portada audiovisual.
		'hero_video_id'            => 0,
		'hero_video_mobile_id'     => 0,
		'hero_poster_id'           => 0,
		'hero_eyebrow'             => 'Yamaha · Motopart Toto',
		'hero_title'               => 'Evolucionamos contigo.',
		'hero_subtitle'            => 'La pasión por Yamaha se vive en cada recorrido. Descubre motocicletas, accesorios y soluciones para cada camino.',
		'hero_btn1_text'           => 'Explorar motocicletas',
		'hero_btn1_url'            => '',
		'hero_btn2_text'           => 'Cotiza tu Yamaha',
		'hero_btn2_url'            => '',

		// Calculadora de combustible.
		'fuel_price'               => '',
		'fuel_currency'            => 'S/',
		'fuel_city_speed'          => '30',
		'fuel_route_speed'         => '80',

		// Integraciones y consultas.
		'factiliza_token'          => '',
		'leads_email'              => '',
		'paleta'                   => 'a',

		// SEO.
		'google_site_verification' => '',
		'bing_site_verification'   => '',

		// Visibilidad de secciones del Home.
		'show_categorias'          => 1,
		'show_destacados'          => 1,
		'show_personalizacion'     => 1,
		'show_personalizacion_menu' => 0,
		'show_institucional'       => 1,
		'show_promociones'         => 1,
		'show_repuestos'           => 1,
		'show_servicio'            => 1,
		'show_experiencias'        => 1,
		'show_redes'               => 1,
		'show_nosotros'            => 1,
		'show_contacto'            => 1,

		// Titulares e introducciones del Home.
		'home_categorias_title'    => 'Categorías',
		'home_categorias_intro'    => 'Encuentra la Yamaha que se adapta a tu forma de rodar.',
		'home_destacados_title'    => 'Modelos destacados',
		'home_destacados_intro'    => 'Conoce la gama disponible y solicita asesoría personalizada.',
		'home_personalizacion_title' => 'Personaliza tu Yamaha',
		'home_personalizacion_intro' => 'Adaptamos tu motocicleta con accesorios, equipamiento y soluciones a la medida.',
		'home_institucional_title' => 'Soluciones para empresas e instituciones',
		'home_institucional_intro' => 'Motocicletas, equipamiento y personalización para empresas, instituciones y flotas operativas.',
		'home_promociones_title'   => 'Promociones vigentes',
		'home_promociones_intro'   => 'Campañas y beneficios disponibles por tiempo limitado.',
		'home_repuestos_title'     => 'Repuestos y accesorios',
		'home_repuestos_intro'     => 'Repuestos, accesorios, lubricantes y equipamiento para tu motocicleta.',
		'home_servicio_title'      => 'Servicio técnico',
		'home_servicio_intro'      => 'Mantenimiento y atención especializada para que tu Yamaha rinda siempre.',
		'home_experiencias_title'  => 'Experiencias y comunidad',
		'home_experiencias_intro'  => 'Actividades, encuentros y novedades de la comunidad Motopart Toto.',
		'home_redes_title'         => 'Novedades y redes sociales',
		'home_redes_intro'         => 'Sigue nuestras publicaciones y mantente al día.',
		'home_nosotros_title'      => 'MOTOPART TOTO',
		'home_nosotros_intro'      => 'Pasión por las motocicletas, tecnología y atención cercana.',
		'home_contacto_title'      => 'Hablemos',
		'home_contacto_intro'      => 'Estamos para ayudarte a elegir, equipar y mantener tu motocicleta.',
	);
}

/**
 * Devuelve toda la configuración combinada con los valores por defecto.
 *
 * @return array
 */
function motopart_get_settings() {
	static $settings = null;

	if ( null === $settings ) {
		$saved    = get_option( 'motopart_settings', array() );
		$saved    = is_array( $saved ) ? $saved : array();
		$settings = wp_parse_args( $saved, motopart_settings_defaults() );
	}

	return $settings;
}

/**
 * Devuelve un ajuste concreto.
 *
 * @param string $key     Clave del ajuste.
 * @param mixed  $default Valor por defecto adicional.
 * @return mixed
 */
function motopart_setting( $key, $default = '' ) {
	$settings = motopart_get_settings();

	if ( array_key_exists( $key, $settings ) && '' !== $settings[ $key ] && null !== $settings[ $key ] ) {
		return $settings[ $key ];
	}

	return $default;
}

/**
 * Devuelve un campo personalizado con prefijo propio.
 *
 * @param int    $post_id ID del contenido.
 * @param string $key     Clave sin prefijo.
 * @param mixed  $default Valor por defecto.
 * @return mixed
 */
function motopart_get_meta( $post_id, $key, $default = '' ) {
	$value = get_post_meta( (int) $post_id, '_motopart_' . $key, true );

	if ( '' === $value || null === $value || false === $value ) {
		return $default;
	}

	return $value;
}

/**
 * Devuelve el precio en dólares de una motocicleta.
 *
 * @param int $post_id ID de la motocicleta.
 * @return float
 */
function motopart_moto_price_usd( $post_id ) {
	return (float) motopart_get_meta( $post_id, 'precio_usd', 0 );
}

/**
 * Formatea un importe en dólares con el estilo de Yamaha Motor Perú.
 *
 * Ejemplo: 7699 → "US$ 7,699".
 *
 * @param float $amount Importe.
 * @return string
 */
function motopart_format_price_usd( $amount ) {
	$amount   = (float) $amount;
	$decimals = ( floor( $amount ) === $amount ) ? 0 : 2;

	if ( $amount <= 0 ) {
		return '';
	}

	return 'US$ ' . number_format( $amount, $decimals, '.', ',' );
}

/**
 * Devuelve el número de WhatsApp en formato internacional sin símbolos.
 *
 * @return string
 */
function motopart_whatsapp_number() {
	$number = (string) motopart_setting( 'whatsapp', '' );

	return preg_replace( '/\D+/', '', $number );
}

/**
 * Construye un enlace de WhatsApp con mensaje opcional.
 *
 * Si todavía no se configuró un número, se devuelve un enlace wa.me válido
 * que permite elegir el contacto sin inventar datos.
 *
 * @param string $message Mensaje contextual.
 * @return string
 */
function motopart_whatsapp_url( $message = '' ) {
	$number = motopart_whatsapp_number();
	$url    = $number ? 'https://wa.me/' . $number : 'https://wa.me/';

	$message = trim( (string) $message );
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}

	return $url;
}

/**
 * Devuelve las redes sociales configuradas.
 *
 * @return array<string,string>
 */
function motopart_social_links() {
	$networks = array(
		'facebook'  => motopart_setting( 'facebook_url', '' ),
		'instagram' => motopart_setting( 'instagram_url', '' ),
		'tiktok'    => motopart_setting( 'tiktok_url', '' ),
		'youtube'   => motopart_setting( 'youtube_url', '' ),
	);

	return array_filter( $networks );
}

/**
 * Normaliza un teléfono para usar en enlaces tel:.
 *
 * @param string $phone Teléfono.
 * @return string
 */
function motopart_tel_href( $phone ) {
	$phone = preg_replace( '/[^\d+]/', '', (string) $phone );

	return $phone ? 'tel:' . $phone : '';
}

/**
 * Comprueba si hay algún dato de contacto configurado.
 *
 * @return bool
 */
function motopart_has_contact_data() {
	foreach ( array( 'phone', 'whatsapp', 'email', 'address' ) as $key ) {
		if ( '' !== (string) motopart_setting( $key, '' ) ) {
			return true;
		}
	}

	return false;
}
