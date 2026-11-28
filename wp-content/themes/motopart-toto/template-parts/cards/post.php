<?php
/**
 * Tarjeta genérica de entrada.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = get_the_ID();
$image   = get_the_post_thumbnail_url( $post_id, 'motopart-card' );
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="post-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" width="720" height="460" />
		<?php else : ?>
			<span class="media-placeholder"><span>Motopart Toto</span></span>
		<?php endif; ?>
	</a>

	<div class="post-card__body">
		<p class="post-card__meta">
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time>
		</p>
		<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="post-card__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '…' ) ); ?></p>
		<a class="link-arrow" href="<?php the_permalink(); ?>">Leer más <?php motopart_icon( 'arrow-right' ); ?></a>
	</div>
</article>
