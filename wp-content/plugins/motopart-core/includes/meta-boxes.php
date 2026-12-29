<?php
/**
 * Campos personalizados y cajas de edición.
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Definición central de los campos por tipo de contenido.
 *
 * @return array
 */
function motopart_meta_fields() {
	return array(
		'motocicleta' => array(
			'precio_usd'       => array(
				'label'       => 'Precio en USD',
				'type'        => 'decimal',
				'placeholder' => 'Ej. 7699',
				'description' => 'Precio de venta en dólares. Se muestra como US$ 7,699 en el catálogo y en la ficha.',
			),
			'cilindrada'       => array(
				'label'       => 'Cilindrada',
				'type'        => 'text',
				'placeholder' => 'Ej. 249 cc',
			),
			'descripcion_corta' => array(
				'label'       => 'Descripción corta',
				'type'        => 'textarea',
				'rows'        => 3,
				'description' => 'Se muestra en las tarjetas del catálogo.',
			),
			'caracteristicas'  => array(
				'label'       => 'Características destacadas',
				'type'        => 'textarea',
				'rows'        => 5,
				'description' => 'Una característica por línea.',
			),
			'especificaciones' => array(
				'label'       => 'Especificaciones técnicas',
				'type'        => 'specs',
				'description' => 'Agrega cada especificación como Nombre y Valor. Se mostrarán en tarjetas separadas.',
			),
			'colores'          => array(
				'label'       => 'Colores e imágenes',
				'type'        => 'colors',
				'description' => 'Asocia una imagen a cada color. El visitante podrá cambiar la imagen principal desde la ficha.',
			),
			'consumo_ciudad'   => array(
				'label'       => 'Rendimiento en ciudad (km/gal)',
				'type'        => 'text',
				'placeholder' => 'Ej. 72',
				'description' => 'Opcional. Se usa en la calculadora de combustible.',
			),
			'consumo_ruta'     => array(
				'label'       => 'Rendimiento en ruta (km/gal)',
				'type'        => 'text',
				'placeholder' => 'Ej. 94',
				'description' => 'Opcional. Se usa en la calculadora de combustible.',
			),
			'galeria'          => array(
				'label' => 'Galería de fotografías',
				'type'  => 'gallery',
			),
			'ficha_pdf'        => array(
				'label' => 'Ficha técnica PDF',
				'type'  => 'media_pdf',
			),
			'destacado'        => array(
				'label'       => 'Mostrar como modelo destacado',
				'type'        => 'checkbox',
				'description' => 'Aparece en la sección de modelos destacados del Home.',
			),
			'orden'            => array(
				'label'       => 'Orden de presentación',
				'type'        => 'number',
				'description' => 'Número menor aparece primero.',
			),
		),
		'promocion' => array(
			'beneficios'         => array(
				'label'       => 'Beneficios',
				'type'        => 'textarea',
				'rows'        => 4,
				'description' => 'Un beneficio por línea.',
			),
			'condiciones'        => array(
				'label'       => 'Condiciones',
				'type'        => 'textarea',
				'rows'        => 4,
			),
			'fecha_inicio'       => array(
				'label' => 'Fecha de inicio',
				'type'  => 'date',
			),
			'fecha_fin'          => array(
				'label'       => 'Fecha de finalización',
				'type'        => 'date',
				'description' => 'La promoción deja de mostrarse automáticamente al vencer.',
			),
			'estado'             => array(
				'label'   => 'Estado',
				'type'    => 'select',
				'options' => array(
					'activa'   => 'Activa',
					'inactiva' => 'Inactiva',
				),
			),
			'modelo_relacionado' => array(
				'label'     => 'Motocicleta relacionada',
				'type'      => 'post_select',
				'post_type' => 'motocicleta',
			),
			'orden'              => array(
				'label' => 'Orden de presentación',
				'type'  => 'number',
			),
		),
		'proyecto' => array(
			'modelo'       => array(
				'label'       => 'Modelo de motocicleta',
				'type'        => 'post_select',
				'post_type'   => 'motocicleta',
				'description' => 'Opcional. Permite enlazar el proyecto con un modelo del catálogo.',
			),
			'equipamiento' => array(
				'label'       => 'Equipamiento instalado',
				'type'        => 'textarea',
				'rows'        => 6,
				'description' => 'Un elemento por línea.',
			),
			'fecha'        => array(
				'label' => 'Fecha del proyecto',
				'type'  => 'date',
			),
			'cliente'      => array(
				'label'       => 'Cliente o institución',
				'type'        => 'text',
				'description' => 'Publicar únicamente con autorización del cliente.',
			),
			'galeria'      => array(
				'label' => 'Galería',
				'type'  => 'gallery',
			),
		),
		'evento' => array(
			'fecha'         => array(
				'label' => 'Fecha del evento',
				'type'  => 'date',
			),
			'ubicacion'     => array(
				'label' => 'Ubicación',
				'type'  => 'text',
			),
			'enlace'        => array(
				'label'       => 'Enlace de inscripción o información',
				'type'        => 'url',
				'placeholder' => 'https://',
			),
			'estado_evento' => array(
				'label'   => 'Estado del evento',
				'type'    => 'select',
				'options' => array(
					'proximo'   => 'Próximo',
					'finalizado' => 'Finalizado',
				),
			),
			'galeria'       => array(
				'label' => 'Galería',
				'type'  => 'gallery',
			),
		),
		'publicacion' => array(
			'plataforma' => array(
				'label'   => 'Plataforma',
				'type'    => 'select',
				'options' => array(
					'facebook'  => 'Facebook',
					'instagram' => 'Instagram',
					'tiktok'    => 'TikTok',
					'youtube'   => 'YouTube',
				),
			),
			'enlace'     => array(
				'label'       => 'Enlace a la publicación original',
				'type'        => 'url',
				'placeholder' => 'https://',
			),
			'fecha'      => array(
				'label' => 'Fecha de publicación',
				'type'  => 'date',
			),
			'destacado'  => array(
				'label' => 'Publicación destacada',
				'type'  => 'checkbox',
			),
		),
		'page' => array(
			'galeria'         => array(
				'label'       => 'Galería de la página',
				'type'        => 'gallery',
				'description' => 'Se muestra en la página de Soluciones para empresas e instituciones.',
			),
			'seo_title'       => array(
				'label'       => 'Título SEO',
				'type'        => 'text',
				'placeholder' => 'Ej. Motocicletas para empresas y flotas | MOTOPART TOTO',
				'description' => 'Reemplaza el título del navegador y de Google. Máximo recomendado: 60 caracteres.',
			),
			'seo_description' => array(
				'label'       => 'Meta descripción',
				'type'        => 'textarea',
				'rows'        => 3,
				'description' => 'Resumen para Google y redes sociales. Máximo recomendado: 160 caracteres.',
			),
			'seo_keywords'    => array(
				'label'       => 'Palabras clave editoriales',
				'type'        => 'text',
				'description' => 'Separadas por comas. Sirven como guía editorial; no garantizan posicionamiento.',
			),
			'seo_og_image'    => array(
				'label'       => 'Imagen para redes sociales',
				'type'        => 'media',
				'description' => 'Opcional. Si se deja vacía, se usa la imagen principal o el logo.',
			),
			'seo_noindex'     => array(
				'label'          => 'No indexar esta página',
				'type'           => 'checkbox',
				'checkbox_label' => 'Ocultar de buscadores',
			),
		),
	);
}

