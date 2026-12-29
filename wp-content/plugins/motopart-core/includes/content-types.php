<?php
/**
 * Tipos de contenido, taxonomías y metadatos.
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra los tipos de contenido del negocio.
 */
function motopart_register_content_types() {
	$types = array(
		'motocicleta' => array(
			'singular' => 'Motocicleta',
			'plural'   => 'Motocicletas',
			'slug'     => 'motocicletas',
			'icon'     => 'dashicons-superhero',
			'archive'  => true,
		),
		'promocion'   => array(
			'singular' => 'Promoción',
			'plural'   => 'Promociones',
			'slug'     => 'promociones',
			'icon'     => 'dashicons-tag',
			'archive'  => true,
		),
		'proyecto'    => array(
			'singular' => 'Proyecto',
			'plural'   => 'Proyectos',
			'slug'     => 'proyectos',
			'icon'     => 'dashicons-hammer',
			'archive'  => true,
		),
		'evento'      => array(
			'singular' => 'Evento',
			'plural'   => 'Eventos',
			'slug'     => 'experiencias',
			'icon'     => 'dashicons-calendar-alt',
			'archive'  => true,
		),
		'publicacion' => array(
			'singular' => 'Publicación social',
			'plural'   => 'Publicaciones sociales',
			'slug'     => 'publicaciones',
			'icon'     => 'dashicons-share',
			'archive'  => false,
		),
	);

	foreach ( $types as $post_type => $config ) {
		$labels = array(
			'name'                  => $config['plural'],
			'singular_name'         => $config['singular'],
			'menu_name'             => $config['plural'],
			'name_admin_bar'        => $config['singular'],
			'add_new'               => 'Añadir nueva',
			'add_new_item'          => 'Añadir ' . strtolower( $config['singular'] ),
			'new_item'              => 'Nueva ' . strtolower( $config['singular'] ),
			'edit_item'             => 'Editar ' . strtolower( $config['singular'] ),
			'view_item'             => 'Ver ' . strtolower( $config['singular'] ),
			'view_items'            => 'Ver ' . $config['plural'],
			'all_items'             => 'Todas',
			'search_items'          => 'Buscar',
			'not_found'             => 'No se encontraron elementos.',
			'not_found_in_trash'    => 'No hay elementos en la papelera.',
			'featured_image'        => 'Imagen principal',
			'set_featured_image'    => 'Establecer imagen principal',
			'remove_featured_image' => 'Quitar imagen principal',
			'use_featured_image'    => 'Usar como imagen principal',
			'archives'              => 'Archivo de ' . $config['plural'],
			'item_published'        => 'Publicado.',
			'item_updated'          => 'Actualizado.',
		);

		$supports = array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' );
		if ( 'motocicleta' === $post_type || 'proyecto' === $post_type ) {
			$supports[] = 'page-attributes';
		}

		register_post_type(
			$post_type,
			array(
				'labels'             => $labels,
				'public'             => true,
				'show_in_rest'       => true,
				'has_archive'        => $config['archive'],
				'menu_icon'          => $config['icon'],
				'menu_position'      => 20,
				'rewrite'            => array( 'slug' => $config['slug'], 'with_front' => false ),
				'supports'           => $supports,
				'capability_type'    => 'post',
				'map_meta_cap'       => true,
				'hierarchical'       => false,
				'publicly_queryable' => true,
				'show_ui'            => true,
				'show_in_menu'       => true,
			)
		);
	}
}
add_action( 'init', 'motopart_register_content_types' );

/**
 * Registra las taxonomías.
 */
function motopart_register_taxonomies() {
	register_taxonomy(
		'segmento',
		array( 'motocicleta' ),
		array(
			'labels'            => array(
				'name'              => 'Segmentos',
				'singular_name'     => 'Segmento',
				'search_items'      => 'Buscar segmentos',
				'all_items'         => 'Todos los segmentos',
				'parent_item'       => 'Segmento superior',
				'parent_item_colon' => 'Segmento superior:',
				'edit_item'         => 'Editar segmento',
				'update_item'       => 'Actualizar segmento',
				'add_new_item'      => 'Añadir segmento',
				'new_item_name'     => 'Nuevo segmento',
				'menu_name'         => 'Segmentos',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'segmento', 'with_front' => false ),
		)
	);

	register_taxonomy(
		'categoria_proyecto',
		array( 'proyecto' ),
		array(
			'labels'            => array(
				'name'          => 'Categorías de proyecto',
				'singular_name' => 'Categoría de proyecto',
				'search_items'  => 'Buscar categorías',
				'all_items'     => 'Todas las categorías',
				'edit_item'     => 'Editar categoría',
				'update_item'   => 'Actualizar categoría',
				'add_new_item'  => 'Añadir categoría',
				'new_item_name' => 'Nueva categoría',
				'menu_name'     => 'Categorías',
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'categoria-proyecto', 'with_front' => false ),
		)
	);
}
add_action( 'init', 'motopart_register_taxonomies' );

