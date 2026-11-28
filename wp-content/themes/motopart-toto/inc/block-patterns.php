<?php
/**
 * Patrones de bloques reutilizables.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra categorías y patrones.
 */
function motopart_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern_category(
		'motopart',
		array( 'label' => 'Motopart Toto' )
	);

	register_block_pattern(
		'motopart/hero-editorial',
		array(
			'title'       => 'Hero editorial Motopart',
			'description' => 'Encabezado editorial para páginas internas.',
			'categories'  => array( 'motopart' ),
			'content'     => '<!-- wp:group {"className":"pattern-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group pattern-hero">
<!-- wp:paragraph {"className":"eyebrow"} --><p class="eyebrow">Yamaha · Motopart Toto</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Evolucionamos contigo.</h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"section-intro"} --><p class="section-intro">Presenta aquí el contenido de la página. Mantén la información verificada y actualizada.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Explorar motocicletas</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'motopart/cta-institucional',
		array(
			'title'       => 'Banda CTA institucional',
			'description' => 'Llamada a la acción para solicitudes institucionales.',
			'categories'  => array( 'motopart' ),
			'content'     => '<!-- wp:group {"className":"pattern-cta","layout":{"type":"constrained"}} -->
<div class="wp-block-group pattern-cta">
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Soluciones para instituciones y empresas</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Equipamiento, personalización y acompañamiento comercial para flotas operativas.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#">Solicitar información</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
		)
	);

	register_block_pattern(
		'motopart/columnas-servicios',
		array(
			'title'       => 'Columnas de servicios',
			'description' => 'Tres columnas para describir servicios o beneficios.',
			'categories'  => array( 'motopart' ),
			'content'     => '<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Asesoría</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Describe el servicio con información confirmada.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Equipamiento</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Describe los accesorios y componentes disponibles.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Postventa</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Describe la atención y el acompañamiento posterior.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->',
		)
	);
}
add_action( 'init', 'motopart_register_block_patterns' );