/**
 * Registra las cajas de edición.
 */
function motopart_add_meta_boxes( $post_type = '', $post = null ) {
	$fields = motopart_meta_fields();

	foreach ( array_keys( $fields ) as $type ) {
		add_meta_box(
			'motopart_details',
			'Información adicional',
			'motopart_render_meta_box',
			$type,
			'normal',
			'high'
		);

		add_meta_box(
			'motopart_help',
			'Guía de contenido',
			'motopart_render_help_box',
			$type,
			'side',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'motopart_add_meta_boxes', 10, 2 );

/**
 * Renderiza la caja de campos.
 *
 * @param WP_Post $post Publicación actual.
 */
function motopart_render_meta_box( $post ) {
	$fields = motopart_meta_fields();
	if ( empty( $fields[ $post->post_type ] ) ) {
		return;
	}

	wp_nonce_field( 'motopart_save_meta', 'motopart_meta_nonce' );

	echo '<div class="motopart-fields">';

	foreach ( $fields[ $post->post_type ] as $key => $field ) {
		if ( 'page' === $post->post_type && 'galeria' === $key && 'page-soluciones-institucionales.php' !== get_page_template_slug( $post->ID ) ) {
			continue;
		}

		$value = get_post_meta( $post->ID, '_motopart_' . $key, true );
		motopart_render_field( $key, $field, $value );
	}

	echo '</div>';
}

/**
 * Normaliza las especificaciones a filas nombre/valor.
 *
 * @param mixed $value Valor guardado o enviado.
 * @return array<int,array{label:string,value:string}>
 */
function motopart_specs_rows( $value ) {
	$rows = array();

	if ( is_array( $value ) ) {
		if ( isset( $value['label'] ) && is_array( $value['label'] ) ) {
			$labels = array_values( $value['label'] );
			$values = isset( $value['value'] ) && is_array( $value['value'] ) ? array_values( $value['value'] ) : array();

			foreach ( $labels as $index => $label ) {
				$rows[] = array(
					'label' => (string) $label,
					'value' => isset( $values[ $index ] ) ? (string) $values[ $index ] : '',
				);
			}

			return $rows;
		}

		foreach ( $value as $row ) {
			if ( is_array( $row ) ) {
				$rows[] = array(
					'label' => isset( $row['label'] ) ? (string) $row['label'] : '',
					'value' => isset( $row['value'] ) ? (string) $row['value'] : '',
				);
			}
		}

		return $rows;
	}

	$lines = preg_split( '/\r\n|\r|\n/', (string) $value );

	foreach ( $lines as $line ) {
		$line = trim( $line );

		if ( '' === $line ) {
			continue;
		}

		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$rows[] = array(
			'label' => $parts[0],
			'value' => isset( $parts[1] ) ? $parts[1] : '',
		);
	}

	return $rows;
}

/**
 * Convierte las filas de especificaciones a texto con una por línea.
 *
 * @param mixed $value Valor enviado.
 * @return string
 */
function motopart_sanitize_specs_value( $value ) {
	$lines = array();

	foreach ( motopart_specs_rows( $value ) as $row ) {
		$label = sanitize_text_field( (string) $row['label'] );
		$text  = sanitize_text_field( (string) $row['value'] );

		if ( '' === $label && '' === $text ) {
			continue;
		}

		$lines[] = ( '' !== $label ? $label : 'Especificación' ) . ' | ' . $text;
	}

	return implode( "\n", $lines );
}

/**
 * Sanitiza un número decimal positivo (precios, medidas).
 *
 * @param mixed $value Valor recibido.
 * @return float
 */
function motopart_sanitize_decimal( $value ) {
	$value = str_replace( ',', '.', trim( (string) $value ) );

	return max( 0, round( (float) $value, 2 ) );
}

/**
 * Normaliza los colores a filas con nombre, color e imagen.
 *
 * @param mixed $value Valor guardado o enviado.
 * @return array<int,array{name:string,hex:string,image:int}>
 */
function motopart_colors_rows( $value ) {
	if ( is_array( $value ) ) {
		if ( isset( $value['name'] ) && is_array( $value['name'] ) ) {
			$names  = array_values( $value['name'] );
			$hexes  = isset( $value['hex'] ) && is_array( $value['hex'] ) ? array_values( $value['hex'] ) : array();
			$images = isset( $value['image'] ) && is_array( $value['image'] ) ? array_values( $value['image'] ) : array();
			$rows   = array();

			foreach ( $names as $index => $name ) {
				$rows[] = array(
					'name'  => (string) $name,
					'hex'   => isset( $hexes[ $index ] ) ? (string) $hexes[ $index ] : '',
					'image' => isset( $images[ $index ] ) ? absint( $images[ $index ] ) : 0,
				);
			}

			return $rows;
		}

		$rows = array();

		foreach ( $value as $row ) {
			if ( is_array( $row ) ) {
				$rows[] = array(
					'name'  => isset( $row['name'] ) ? (string) $row['name'] : '',
					'hex'   => isset( $row['hex'] ) ? (string) $row['hex'] : '',
					'image' => isset( $row['image'] ) ? absint( $row['image'] ) : 0,
				);
			}
		}

		return $rows;
	}

	$decoded = json_decode( (string) $value, true );

	return is_array( $decoded ) ? motopart_colors_rows( $decoded ) : array();
}

/**
 * Sanitiza los colores y los guarda como JSON.
 *
 * @param mixed $value Valor enviado.
 * @return string
 */
function motopart_sanitize_colors_value( $value ) {
	$clean = array();

	foreach ( motopart_colors_rows( $value ) as $row ) {
		$name  = sanitize_text_field( (string) $row['name'] );
		$hex   = sanitize_hex_color( (string) $row['hex'] );
		$image = absint( $row['image'] );

		if ( '' === $name && ! $image ) {
			continue;
		}

		$clean[] = array(
			'name'  => $name,
			'hex'   => $hex ? $hex : '',
			'image' => $image,
		);
	}

	return $clean ? wp_json_encode( $clean ) : '';
}

/**
 * Renderiza un campo individual.
 *
 * @param string $key   Clave sin prefijo.
 * @param array  $field Configuración del campo.
 * @param mixed  $value Valor actual.
 */
function motopart_render_field( $key, $field, $value ) {
	$id          = 'motopart_' . $key;
	$name        = 'motopart[' . $key . ']';
	$type        = isset( $field['type'] ) ? $field['type'] : 'text';
	$description = isset( $field['description'] ) ? $field['description'] : '';
	$placeholder = isset( $field['placeholder'] ) ? $field['placeholder'] : '';

	echo '<div class="motopart-field motopart-field--' . esc_attr( $type ) . '">';
	echo '<label class="motopart-field__label" for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';

	switch ( $type ) {
		case 'textarea':
			printf(
				'<textarea id="%1$s" name="%2$s" rows="%3$d" placeholder="%4$s" class="large-text code">%5$s</textarea>',
				esc_attr( $id ),
				esc_attr( $name ),
				isset( $field['rows'] ) ? absint( $field['rows'] ) : 5,
				esc_attr( $placeholder ),
				esc_textarea( (string) $value )
			);
			break;

		case 'specs':
			$rows = motopart_specs_rows( $value );

			if ( empty( $rows ) ) {
				$rows = array( array( 'label' => '', 'value' => '' ) );
			}

			echo '<div class="motopart-repeater motopart-specs" data-repeater="specs">';
			echo '<div class="motopart-repeater__rows">';

			foreach ( $rows as $row ) {
				echo '<div class="motopart-repeater__row motopart-specs__row">';
				printf(
					'<input type="text" name="%1$s" value="%2$s" placeholder="Nombre" />',
					esc_attr( $name . '[label][]' ),
					esc_attr( $row['label'] )
				);
				printf(
					'<input type="text" name="%1$s" value="%2$s" placeholder="Valor" />',
					esc_attr( $name . '[value][]' ),
					esc_attr( $row['value'] )
				);
				echo '<button type="button" class="button-link motopart-repeater__remove">Quitar</button>';
				echo '</div>';
			}

			echo '</div>';
			echo '<button type="button" class="button motopart-repeater__add" data-repeater-add="specs">Añadir especificación</button>';
			echo '</div>';
			break;

		case 'colors':
			$rows = motopart_colors_rows( $value );

			echo '<div class="motopart-repeater motopart-colors" data-repeater="colors">';
			echo '<div class="motopart-repeater__rows">';

			foreach ( $rows as $row ) {
				$image = absint( $row['image'] );

				echo '<div class="motopart-repeater__row motopart-colors__row">';
				printf(
					'<input type="text" class="motopart-color__name" name="%1$s" value="%2$s" placeholder="Color" />',
					esc_attr( $name . '[name][]' ),
					esc_attr( $row['name'] )
				);
				printf(
					'<input type="color" class="motopart-color__hex" name="%1$s" value="%2$s" />',
					esc_attr( $name . '[hex][]' ),
					esc_attr( $row['hex'] ? $row['hex'] : '#e60012' )
				);
				echo '<div class="motopart-media motopart-color__media" data-mime="image">';
				printf(
					'<input type="hidden" class="motopart-media__input" name="%1$s" value="%2$d" />',
					esc_attr( $name . '[image][]' ),
					$image
				);
				echo '<div class="motopart-media-preview"' . ( $image ? '' : ' hidden' ) . '>';
				if ( $image ) {
					echo wp_get_attachment_image( $image, 'thumbnail', false, array( 'class' => 'motopart-media-preview__img' ) );
				}
				echo '</div>';
				echo '<button type="button" class="button motopart-media__select">Imagen</button> ';
				echo '<button type="button" class="button-link motopart-media__remove"' . ( $image ? '' : ' hidden' ) . '>Quitar</button>';
				echo '</div>';
				echo '<button type="button" class="button-link motopart-repeater__remove">Eliminar</button>';
				echo '</div>';
			}

			echo '</div>';
			echo '<button type="button" class="button motopart-repeater__add" data-repeater-add="colors">Añadir color</button>';
			echo '<p class="description">El visitante podrá cambiar la imagen principal al elegir un color.</p>';
			echo '</div>';
			break;

		case 'select':
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( (array) $field['options'] as $option_value => $option_label ) {
				printf(
					'<option value="%1$s"%2$s>%3$s</option>',
					esc_attr( $option_value ),
					selected( (string) $value, (string) $option_value, false ),
					esc_html( $option_label )
				);
			}
			echo '</select>';
			break;

		case 'checkbox':
			printf(
				'<label class="motopart-checkbox"><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s /> %4$s</label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( (bool) $value, true, false ),
				esc_html( isset( $field['checkbox_label'] ) ? $field['checkbox_label'] : 'Activar' )
			);
			break;

		case 'media':
		case 'media_pdf':
			$attachment_id = absint( $value );
			$mime          = 'media_pdf' === $type ? 'application/pdf' : ( isset( $field['mime'] ) ? $field['mime'] : 'image' );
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

		case 'gallery':
			$ids      = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
			$previews = '';

			foreach ( $ids as $attachment_id ) {
				$previews .= '<span class="motopart-gallery__item" data-id="' . esc_attr( $attachment_id ) . '">' . wp_get_attachment_image( $attachment_id, 'thumbnail' ) . '</span>';
			}

			printf(
				'<div class="motopart-gallery"><input type="hidden" id="%1$s" name="%2$s" value="%3$s" class="motopart-gallery__input" /><div class="motopart-gallery-preview">%4$s</div><p><button type="button" class="button motopart-gallery__select">Seleccionar imágenes</button> <button type="button" class="button-link motopart-gallery__clear">Vaciar galería</button></p></div>',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( implode( ',', $ids ) ),
				$previews
			);
			break;

		case 'post_select':
			$post_type = isset( $field['post_type'] ) ? $field['post_type'] : 'post';
			$items     = get_posts(
				array(
					'post_type'      => $post_type,
					'posts_per_page' => 200,
					'orderby'        => 'title',
					'order'          => 'ASC',
					'post_status'    => array( 'publish', 'draft' ),
				)
			);

			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			echo '<option value="0">— Ninguna —</option>';
			foreach ( $items as $item ) {
				printf(
					'<option value="%1$d"%2$s>%3$s</option>',
					(int) $item->ID,
					selected( (int) $value, (int) $item->ID, false ),
					esc_html( $item->post_title )
				);
			}
			echo '</select>';
			break;

		case 'number':
			printf(
				'<input type="number" step="1" min="0" class="small-text" id="%1$s" name="%2$s" value="%3$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value )
			);
			break;

		case 'decimal':
			printf(
				'<input type="number" step="0.01" min="0" class="small-text" id="%1$s" name="%2$s" value="%3$s" placeholder="%4$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value ),
				esc_attr( $placeholder )
			);
			break;

		case 'date':
			printf(
				'<input type="date" id="%1$s" name="%2$s" value="%3$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value )
			);
			break;

		case 'url':
			printf(
				'<input type="url" class="regular-text" id="%1$s" name="%2$s" value="%3$s" placeholder="%4$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value ),
				esc_attr( $placeholder )
			);
			break;

		default:
			printf(
				'<input type="text" class="regular-text" id="%1$s" name="%2$s" value="%3$s" placeholder="%4$s" />',
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value ),
				esc_attr( $placeholder )
			);
			break;
	}

	if ( $description ) {
		echo '<p class="description">' . esc_html( $description ) . '</p>';
	}

	echo '</div>';
}

/**
 * Guía rápida para el personal.
 *
 * @param WP_Post $post Publicación actual.
 */
function motopart_render_help_box( $post ) {
	$tips = array(
		'motocicleta' => array(
			'Usa una fotografía horizontal de buena calidad como imagen principal.',
			'La descripción corta aparece en el catálogo.',
			'Marca "Modelo destacado" para mostrarlo en el Home.',
			'Agrega una especificación por fila: Nombre y Valor.',
		),
		'promocion'   => array(
			'Completa la fecha de finalización para que venza automáticamente.',
			'Usa una imagen de campaña horizontal.',
			'No publiques beneficios ni precios sin confirmación.',
		),
		'proyecto'    => array(
			'La galería muestra el resultado terminado.',
			'El cliente solo debe publicarse con autorización.',
		),
		'evento'      => array(
			'Marca el estado "Finalizado" cuando el evento termine.',
			'El enlace de inscripción es opcional.',
		),
		'publicacion' => array(
			'Agrega el enlace original de la publicación.',
			'Usa una miniatura propia para evitar dependencias externas.',
			'No inventes métricas ni interacciones.',
		),
		'page'        => array(
			'La galería se muestra en la página de Soluciones para empresas e instituciones.',
			'La primera imagen se muestra a ancho completo; las demás en dos columnas.',
			'Completa el título SEO y la meta descripción para mejorar cómo aparece en Google.',
		),
	);

	echo '<ul class="motopart-help">';
	if ( ! empty( $tips[ $post->post_type ] ) ) {
		foreach ( $tips[ $post->post_type ] as $tip ) {
			echo '<li>' . esc_html( $tip ) . '</li>';
		}
	}
	echo '<li><strong>Guarda los cambios</strong> para actualizar el sitio.</li>';
	echo '</ul>';
}

/**
 * Guarda los campos personalizados.
 *
 * @param int $post_id ID de la publicación.
 */
function motopart_save_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['motopart_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['motopart_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'motopart_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = motopart_meta_fields();
	$type   = get_post_type( $post_id );

	if ( empty( $fields[ $type ] ) ) {
		return;
	}

	$raw = isset( $_POST['motopart'] ) && is_array( $_POST['motopart'] ) ? wp_unslash( $_POST['motopart'] ) : array();

	foreach ( $fields[ $type ] as $key => $field ) {
		$field_type = isset( $field['type'] ) ? $field['type'] : 'text';
		$meta_key   = '_motopart_' . $key;

		if ( 'checkbox' === $field_type ) {
			$value = isset( $raw[ $key ] ) ? 1 : 0;
			update_post_meta( $post_id, $meta_key, $value );
			continue;
		}

		if ( ! isset( $raw[ $key ] ) ) {
			continue;
		}

		$value = $raw[ $key ];

		switch ( $field_type ) {
			case 'textarea':
				$value = sanitize_textarea_field( $value );
				break;
			case 'specs':
				$value = motopart_sanitize_specs_value( $value );
				break;
			case 'colors':
				$value = motopart_sanitize_colors_value( $value );
				break;
			case 'url':
				$value = esc_url_raw( $value );
				break;
			case 'number':
			case 'media':
			case 'media_pdf':
			case 'post_select':
				$value = absint( $value );
				break;
			case 'decimal':
				$value = motopart_sanitize_decimal( $value );
				break;
			case 'gallery':
				$value = motopart_sanitize_id_list( $value );
				break;
			case 'date':
				$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
				break;
			case 'select':
				$options = isset( $field['options'] ) ? array_keys( (array) $field['options'] ) : array();
				$value   = in_array( $value, $options, true ) ? $value : '';
				break;
			default:
				$value = sanitize_text_field( $value );
				break;
		}

		if ( '' === $value || 0 === $value ) {
			delete_post_meta( $post_id, $meta_key );
		} else {
			update_post_meta( $post_id, $meta_key, $value );
		}
	}
}
add_action( 'save_post', 'motopart_save_meta_boxes' );

/**
 * Carga los recursos del administrador en las pantallas de contenido.
 *
 * @param string $hook Hook de la pantalla actual.
 */
function motopart_admin_assets( $hook ) {
	$screen = get_current_screen();
	$allowed = false;

	if ( $screen && 'post' === $screen->base && in_array( $screen->post_type, array( 'motocicleta', 'promocion', 'proyecto', 'evento', 'publicacion', 'page' ), true ) ) {
		$allowed = true;
	}

	if ( false === $allowed && ! empty( $_GET['page'] ) && in_array( $_GET['page'], array( 'motopart-settings', 'motopart-yamaha' ), true ) ) {
		$allowed = true;
	}

	if ( ! $allowed ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'motopart-admin', MOTOPART_CORE_URL . 'assets/css/admin.css', array(), MOTOPART_CORE_VERSION );
	wp_enqueue_script( 'motopart-admin', MOTOPART_CORE_URL . 'assets/js/admin.js', array( 'jquery' ), MOTOPART_CORE_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'motopart_admin_assets' );
