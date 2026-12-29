<?php
/**
 * Página de configuración general.
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Definición de todos los ajustes administrables.
 *
 * @return array
 */
function motopart_settings_fields() {
	return array(
		// Empresa.
		'company_name'               => array(
			'section' => 'empresa',
			'label'   => 'Nombre de la empresa',
			'type'    => 'text',
		),
		'company_tagline'            => array(
			'section' => 'empresa',
			'label'   => 'Descritivo corto',
			'type'    => 'text',
		),
		'company_concept'            => array(
			'section' => 'empresa',
			'label'   => 'Concepto institucional',
			'type'    => 'text',
		),
		'company_about'              => array(
			'section'     => 'empresa',
			'label'       => 'Presentación de la empresa',
			'type'        => 'textarea',
			'description' => 'Se muestra en el Home y en la página Nosotros.',
		),

		// Contacto.
		'phone'                      => array(
			'section' => 'contacto',
			'label'   => 'Teléfono principal',
			'type'    => 'text',
		),
		'phone_secondary'            => array(
			'section' => 'contacto',
			'label'   => 'Teléfono secundario',
			'type'    => 'text',
		),
		'whatsapp'                   => array(
			'section'     => 'contacto',
			'label'       => 'WhatsApp',
			'type'        => 'text',
			'description' => 'Incluye el código de país. Ejemplo: 51987654321.',
		),
		'email'                      => array(
			'section' => 'contacto',
			'label'   => 'Correo electrónico',
			'type'    => 'email',
		),
		'address'                    => array(
			'section' => 'contacto',
			'label'   => 'Dirección',
			'type'    => 'text',
		),
		'hours'                      => array(
			'section' => 'contacto',
			'label'   => 'Horario de atención',
			'type'    => 'text',
		),
		'maps_url'                   => array(
			'section'     => 'contacto',
			'label'       => 'Enlace de ubicación',
			'type'        => 'url',
			'description' => 'Enlace a Google Maps u otro mapa.',
		),

		// Redes.
		'facebook_url'               => array(
			'section' => 'redes',
			'label'   => 'Facebook',
			'type'    => 'url',
		),
		'instagram_url'              => array(
			'section' => 'redes',
			'label'   => 'Instagram',
			'type'    => 'url',
		),
		'tiktok_url'                 => array(
			'section' => 'redes',
			'label'   => 'TikTok',
			'type'    => 'url',
		),
		'youtube_url'                => array(
			'section' => 'redes',
			'label'   => 'YouTube',
			'type'    => 'url',
		),

		// Legal.
		'privacy_url'                => array(
			'section' => 'legal',
			'label'   => 'Política de privacidad',
			'type'    => 'url',
		),
		'terms_url'                  => array(
			'section' => 'legal',
			'label'   => 'Términos y condiciones',
			'type'    => 'url',
		),
		'claims_url'                 => array(
			'section'     => 'legal',
			'label'       => 'Libro de Reclamaciones',
			'type'        => 'url',
			'description' => 'Enlace al libro de reclamaciones oficial de la empresa.',
		),

		// Hero.
		'hero_video_id'              => array(
			'section'     => 'portada',
			'label'       => 'Vídeo principal (escritorio)',
			'type'        => 'media',
			'mime'        => 'video',
			'description' => 'Sube el vídeo MP4 a la Biblioteca de Medios y selecciónalo aquí.',
		),
		'hero_video_mobile_id'       => array(
			'section'     => 'portada',
			'label'       => 'Vídeo alternativo (móvil)',
			'type'        => 'media',
			'mime'        => 'video',
			'description' => 'Opcional. Versión vertical o recortada para móviles.',
		),
		'hero_poster_id'             => array(
			'section'     => 'portada',
			'label'       => 'Imagen de portada (poster)',
			'type'        => 'media',
			'mime'        => 'image',
			'description' => 'Se muestra mientras carga el vídeo.',
		),
		'hero_eyebrow'               => array(
			'section' => 'portada',
			'label'   => 'Etiqueta superior',
			'type'    => 'text',
		),
		'hero_title'                 => array(
			'section' => 'portada',
			'label'   => 'Título principal',
			'type'    => 'text',
		),
		'hero_subtitle'              => array(
			'section' => 'portada',
			'label'   => 'Texto secundario',
			'type'    => 'textarea',
		),
		'hero_btn1_text'             => array(
			'section' => 'portada',
			'label'   => 'Botón principal (texto)',
			'type'    => 'text',
		),
		'hero_btn1_url'              => array(
			'section'     => 'portada',
			'label'       => 'Botón principal (enlace)',
			'type'        => 'url',
			'description' => 'Si se deja vacío, enlaza al catálogo de motocicletas.',
		),
		'hero_btn2_text'             => array(
			'section' => 'portada',
			'label'   => 'Botón secundario (texto)',
			'type'    => 'text',
		),
		'hero_btn2_url'              => array(
			'section'     => 'portada',
			'label'       => 'Botón secundario (enlace)',
			'type'        => 'url',
			'description' => 'Si se deja vacío, enlaza a WhatsApp.',
		),

		// Combustible.
		'fuel_price'                 => array(
			'section'     => 'combustible',
			'label'       => 'Precio de referencia por galón',
			'type'        => 'text',
			'description' => 'Se usa como valor inicial en la calculadora. El visitante puede cambiarlo.',
		),
		'fuel_currency'              => array(
			'section' => 'combustible',
			'label'   => 'Símbolo de moneda',
			'type'    => 'text',
		),
		'fuel_city_speed'            => array(
			'section'     => 'combustible',
			'label'       => 'Velocidad promedio en ciudad (km/h)',
			'type'        => 'text',
			'description' => 'Valor de referencia para el cálculo en ciudad.',
		),
		'fuel_route_speed'           => array(
			'section'     => 'combustible',
			'label'       => 'Velocidad promedio en ruta (km/h)',
			'type'        => 'text',
			'description' => 'Valor de referencia para el cálculo en ruta.',
		),

		// SEO.
		'google_site_verification'   => array(
			'section'     => 'seo',
			'label'       => 'Verificación de Google Search Console',
			'type'        => 'text',
			'description' => 'Pega únicamente el valor de la etiqueta google-site-verification.',
		),
		'bing_site_verification'     => array(
			'section'     => 'seo',
			'label'       => 'Verificación de Bing Webmaster Tools',
			'type'        => 'text',
			'description' => 'Pega únicamente el valor de la etiqueta msvalidate.01.',
		),

		// Visibilidad.
		'show_categorias'            => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar categorías', 'type' => 'checkbox' ),
		'show_destacados'            => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar modelos destacados', 'type' => 'checkbox' ),
		'show_personalizacion'       => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar personalización', 'type' => 'checkbox' ),
	'show_personalizacion_menu'  => array(
		'section'     => 'home_visibilidad',
		'label'       => 'Mostrar «Personalización» en el menú',
		'type'        => 'checkbox',
		'description' => 'Desactivado por defecto. Actívalo cuando vuelvan a ofrecer el servicio de personalización; se muestra en el menú principal, el menú lateral y el pie de página.',
	),
		'show_institucional'         => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar soluciones para empresas e instituciones', 'type' => 'checkbox' ),
		'show_promociones'           => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar promociones', 'type' => 'checkbox' ),
		'show_repuestos'             => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar repuestos y accesorios', 'type' => 'checkbox' ),
		'show_servicio'              => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar servicio técnico', 'type' => 'checkbox' ),
		'show_experiencias'          => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar experiencias', 'type' => 'checkbox' ),
		'show_redes'                 => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar redes sociales', 'type' => 'checkbox' ),
		'show_nosotros'              => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar presentación de la empresa', 'type' => 'checkbox' ),
		'show_contacto'              => array( 'section' => 'home_visibilidad', 'label' => 'Mostrar contacto', 'type' => 'checkbox' ),

		// Textos del Home.
		'home_categorias_title'      => array( 'section' => 'home_textos', 'label' => 'Título: Categorías', 'type' => 'text' ),
		'home_categorias_intro'      => array( 'section' => 'home_textos', 'label' => 'Introducción: Categorías', 'type' => 'textarea' ),
		'home_destacados_title'      => array( 'section' => 'home_textos', 'label' => 'Título: Modelos destacados', 'type' => 'text' ),
		'home_destacados_intro'      => array( 'section' => 'home_textos', 'label' => 'Introducción: Modelos destacados', 'type' => 'textarea' ),
		'home_personalizacion_title' => array( 'section' => 'home_textos', 'label' => 'Título: Personalización', 'type' => 'text' ),
		'home_personalizacion_intro' => array( 'section' => 'home_textos', 'label' => 'Introducción: Personalización', 'type' => 'textarea' ),
		'home_institucional_title'   => array( 'section' => 'home_textos', 'label' => 'Título: Institucional', 'type' => 'text' ),
		'home_institucional_intro'   => array( 'section' => 'home_textos', 'label' => 'Introducción: Institucional', 'type' => 'textarea' ),
		'home_promociones_title'     => array( 'section' => 'home_textos', 'label' => 'Título: Promociones', 'type' => 'text' ),
		'home_promociones_intro'     => array( 'section' => 'home_textos', 'label' => 'Introducción: Promociones', 'type' => 'textarea' ),
		'home_repuestos_title'       => array( 'section' => 'home_textos', 'label' => 'Título: Repuestos', 'type' => 'text' ),
		'home_repuestos_intro'       => array( 'section' => 'home_textos', 'label' => 'Introducción: Repuestos', 'type' => 'textarea' ),
		'home_servicio_title'        => array( 'section' => 'home_textos', 'label' => 'Título: Servicio técnico', 'type' => 'text' ),
		'home_servicio_intro'        => array( 'section' => 'home_textos', 'label' => 'Introducción: Servicio técnico', 'type' => 'textarea' ),
		'home_experiencias_title'    => array( 'section' => 'home_textos', 'label' => 'Título: Experiencias', 'type' => 'text' ),
		'home_experiencias_intro'    => array( 'section' => 'home_textos', 'label' => 'Introducción: Experiencias', 'type' => 'textarea' ),
		'home_redes_title'           => array( 'section' => 'home_textos', 'label' => 'Título: Redes sociales', 'type' => 'text' ),
		'home_redes_intro'           => array( 'section' => 'home_textos', 'label' => 'Introducción: Redes sociales', 'type' => 'textarea' ),
		'home_nosotros_title'        => array( 'section' => 'home_textos', 'label' => 'Título: Nosotros', 'type' => 'text' ),
		'home_nosotros_intro'        => array( 'section' => 'home_textos', 'label' => 'Introducción: Nosotros', 'type' => 'textarea' ),
		'home_contacto_title'        => array( 'section' => 'home_textos', 'label' => 'Título: Contacto', 'type' => 'text' ),
		'home_contacto_intro'        => array( 'section' => 'home_textos', 'label' => 'Introducción: Contacto', 'type' => 'textarea' ),

		// Apariencia.
		'paleta'                     => array(
			'section'     => 'apariencia',
			'label'       => 'Paleta del sitio',
			'type'        => 'select',
			'options'     => array(
				'a'      => 'A · Corporativo claro (predeterminada)',
				'b'      => 'B · Azul nocturno',
				'c'      => 'C · Claro con rojo',
				'actual' => 'Oscuro (legado · grafito y rojo)',
			),
			'description' => 'Para comparar sin cambiar la configuración, abre cualquier página con ?paleta=a, ?paleta=b o ?paleta=c.',
		),

		// Integraciones.
		'factiliza_token'            => array(
			'section'     => 'integraciones',
			'label'       => 'Token de Factiliza',
			'type'        => 'password',
			'description' => 'Se usa solo en el servidor para consultar DNI y RUC. Si defines MOTOPART_FACTILIZA_TOKEN en wp-config.php, ese valor tiene prioridad. Déjalo vacío para conservar el actual.',
		),
		'leads_email'                => array(
			'section'     => 'integraciones',
			'label'       => 'Correo que recibe las cotizaciones',
			'type'        => 'email',
			'description' => 'Si está vacío se usa el correo de contacto y, si tampoco existe, el del administrador del sitio.',
		),
	);
}

