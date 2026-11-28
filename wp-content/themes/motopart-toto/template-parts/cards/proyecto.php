<?php
/**
 * Tarjeta de proyecto.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id  = get_the_ID();
$permalink = get_permalink();
$image     = motopart_post_image_url( $post_id, 'motopart-card' );
$terms     = get_the_terms( $post_id, 'categoria_proyecto' );
$category  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
$client    = motopart_meta_value( $post_id, 'cliente', '' );
$date      = motopart_meta_value( $post_id, 'fecha', '' );
?>
<article class="project-card">
	<a class="project-card__media" href="<?php echo esc_url( $permalink ); ?>" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( $image ) : ?>
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy" width="720" height="460" />
		<?php else : ?>
			<span class="media-placeholder"><span>Proyecto</span></span>
		<?php endif; ?>
		<?php if ( $category ) : ?>
			<span class="project-card__tag"><?php echo esc_html( $category ); ?></span>
		<?php endif; ?>
	</a>

	<div class="project-card__body">
		<h3 class="project-card__title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h3>

		<?php if ( $client ) : ?>
			<p class="project-card__meta"><?php echo esc_html( $client ); ?></p>
		<?php elseif ( $date ) : ?>
			<p class="project-card__meta"><?php echo esc_html( motopart_format_date( $date, 'F Y' ) ); ?></p>
		<?php endif; ?>

		<?php if ( has_excerpt() ) : ?>
			<p class="project-card__desc"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?></p>
		<?php endif; ?>

		<a class="link-arrow" href="<?php echo esc_url( $permalink ); ?>">Ver proyecto <?php motopart_icon( 'arrow-right' ); ?></a>
	</div>
</article>
