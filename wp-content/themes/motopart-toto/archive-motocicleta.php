<?php
/**
 * Archivo del catálogo de motocicletas.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$archive_url    = motopart_catalog_url();
$current        = isset( $_GET['segmento'] ) ? sanitize_title( wp_unslash( $_GET['segmento'] ) ) : '';
$segments       = motopart_get_segments();
$found          = (int) $GLOBALS['wp_query']->found_posts;
?>
<main id="contenido" class="site-main">
	<section class="page-hero page-hero--catalog">
		<div class="container">
			<?php motopart_breadcrumbs( 'Motocicletas' ); ?>
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Gama Yamaha</p>
			<h1 class="page-title">Motocicletas</h1>
			<p class="section-intro">Explora la gama disponible, filtra por segmento y consulta cada modelo con nuestro equipo comercial.</p>
		</div>
	</section>

	<div class="container">
		<div class="archive-toolbar">
			<nav class="filter-pills" aria-label="Filtrar por segmento">
				<a class="filter-pill<?php echo $current ? '' : ' is-active'; ?>" href="<?php echo esc_url( $archive_url ); ?>">Todas</a>
				<?php foreach ( $segments as $segment ) : ?>
					<a class="filter-pill<?php echo $current === $segment->slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'segmento', $segment->slug, $archive_url ) ); ?>">
						<?php echo esc_html( $segment->name ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
			<p class="archive-count"><?php echo esc_html( $found . ' modelo' . ( 1 === $found ? '' : 's' ) ); ?></p>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="bike-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/cards/motocicleta' );
				endwhile;
				?>
			</div>
			<?php motopart_pagination(); ?>
		<?php else : ?>
			<div class="empty-block">
				<p>No hay motocicletas publicadas en este segmento.</p>
				<a class="btn btn--ghost" href="<?php echo esc_url( $archive_url ); ?>">Ver todos los modelos <?php motopart_icon( 'arrow-right' ); ?></a>
				<?php motopart_pending_notice( 'Publica motocicletas y asígnalas a un segmento para completar el catálogo.' ); ?>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
