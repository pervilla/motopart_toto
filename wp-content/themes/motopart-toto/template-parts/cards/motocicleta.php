<?php
/**
 * Tarjeta de motocicleta.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id    = get_the_ID();
$permalink  = get_permalink();
$image      = function_exists( 'motopart_moto_card_image_url' ) ? motopart_moto_card_image_url( $post_id ) : motopart_post_image_url( $post_id, 'motopart-card' );
$terms      = get_the_terms( $post_id, 'segmento' );
$segment    = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
$cilindrada = motopart_meta_value( $post_id, 'cilindrada', '' );
$short      = motopart_meta_value( $post_id, 'descripcion_corta', '' );
$featured   = motopart_meta_value( $post_id, 'destacado', '' );
$price      = function_exists( 'motopart_moto_price_usd' ) ? motopart_moto_price_usd( $post_id ) : 0;

if ( ! $short ) {
	$short = get_the_excerpt();
}
?>
<article class="bike-card">
	<a class="bike-card__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" width="720" height="540" />
		<?php else : ?>
			<span class="media-placeholder"><span>Imagen pendiente</span></span>
		<?php endif; ?>

		<?php if ( $cilindrada ) : ?>
			<span class="bike-card__spec"><?php echo esc_html( $cilindrada ); ?></span>
		<?php endif; ?>

		<?php if ( $segment ) : ?>
			<span class="bike-card__tag"><?php echo esc_html( $segment ); ?></span>
		<?php endif; ?>

		<?php if ( $featured ) : ?>
			<span class="bike-card__star" title="Modelo destacado"><?php motopart_icon( 'star' ); ?><span class="sr-only">Modelo destacado</span></span>
		<?php endif; ?>
	</a>

	<div class="bike-card__body">
		<div class="bike-card__head">
			<?php if ( $segment ) : ?>
				<p class="bike-card__kicker"><?php echo esc_html( $segment ); ?></p>
			<?php endif; ?>
			<h3 class="bike-card__title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>
		</div>

		<?php if ( $price > 0 ) : ?>
			<p class="bike-card__price"><?php echo esc_html( motopart_format_price_usd( $price ) ); ?></p>
		<?php endif; ?>

		<?php if ( $short ) : ?>
			<p class="bike-card__desc"><?php echo esc_html( wp_trim_words( $short, 26, '…' ) ); ?></p>
		<?php endif; ?>

		<div class="bike-card__actions">
			<a class="btn btn--ghost btn--sm" href="<?php echo esc_url( $permalink ); ?>">Ver modelo <?php motopart_icon( 'arrow-right' ); ?></a>
		</div>
	</div>
</article>