/**
 * Registra los metadatos de los tipos de contenido para REST y Gutenberg.
 */
function motopart_register_meta_fields() {
	if ( ! function_exists( 'motopart_meta_fields' ) ) {
		return;
	}

	$auth_callback = function () {
		return current_user_can( 'edit_posts' );
	};

	foreach ( motopart_meta_fields() as $post_type => $fields ) {
		foreach ( $fields as $key => $field ) {
			$type = isset( $field['type'] ) ? $field['type'] : 'text';

			switch ( $type ) {
				case 'number':
				case 'media':
				case 'media_pdf':
				case 'post_select':
					$meta_type = 'integer';
					$sanitize  = 'absint';
					break;
				case 'decimal':
					$meta_type = 'number';
					$sanitize  = 'motopart_sanitize_decimal';
					break;
				case 'checkbox':
					$meta_type = 'boolean';
					$sanitize  = 'rest_sanitize_boolean';
					break;
				case 'textarea':
					$meta_type = 'string';
					$sanitize  = 'sanitize_textarea_field';
					break;
				case 'url':
					$meta_type = 'string';
					$sanitize  = 'esc_url_raw';
					break;
				case 'gallery':
					$meta_type = 'string';
					$sanitize  = 'motopart_sanitize_id_list';
					break;
				case 'specs':
					$meta_type = 'string';
					$sanitize  = 'motopart_sanitize_specs_value';
					break;
				case 'colors':
					$meta_type = 'string';
					$sanitize  = 'motopart_sanitize_colors_value';
					break;
				default:
					$meta_type = 'string';
					$sanitize  = 'sanitize_text_field';
					break;
			}

			register_post_meta(
				$post_type,
				'_motopart_' . $key,
				array(
					'type'              => $meta_type,
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => $sanitize,
					'auth_callback'     => $auth_callback,
				)
			);
		}
	}
}
add_action( 'init', 'motopart_register_meta_fields' );

/**
 * Sanitiza una lista de IDs separada por comas.
 *
 * @param string $value Valor recibido.
 * @return string
 */
function motopart_sanitize_id_list( $value ) {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );

	return implode( ',', array_unique( $ids ) );
}

/**
 * Crea las páginas principales en la activación del plugin.
 */
function motopart_create_default_pages() {
	$pages = array(
		'personalizacion'            => array(
			'title'    => 'Personalización',
			'template' => 'page-personalizacion.php',
			'excerpt'  => 'Accesorios, equipamiento y adaptaciones para tu Yamaha.',
		),
		'soluciones-empresariales'   => array(
			'title'    => 'Soluciones para empresas e instituciones',
			'template' => 'page-soluciones-institucionales.php',
			'excerpt'  => 'Motocicletas para empresas, flotas institucionales y proyectos de personalización en Perú.',
		),
		'repuestos-y-accesorios'     => array(
			'title'    => 'Repuestos y accesorios',
			'template' => 'page-repuestos-y-accesorios.php',
			'excerpt'  => 'Repuestos, accesorios, lubricantes y equipamiento.',
		),
		'servicio-tecnico'           => array(
			'title'    => 'Servicio técnico',
			'template' => 'page-servicio-tecnico.php',
			'excerpt'  => 'Mantenimiento y atención para tu motocicleta.',
		),
		'nosotros'                   => array(
			'title'    => 'Nosotros',
			'template' => 'page-nosotros.php',
			'excerpt'  => 'Pasión por las motocicletas, tecnología y atención cercana.',
		),
		'contacto'                   => array(
			'title'    => 'Contacto',
			'template' => 'page-contacto.php',
			'excerpt'  => 'Canales de atención y ubicación.',
		),
		'cotiza'                     => array(
			'title'    => 'Cotiza tu Yamaha',
			'template' => 'page-cotiza.php',
			'excerpt'  => 'Dinos qué modelo te interesa y te enviamos precio, disponibilidad y opciones de financiamiento.',
		),
	);

	foreach ( $pages as $slug => $config ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $config['title'],
				'post_name'    => $slug,
				'post_excerpt' => $config['excerpt'],
			)
		);

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', $config['template'] );
		}
	}
}

/**
 * Crea términos iniciales de segmentos y proyectos.
 */
function motopart_create_default_terms() {
	if ( ! taxonomy_exists( 'segmento' ) ) {
		motopart_register_taxonomies();
	}

	// Categorías de motos equivalentes a las de Yamaha Motor Perú.
	$segments = array( 'Scooter', 'Street', 'Todo Terreno', 'MT Series', 'Super Sport', 'Super Touring', 'Cross / Enduro' );
	foreach ( $segments as $segment ) {
		if ( ! term_exists( $segment, 'segmento' ) ) {
			wp_insert_term( $segment, 'segmento' );
		}
	}

	$categories = array( 'Personalización', 'Institucional' );
	foreach ( $categories as $category ) {
		if ( ! term_exists( $category, 'categoria_proyecto' ) ) {
			wp_insert_term( $category, 'categoria_proyecto' );
		}
	}
}
