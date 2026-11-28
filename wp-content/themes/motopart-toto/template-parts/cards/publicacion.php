<?php
/**
 * Tarjeta de publicación social.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id   = get_the_ID();
$image     = motopart_post_image_url( $post_id, 'motopart-card' );
$platform  = motopart_meta_value( $post_id, 'plataforma', 'facebook' );
$link      = motopart_meta_value( $post_id, 'enlace', '' );
$date      = motopart_meta_value( $post_id, 'fecha', '' );
$excerpt   = get_the_excerpt();
$permalink = get_permalink();
?>
<article class="social-card">
	<div class="social-card__media">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" width="720" height="460" />
		<?php else : ?>
			<span class="media-placeholder"><span><?php echo esc_html( motopart_platform_label( $platform ) ); ?></span></span>
		<?php endif; ?>
		<span class="social-card__platform">
			<?php motopart_icon( $platform ); ?>
			<?php echo esc_html( motopart_platform_label( $platform ) ); ?>
		</span>
	</div>

	<div class="social-card__body">
		<?php if ( $date ) : ?>
			<p class="social-card__date"><?php echo esc_html( motopart_format_date( $date, 'd/m/Y' ) ); ?></p>
		<?php endif; ?>

		<h3 class="social-card__title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>

		<?php if ( $excerpt ) : ?>
			<p class="social-card__desc"><?php echo esc_html( wp_trim_words( $excerpt, 18, '…' ) ); ?></p>
		<?php endif; ?>

		<?php if ( $link ) : ?>
			<a class="link-arrow" href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener noreferrer">
				Ver publicación <?php motopart_icon( 'external' ); ?>
			</a>
		<?php endif; ?>
	</div>
</article>
