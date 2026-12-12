<?php
/**
 * Tarjeta de categoría / segmento.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( isset( $args['term'] ) ) {
	$term = $args['term'];
}

if ( empty( $term ) || ! $term instanceof WP_Term ) {
	return;
}

$link  = get_term_link( $term );
$count = (int) $term->count;
?>
<a class="category-card" href="<?php echo esc_url( is_wp_error( $link ) ? '#' : $link ); ?>">
	<span class="category-card__icon"><?php motopart_icon( 'moto' ); ?></span>
	<span class="category-card__text">
		<span class="category-card__name"><?php echo esc_html( $term->name ); ?></span>
		<span class="category-card__count"><?php echo esc_html( $count ? $count . ' modelo' . ( 1 === $count ? '' : 's' ) : 'Explorar' ); ?></span>
	</span>
	<span class="category-card__arrow"><?php motopart_icon( 'arrow-right' ); ?></span>
</a>
