<?php
/**
 * Tarjeta de promoción.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id  = get_the_ID();
$permalink = get_permalink();
$image     = motopart_post_image_url( $post_id, 'motopart-card' );
$start     = motopart_meta_value( $post_id, 'fecha_inicio', '' );
$end       = motopart_meta_value( $post_id, 'fecha_fin', '' );
$benefits  = motopart_lines( motopart_meta_value( $post_id, 'beneficios', '' ) );
$model_id  = (int) motopart_meta_value( $post_id, 'modelo_relacionado', 0 );
$whatsapp  = motopart_whatsapp_link( 'Hola Motopart Toto, deseo información sobre la promoción ' . get_the_title() . '.' );
$active    = motopart_promotion_is_active( $post_id );
?>
<article class="promo-card">
	<a class="promo-card__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" width="720" height="460" />
		<?php else : ?>
			<span class="media-placeholder"><span>Campaña</span></span>
		<?php endif; ?>
		<span class="promo-card__badge<?php echo $active ? '' : ' promo-card__badge--past'; ?>"><?php echo esc_html( $active ? 'Vigente' : 'Finalizada' ); ?></span>
	</a>

	<div class="promo-card__body">
		<?php if ( $start || $end ) : ?>
			<p class="promo-card__dates">
				<?php motopart_icon( 'calendar' ); ?>
				<?php
				echo esc_html(
					trim(
						( $start ? motopart_format_date( $start, 'd/m/Y' ) : '' ) . ( $end ? ' — ' . motopart_format_date( $end, 'd/m/Y' ) : '' )
					)
				);
				?>
			</p>
		<?php endif; ?>

		<h3 class="promo-card__title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>

		<?php if ( has_excerpt() ) : ?>
			<p class="promo-card__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '…' ) ); ?></p>
		<?php endif; ?>

		<?php if ( $benefits ) : ?>
			<ul class="check-list check-list--compact">
				<?php foreach ( array_slice( $benefits, 0, 3 ) as $benefit ) : ?>
					<li><?php motopart_icon( 'check' ); ?><?php echo esc_html( $benefit ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="promo-card__actions">
			<a class="link-arrow" href="<?php echo esc_url( $permalink ); ?>">Ver promoción <?php motopart_icon( 'arrow-right' ); ?></a>
			<a class="btn btn--wa btn--sm" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer">
				<?php motopart_icon( 'whatsapp' ); ?>
				<span>Consultar</span>
			</a>
		</div>

		<?php if ( $model_id && get_post_status( $model_id ) ) : ?>
			<a class="promo-card__model" href="<?php echo esc_url( get_permalink( $model_id ) ); ?>">
				<?php echo esc_html( get_the_title( $model_id ) ); ?>
				<?php motopart_icon( 'arrow-up-right' ); ?>
			</a>
		<?php endif; ?>
	</div>
</article>
