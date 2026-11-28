<?php
/**
 * Metadatos SEO, Open Graph y datos estructurados.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Une fragmentos de texto como oraciones sin duplicar puntos.
 *
 * @param array $parts Fragmentos.
 * @return string
 */
function motopart_seo_sentence_join( $parts ) {
	$clean = array();

	foreach ( $parts as $part ) {
		$part = rtrim( trim( (string) $part ), ". \t\n\r\0\x0B" );

		if ( '' !== $part ) {
			$clean[] = $part;
		}
	}

	return $clean ? implode( '. ', $clean ) . '.' : '';
}

/**
 * Permite que el título SEO configurado reemplace el título del documento.
 *
 * @param string $title Título actual.
 * @return string
 */
function motopart_filter_document_title( $title ) {
	if ( is_singular() ) {
		$custom = trim( (string) motopart_meta_value( get_queried_object_id(), 'seo_title', '' ) );

		if ( $custom ) {
			return $custom;
		}
	}

	return $title;
}
add_filter( 'pre_get_document_title', 'motopart_filter_document_title' );

/**
 * Construye la descripción de la página actual.
 *
 * @return string
 */
function motopart_seo_description() {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$custom  = (string) motopart_meta_value( $post_id, 'seo_description', '' );

		if ( $custom ) {
			return wp_trim_words( wp_strip_all_tags( $custom ), 40, '…' );
		}
	}

	if ( is_front_page() ) {
		$description = motopart_seo_sentence_join(
			array(
				motopart_opt( 'company_tagline', '' ),
				motopart_opt( 'company_concept', '' ),
				motopart_opt( 'company_about', '' ),
			)
		);

		if ( $description ) {
			return wp_trim_words( wp_strip_all_tags( $description ), 32, '…' );
		}
	}

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$custom  = motopart_meta_value( $post_id, 'descripcion_corta', '' );

		if ( $custom ) {
			return wp_trim_words( wp_strip_all_tags( $custom ), 32, '…' );
		}

		$excerpt = get_the_excerpt( $post_id );
		if ( $excerpt ) {
			return wp_trim_words( wp_strip_all_tags( $excerpt ), 32, '…' );
		}
	}

	if ( is_archive() ) {
		$description = get_the_archive_description();
		if ( $description ) {
			return wp_trim_words( wp_strip_all_tags( $description ), 32, '…' );
		}
	}

	return wp_trim_words( wp_strip_all_tags( get_bloginfo( 'description' ) ), 32, '…' );
}

/**
 * Devuelve la imagen para compartir.
 *
 * @return string
 */
function motopart_seo_image() {
	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$image_id = (int) motopart_meta_value( $post_id, 'seo_og_image', 0 );

		if ( $image_id ) {
			$url = wp_get_attachment_image_url( $image_id, 'full' );

			if ( $url ) {
				return $url;
			}
		}

		$url = motopart_post_image_url( $post_id, 'motopart-wide' );

		if ( $url ) {
			return $url;
		}
	}

	if ( is_front_page() ) {
		$poster = motopart_hero_poster_url();

		if ( $poster ) {
			return $poster;
		}
	}

	return motopart_logo_url();
}

/**
 * Imprime las etiquetas SEO y Open Graph.
 */
function motopart_print_seo_tags() {
	$description = motopart_seo_description();
	$image       = motopart_seo_image();
	$title       = wp_get_document_title();
	$url         = home_url( '/' );

	if ( is_singular() ) {
		$url = get_permalink();
	} elseif ( is_archive() ) {
		$url = get_pagenum_link( 1, false );
	} elseif ( is_search() ) {
		$url = get_search_link();
	}

	if ( $description ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
	}

	$google_verification = motopart_opt( 'google_site_verification', '' );
	if ( $google_verification ) {
		printf( '<meta name="google-site-verification" content="%s" />' . "\n", esc_attr( $google_verification ) );
	}

	$bing_verification = motopart_opt( 'bing_site_verification', '' );
	if ( $bing_verification ) {
		printf( '<meta name="msvalidate.01" content="%s" />' . "\n", esc_attr( $bing_verification ) );
	}

	printf( '<meta property="og:locale" content="%s" />' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s" />' . "\n", esc_attr( is_singular( 'post' ) ? 'article' : 'website' ) );
	printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $url ) );
	printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( get_bloginfo( 'name' ) ) );

	if ( $description ) {
		printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $description ) );
	}

	if ( $image ) {
		printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $image ) );
		printf( '<meta property="og:image:alt" content="%s" />' . "\n", esc_attr( $title ) );
	}

	printf( '<meta name="twitter:card" content="%s" />' . "\n", 'summary_large_image' );
	printf( '<meta name="twitter:title" content="%s" />' . "\n", esc_attr( $title ) );

	if ( $description ) {
		printf( '<meta name="twitter:description" content="%s" />' . "\n", esc_attr( $description ) );
	}

	if ( $image ) {
		printf( '<meta name="twitter:image" content="%s" />' . "\n", esc_url( $image ) );
	}
}
add_action( 'wp_head', 'motopart_print_seo_tags', 5 );

/**
 * Agrega noindex cuando la página lo solicita.
 *
 * @param array $robots Directivas.
 * @return array
 */
