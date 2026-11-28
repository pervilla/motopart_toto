<?php
/**
 * Sección de promociones vigentes.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$promotions = motopart_get_promotions( 3 );
$title      = motopart_opt( 'home_promociones_title', 'Promociones vigentes' );
$intro      = motopart_opt( 'home_promociones_intro', '' );
$archive    = get_post_type_archive_link( 'promocion' );
$archive    = $archive ? $archive : home_url( '/promociones/' );

if ( ! $promotions && ! motopart_is_preview() ) {
	return;
}
?>
<section class="section" id="promociones">
	<div class="container">
		<?php motopart_section_head( 'Campañas', $title, $intro, $archive, 'Ver todas las promociones' ); ?>

		<?php if ( $promotions ) : ?>
			<div class="promo-grid">
				<?php
				foreach ( $promotions as $post ) {
					setup_postdata( $post );
					get_template_part( 'template-parts/cards/promocion' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="empty-block">
				<p>No hay promociones vigentes en este momento.</p>
				<?php motopart_pending_notice( 'Publica una promoción con fechas vigentes para mostrarla aquí.' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
