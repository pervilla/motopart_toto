<?php
/**
 * Sección de experiencias y comunidad.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$events = motopart_get_events( 3, true );
$title  = motopart_opt( 'home_experiencias_title', 'Experiencias y comunidad' );
$intro  = motopart_opt( 'home_experiencias_intro', '' );

if ( ! $events && ! motopart_is_preview() ) {
	return;
}
?>
<section class="section" id="experiencias">
	<div class="container">
		<?php motopart_section_head( 'Comunidad', $title, $intro, motopart_experiences_url(), 'Ver experiencias' ); ?>

		<?php if ( $events ) : ?>
			<div class="event-grid">
				<?php
				foreach ( $events as $post ) {
					setup_postdata( $post );
					get_template_part( 'template-parts/cards/evento' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="empty-block">
				<p>Pronto compartiremos nuevas actividades y encuentros.</p>
				<?php motopart_pending_notice( 'Publica eventos para mostrarlos en esta sección.' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