function motopart_filter_robots( $robots ) {
	if ( is_singular() && motopart_meta_value( get_queried_object_id(), 'seo_noindex', false ) ) {
		$robots['noindex'] = true;
		$robots['nofollow'] = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'motopart_filter_robots' );

/**
 * Datos estructurados de la organización.
 *
 * @return array|null
 */
function motopart_schema_organization() {
	$name = motopart_opt( 'company_name', get_bloginfo( 'name' ) );

	if ( ! $name ) {
		return null;
	}

	$org = array(
		'@type' => 'Organization',
		'@id'   => home_url( '/#organization' ),
		'name'  => $name,
		'url'   => home_url( '/' ),
	);

	$description = motopart_seo_sentence_join(
		array(
			motopart_opt( 'company_tagline', '' ),
			motopart_opt( 'company_concept', '' ),
			motopart_opt( 'company_about', '' ),
		)
	);
	if ( $description ) {
		$org['description'] = wp_strip_all_tags( $description );
	}

	$logo = motopart_logo_url();
	if ( $logo ) {
		$org['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => $logo,
		);
	}

	$social = function_exists( 'motopart_social_links' ) ? motopart_social_links() : array();
	if ( $social ) {
		$org['sameAs'] = array_values( $social );
	}

	$phone = motopart_opt( 'phone', '' );
	$email = motopart_opt( 'email', '' );

	if ( $phone || $email ) {
		$contact = array(
			'@type'           => 'ContactPoint',
			'contactType'     => 'customer service',
			'areaServed'      => 'PE',
			'availableLanguage' => array( 'es' ),
		);

		if ( $phone ) {
			$contact['telephone'] = $phone;
		}

		if ( $email ) {
			$contact['email'] = $email;
		}

		$org['contactPoint'] = array( $contact );
	}

	return $org;
}

/**
 * Datos estructurados del establecimiento principal.
 *
 * @return array|null
 */
function motopart_schema_local_business() {
	$name  = motopart_opt( 'company_name', get_bloginfo( 'name' ) );
	$phone = motopart_opt( 'phone', '' );
	$email = motopart_opt( 'email', '' );
	$addr  = motopart_opt( 'address', '' );

	if ( ! $name || ( ! $phone && ! $addr ) ) {
		return null;
	}

	$data = array(
		'@type'             => 'LocalBusiness',
		'@id'               => home_url( '/#localbusiness' ),
		'name'              => $name,
		'url'               => home_url( '/' ),
		'parentOrganization' => array( '@id' => home_url( '/#organization' ) ),
	);

	$logo = motopart_logo_url();
	if ( $logo ) {
		$data['image'] = $logo;
	}

	if ( $phone ) {
		$data['telephone'] = $phone;
	}

	if ( $email ) {
		$data['email'] = $email;
	}

	if ( $addr ) {
		$data['address'] = array(
			'@type'         => 'PostalAddress',
			'streetAddress' => $addr,
			'addressCountry' => 'PE',
		);
	}

	return $data;
}

/**
 * Datos estructurados de la ruta de navegación.
 *
 * @return array|null
 */
function motopart_schema_breadcrumbs() {
	if ( ! is_singular() ) {
		return null;
	}

	$post_id = get_queried_object_id();

	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => get_permalink( $post_id ) . '#breadcrumb',
		'itemListElement' => array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => 'Inicio',
				'item'     => home_url( '/' ),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => get_the_title( $post_id ),
				'item'     => get_permalink( $post_id ),
			),
		),
	);
}

/**
 * Datos estructurados del servicio institucional.
 *
 * @return array|null
 */
function motopart_schema_service() {
	if ( ! is_page_template( 'page-soluciones-institucionales.php' ) ) {
		return null;
	}

	$post_id = get_queried_object_id();
	$data    = array(
		'@type'       => 'Service',
		'@id'         => get_permalink( $post_id ) . '#service',
		'name'        => 'Motocicletas para empresas y flotas',
		'serviceType' => 'Motocicletas para empresas, flotas e instituciones',
		'provider'    => array( '@id' => home_url( '/#organization' ) ),
		'areaServed'  => array(
			'@type' => 'Country',
			'name'  => 'Perú',
		),
		'url'         => get_permalink( $post_id ),
	);

	$description = motopart_seo_description();
	if ( $description ) {
		$data['description'] = $description;
	}

	return $data;
}

/**
 * Datos estructurados de preguntas frecuentes.
 *
 * @return array|null
 */
function motopart_schema_faq() {
	if ( ! is_page_template( 'page-soluciones-institucionales.php' ) || ! function_exists( 'motopart_institutional_faqs' ) ) {
		return null;
	}

	$faqs = motopart_institutional_faqs();
	if ( ! $faqs ) {
		return null;
	}

	$entities = array();
	foreach ( $faqs as $faq ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $faq['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['answer'],
			),
		);
	}

	return array(
		'@type'      => 'FAQPage',
		'@id'        => get_permalink() . '#faq',
		'mainEntity' => $entities,
	);
}

/**
 * Imprime los datos estructurados JSON-LD.
 */
function motopart_print_structured_data() {
	$graph = array();

	foreach ( array( 'motopart_schema_organization', 'motopart_schema_local_business', 'motopart_schema_breadcrumbs', 'motopart_schema_service', 'motopart_schema_faq' ) as $callback ) {
		$data = call_user_func( $callback );

		if ( $data ) {
			$graph[] = $data;
		}
	}

	if ( ! $graph ) {
		return;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'motopart_print_structured_data', 20 );

/**
 * Redirige la URL anterior de soluciones institucionales.
 */
function motopart_redirect_legacy_institutional() {
	if ( is_admin() ) {
		return;
	}

	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path    = trim( (string) wp_parse_url( $request, PHP_URL_PATH ), '/' );

	if ( 'soluciones-institucionales' === $path ) {
		wp_safe_redirect( home_url( '/soluciones-empresariales/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'motopart_redirect_legacy_institutional' );
