<?php
/**
 * Tarjeta de evento.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id  = get_the_ID();
$permalink = get_permalink();
$image     = motopart_post_image_url( $post_id, 'motopart-card' );
$date      = motopart_meta_value( $post_id, 'fecha', '' );
$location  = motopart_meta_value( $post_id, 'ubicacion', '' );
$status    = motopart_meta_value( $post_id, 'estado_evento', 'proximo' );
$link      = motopart_meta_value( $post_id, 'enlace', '' );
?>
<article class="event-card">
	<a class="event-card__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" width="720" height="460" />
		<?php else : ?>
			<span class="media-placeholder"><span>Experiencia</span></span>
		<?php endif; ?>
		<span class="event-card__status event-card__status--<?php echo esc_attr( $status ); ?>">
			<?php echo esc_html( 'proximo' === $status ? 'Próximo' : 'Finalizado' ); ?>
		</span>
	</a>

	<div class="event-card__body">
		<?php if ( $date ) : ?>
			<p class="event-card__date"><?php motopart_icon( 'calendar' ); ?><?php echo esc_html( motopart_format_date( $date, 'j \d\e F \d\e Y' ) ); ?></p>
		<?php endif; ?>

		<h3 class="event-card__title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>

		<?php if ( $location ) : ?>
			<p class="event-card__location"><?php motopart_icon( 'pin' ); ?><?php echo esc_html( $location ); ?></p>
		<?php endif; ?>

		<div class="event-card__actions">
			<a class="link-arrow" href="<?php echo esc_url( $permalink ); ?>">Ver experiencia <?php motopart_icon( 'arrow-right' ); ?></a>
			<?php if ( $link ) : ?>
				<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener noreferrer">
					<span>Más información</span>
					<?php motopart_icon( 'external' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</article>
