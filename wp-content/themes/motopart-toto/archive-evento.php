<?php
/**
 * Archivo de experiencias y eventos.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$upcoming = motopart_get_events( 6, true );
$past     = motopart_get_events( 6, false );
?>
<main id="contenido" class="site-main">
	<section class="page-hero">
		<div class="container">
			<?php motopart_breadcrumbs( 'Experiencias' ); ?>
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Comunidad</p>
			<h1 class="page-title">Experiencias y comunidad</h1>
			<p class="section-intro">Actividades, encuentros y novedades para vivir la pasión por Yamaha.</p>
		</div>
	</section>

	<div class="container">
		<section class="section section--flush">
			<?php motopart_section_head( 'Próximamente', 'Próximas experiencias' ); ?>

			<?php if ( $upcoming ) : ?>
				<div class="event-grid">
					<?php
					foreach ( $upcoming as $post ) {
						setup_postdata( $post );
						get_template_part( 'template-parts/cards/evento' );
					}
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<div class="empty-block">
					<p>No hay actividades programadas en este momento.</p>
					<?php motopart_pending_notice( 'Publica eventos próximos para mostrarlos aquí.' ); ?>
				</div>
			<?php endif; ?>
		</section>

		<?php if ( $past ) : ?>
			<section class="section section--flush">
				<?php motopart_section_head( 'Archivo', 'Experiencias anteriores' ); ?>
				<div class="event-grid">
					<?php
					foreach ( $past as $post ) {
						setup_postdata( $post );
						get_template_part( 'template-parts/cards/evento' );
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
