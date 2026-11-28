<?php
/**
 * Plantilla de entrada individual.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="contenido" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'single-article' ); ?>>
			<header class="page-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></p>
					<h1 class="page-title"><?php the_title(); ?></h1>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container page-article__media">
					<?php the_post_thumbnail( 'motopart-wide', array( 'loading' => 'lazy' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="container page-shell">
				<div class="rich-text">
					<?php the_content(); ?>
				</div>

				<footer class="single-article__footer">
					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="nav-label">Anterior</span><span class="nav-title">%title</span>',
							'next_text' => '<span class="nav-label">Siguiente</span><span class="nav-title">%title</span>',
						)
					);
					?>
				</footer>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
