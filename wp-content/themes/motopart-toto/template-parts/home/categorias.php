<?php
/**
 * Sección de categorías.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$segments = motopart_get_segments();
$title    = motopart_opt( 'home_categorias_title', 'Categorías' );
$intro    = motopart_opt( 'home_categorias_intro', '' );
?>
<section class="section section--tight">
	<div class="container">
		<?php motopart_section_head( 'Gama Yamaha', $title, $intro, motopart_catalog_url(), 'Ver catálogo completo' ); ?>

		<?php if ( $segments ) : ?>
			<div class="category-grid">
				<?php foreach ( $segments as $term ) : ?>
					<?php get_template_part( 'template-parts/cards/categoria', null, array( 'term' => $term ) ); ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="empty-block">
				<p>Descubre la gama disponible en nuestro catálogo.</p>
				<a class="btn btn--ghost" href="<?php echo esc_url( motopart_catalog_url() ); ?>">Explorar motocicletas <?php motopart_icon( 'arrow-right' ); ?></a>
				<?php motopart_pending_notice( 'Añade segmentos y motocicletas para completar esta sección.' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
