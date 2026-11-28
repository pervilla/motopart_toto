<?php
/**
 * Plantilla de página estándar.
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
		<article <?php post_class( 'page-article' ); ?>>
			<header class="page-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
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
				<?php
				wp_link_pages(
					array(
						'before' => '<nav class="page-links">',
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