/**
 * Secciones de la página de configuración.
 *
 * @return array
 */
function motopart_settings_sections() {
	return array(
		'empresa'          => 'Empresa',
		'contacto'         => 'Datos de contacto',
		'redes'            => 'Redes sociales',
		'legal'            => 'Documentos legales',
		'portada'          => 'Portada audiovisual',
		'combustible'      => 'Calculadora de combustible',
		'seo'              => 'SEO y verificaciones',
		'apariencia'       => 'Apariencia',
		'integraciones'    => 'Integraciones y cotizaciones',
		'home_visibilidad' => 'Secciones visibles del Home',
		'home_textos'      => 'Títulos e introducciones del Home',
	);
}

/**
 * Registra ajustes, secciones y campos.
 */
function motopart_register_settings() {
	register_setting(
		'motopart_settings',
		'motopart_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'motopart_sanitize_settings',
			'default'           => motopart_settings_defaults(),
		)
	);

	foreach ( motopart_settings_sections() as $section_id => $section_title ) {
		add_settings_section(
			'motopart_section_' . $section_id,
			$section_title,
			'__return_false',
			'motopart-settings'
		);
	}

	foreach ( motopart_settings_fields() as $key => $field ) {
		add_settings_field(
			'motopart_field_' . $key,
			$field['label'],
			'motopart_render_settings_field',
			'motopart-settings',
			'motopart_section_' . $field['section'],
			array_merge( $field, array( 'key' => $key ) )
		);
	}
}
add_action( 'admin_init', 'motopart_register_settings' );

