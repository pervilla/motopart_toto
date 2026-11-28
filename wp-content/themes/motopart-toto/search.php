<?php
/**
 * Resultados de búsqueda.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="contenido" class="site-main">
	<div class="container page-shell">
		<header class="page-header">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Búsqueda</p>
			<h1 class="page-title">Resultados para «<?php echo esc_html( get_search_query() ); ?>»</h1>
			<?php get_search_form(); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/cards/post' );
				endwhile;
				?>
			</div>
			<?php motopart_pagination(); ?>
		<?php else : ?>
			<div class="empty-block">
				<p>No encontramos resultados. Intenta con otra palabra clave.</p>
				<a class="btn btn--ghost" href="<?php echo esc_url( motopart_catalog_url() ); ?>">Explorar motocicletas <?php motopart_icon( 'arrow-right' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
