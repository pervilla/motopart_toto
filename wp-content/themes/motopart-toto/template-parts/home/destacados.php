<?php
/**
 * Sección de modelos destacados.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$motos = motopart_get_motos( 6, true );

if ( ! $motos ) {
	$motos = motopart_get_motos( 6, false );
}

$title = motopart_opt( 'home_destacados_title', 'Modelos destacados' );
$intro = motopart_opt( 'home_destacados_intro', '' );

if ( ! $motos && ! motopart_is_preview() ) {
	return;
}
?>
<section class="section" id="showroom">
	<div class="container">
		<?php motopart_section_head( 'Showroom digital', $title, $intro, motopart_catalog_url(), 'Ver todas las motocicletas' ); ?>

		<?php if ( $motos ) : ?>
			<div class="bike-grid">
				<?php
				foreach ( $motos as $post ) {
					setup_postdata( $post );
					get_template_part( 'template-parts/cards/motocicleta' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="empty-block">
				<p>El catálogo está en preparación.</p>
				<?php motopart_pending_notice( 'Publica motocicletas y marca las que deseas destacar en el Home.' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
