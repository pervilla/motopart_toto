<?php
/**
 * Plantilla de archivo genérica.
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
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Archivo</p>
			<h1 class="page-title"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
			<?php
			$motopart_description = get_the_archive_description();
			if ( $motopart_description ) :
				?>
				<div class="section-intro"><?php echo wp_kses_post( $motopart_description ); ?></div>
			<?php endif; ?>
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
				<p>No hay contenido en este archivo.</p>
				<a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio <?php motopart_icon( 'arrow-right' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
