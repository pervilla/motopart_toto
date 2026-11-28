<?php
/**
 * Plantilla de respaldo.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$motopart_title = is_home() ? 'Novedades' : get_the_archive_title();
?>
<main id="contenido" class="site-main">
	<div class="container page-shell">
		<header class="page-header">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Motopart Toto</p>
			<h1 class="page-title"><?php echo wp_kses_post( $motopart_title ); ?></h1>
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
				<p>No encontramos contenido publicado todavía.</p>
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio <?php motopart_icon( 'arrow-right' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
