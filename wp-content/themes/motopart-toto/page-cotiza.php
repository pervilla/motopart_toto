<?php
/**
 * Template Name: Cotización
 *
 * Página dedicada al cotizador. También se puede insertar el formulario en
 * cualquier página o entrada con el shortcode [motopart_cotizador].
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
		<section class="page-hero">
			<div class="container">
				<?php motopart_breadcrumbs( get_the_title() ); ?>
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Cotización</p>
				<h1 class="page-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php else : ?>
					<p class="section-intro">Dinos qué modelo te interesa y te enviamos precio, disponibilidad y opciones de financiamiento.</p>
				<?php endif; ?>
			</div>
		</section>

		<?php motopart_cotizador(); ?>

		<?php if ( trim( get_the_content() ) ) : ?>
			<section class="section">
				<div class="container page-shell">
					<div class="rich-text"><?php the_content(); ?></div>
				</div>
			</section>
		<?php endif; ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