/**
 * Sanitiza todos los ajustes.
 *
 * @param array $input Valores enviados.
 * @return array
 */
function motopart_sanitize_settings( $input ) {
	$input    = is_array( $input ) ? $input : array();
	$defaults = motopart_settings_defaults();
	$clean    = array();

	foreach ( motopart_settings_fields() as $key => $field ) {
		$type  = isset( $field['type'] ) ? $field['type'] : 'text';
		$value = isset( $input[ $key ] ) ? $input[ $key ] : '';

		switch ( $type ) {
			case 'checkbox':
				$clean[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
				break;
			case 'media':
				$clean[ $key ] = absint( $value );
				break;
			case 'number':
				$clean[ $key ] = absint( $value );
				break;
			case 'url':
				$clean[ $key ] = esc_url_raw( $value );
				break;
			case 'email':
				$clean[ $key ] = sanitize_email( $value );
				break;
			case 'textarea':
				$clean[ $key ] = sanitize_textarea_field( $value );
				break;
			case 'password':
				$value = trim( sanitize_text_field( (string) $value ) );
				// Si el campo llega vacío se conserva el valor guardado.
				$clean[ $key ] = '' !== $value ? $value : (string) motopart_setting( $key, '' );
				break;
			case 'select':
				$opciones      = isset( $field['options'] ) && is_array( $field['options'] ) ? $field['options'] : array();
				$clean[ $key ] = array_key_exists( (string) $value, $opciones ) ? (string) $value : ( isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
				break;
			default:
				$clean[ $key ] = sanitize_text_field( $value );
				break;
		}
	}

	// Conserva claves conocidas no presentes en el formulario.
	foreach ( $defaults as $key => $default ) {
		if ( ! array_key_exists( $key, $clean ) ) {
			$clean[ $key ] = $default;
		}
	}

	return $clean;
}

/**
 * Renderiza un campo de la página de configuración.
 *
 * @param array $args Configuración del campo.
 */
function motopart_render_settings_field( $args ) {
	$key      = $args['key'];
	$settings = motopart_get_settings();
	$value    = isset( $settings[ $key ] ) ? $settings[ $key ] : '';
	$name     = 'motopart_settings[' . $key . ']';
	$id       = 'motopart_settings_' . $key;
	$type     = isset( $args['type'] ) ? $args['type'] : 'text';
	$desc     = isset( $args['description'] ) ? $args['description'] : '';

	switch ( $type ) {
		case 'textarea':
			printf(
				'<textarea id="%1$s" name="%2$s" rows="4" class="large-text">%3$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_textarea( (string) $value )
			);
			break;

		case 'checkbox':
			printf(
				'<label><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s /> Activar</label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( (bool) $value, true, false )
			);
			break;

		case 'media':
			$attachment_id = absint( $value );
			$mime          = isset( $args['mime'] ) ? $args['mime'] : 'image';
			$preview       = '';

			if ( $attachment_id ) {
				if ( 'image' === $mime ) {
					$preview = wp_get_attachment_image( $attachment_id, 'medium', false, array( 'class' => 'motopart-media-preview__img' ) );
				} else {
					$src     = wp_get_attachment_url( $attachment_id );
					$preview = $src ? '<span class="motopart-media-preview__file">' . esc_html( basename( $src ) ) . '</span>' : '';
				}
			}

			printf(
				'<div class="motopart-media" data-mime="%1$s"><input type="hidden" id="%2$s" name="%3$s" value="%4$d" class="motopart-media__input" /><div class="motopart-media-preview"%5$s>%6$s</div><p><button type="button" class="button motopart-media__select">Seleccionar archivo</button> <button type="button" class="button-link motopart-media__remove"%7$s>Quitar</button></p></div>',
				esc_attr( $mime ),
				esc_attr( $id ),
				esc_attr( $name ),
				$attachment_id,
				$attachment_id ? '' : ' hidden',
				$preview,
				$attachment_id ? '' : ' hidden'
			);
			break;

		case 'url':
			printf(
				'<input type="url" class="regular-text" id="%1$s" name="%2$s" value="%3$s" placeholder="https://" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value )
			);
			break;

		case 'email':
			printf(
				'<input type="email" class="regular-text" id="%1$s" name="%2$s" value="%3$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value )
			);
			break;

		case 'password':
			$constante = defined( 'MOTOPART_FACTILIZA_TOKEN' ) && MOTOPART_FACTILIZA_TOKEN;
			printf(
				'<input type="password" class="regular-text" id="%1$s" name="%2$s" value="" autocomplete="new-password" placeholder="%3$s" %4$s />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( '' !== (string) $value ? '•••••••• (guardado)' : 'Pega el token aquí' ),
				$constante ? 'disabled' : ''
			);
			if ( $constante ) {
				echo '<p class="description">El token está definido en <code>wp-config.php</code> y tiene prioridad sobre este campo.</p>';
			}
			break;

		case 'select':
			$opciones = isset( $args['options'] ) && is_array( $args['options'] ) ? $args['options'] : array();
			printf(
				'<select id="%1$s" name="%2$s">',
				esc_attr( $id ),
				esc_attr( $name )
			);
			foreach ( $opciones as $valor_opcion => $etiqueta_opcion ) {
				printf(
					'<option value="%1$s"%2$s>%3$s</option>',
					esc_attr( $valor_opcion ),
					selected( (string) $value, (string) $valor_opcion, false ),
					esc_html( $etiqueta_opcion )
				);
			}
			echo '</select>';
			break;

		default:
			printf(
				'<input type="text" class="regular-text" id="%1$s" name="%2$s" value="%3$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value )
			);
			break;
	}

	if ( $desc ) {
		echo '<p class="description">' . esc_html( $desc ) . '</p>';
	}
}

/**
 * Añade el menú de administración.
 */
function motopart_add_admin_menu() {
	add_menu_page(
		'Motopart Toto',
		'Motopart Toto',
		'manage_motopart',
		'motopart-settings',
		'motopart_render_settings_page',
		'dashicons-motorcycle',
		3
	);

	add_submenu_page(
		'motopart-settings',
		'Configuración general',
		'Configuración general',
		'manage_motopart',
		'motopart-settings',
		'motopart_render_settings_page'
	);
}
add_action( 'admin_menu', 'motopart_add_admin_menu' );

/**
 * Renderiza la página de configuración.
 */
function motopart_render_settings_page() {
	if ( ! current_user_can( 'manage_motopart' ) ) {
		wp_die( esc_html__( 'No tienes permisos para acceder a esta página.', 'motopart-core' ) );
	}

	$has_contact = motopart_has_contact_data();
	?>
	<div class="wrap motopart-settings">
		<h1>Motopart Toto · Configuración general</h1>

		<?php settings_errors(); ?>

		<?php if ( ! $has_contact ) : ?>
			<div class="notice notice-warning">
				<p><strong>Datos de contacto pendientes.</strong> Completa teléfono, WhatsApp, correo y dirección para que el sitio muestre información real.</p>
			</div>
		<?php endif; ?>

		<div class="motopart-settings__layout">
			<form action="options.php" method="post" class="motopart-settings__form">
				<?php
				settings_fields( 'motopart_settings' );
				do_settings_sections( 'motopart-settings' );
				submit_button( 'Guardar configuración' );
				?>
			</form>

			<aside class="motopart-settings__aside">
				<h2>Contenido administrable</h2>
				<p>Gestiona cada tipo de contenido desde el menú lateral:</p>
				<ul>
					<li><strong>Motocicletas:</strong> catálogo y modelos destacados.</li>
					<li><strong>Promociones:</strong> campañas vigentes.</li>
					<li><strong>Proyectos:</strong> personalizaciones y soluciones para empresas e instituciones.</li>
					<li><strong>Eventos:</strong> experiencias y comunidad.</li>
					<li><strong>Publicaciones sociales:</strong> novedades de Facebook y TikTok.</li>
				</ul>
				<p class="description">Las imágenes se cargan desde la Biblioteca de Medios. No elimines archivos que estén en uso.</p>
			</aside>
		</div>
	</div>
	<?php
}
