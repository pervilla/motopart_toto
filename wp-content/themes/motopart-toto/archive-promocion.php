<?php
/**
 * Archivo de promociones.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$active = motopart_get_promotions( 9 );
$past   = motopart_get_past_promotions( 6 );
?>
<main id="contenido" class="site-main">
	<section class="page-hero">
		<div class="container">
			<?php motopart_breadcrumbs( 'Promociones' ); ?>
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Campañas</p>
			<h1 class="page-title">Promociones</h1>
			<p class="section-intro">Consulta las campañas vigentes y los beneficios disponibles.</p>
		</div>
	</section>

	<div class="container">
		<section class="section section--flush">
			<?php motopart_section_head( 'Ahora', 'Promociones vigentes' ); ?>

			<?php if ( $active ) : ?>
				<div class="promo-grid">
					<?php
					foreach ( $active as $post ) {
						setup_postdata( $post );
						get_template_part( 'template-parts/cards/promocion' );
					}
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<div class="empty-block">
					<p>No hay promociones vigentes en este momento.</p>
					<?php motopart_pending_notice( 'Publica promociones con fechas vigentes para mostrarlas aquí.' ); ?>
				</div>
			<?php endif; ?>
		</section>

		<?php if ( $past ) : ?>
			<section class="section section--flush">
				<?php motopart_section_head( 'Historial', 'Campañas anteriores' ); ?>
				<div class="promo-grid">
					<?php
					foreach ( $past as $post ) {
						setup_postdata( $post );
						get_template_part( 'template-parts/cards/promocion' );
					}
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
