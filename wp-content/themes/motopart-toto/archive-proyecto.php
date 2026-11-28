<?php
/**
 * Archivo de proyectos.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$archive_url = get_post_type_archive_link( 'proyecto' );
$archive_url = $archive_url ? $archive_url : home_url( '/proyectos/' );
$current     = isset( $_GET['categoria'] ) ? sanitize_title( wp_unslash( $_GET['categoria'] ) ) : '';
$categories  = get_terms(
	array(
		'taxonomy'   => 'categoria_proyecto',
		'hide_empty' => false,
	)
);
$found       = (int) $GLOBALS['wp_query']->found_posts;
?>
<main id="contenido" class="site-main">
	<section class="page-hero">
		<div class="container">
			<?php motopart_breadcrumbs( 'Proyectos' ); ?>
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Personalización</p>
			<h1 class="page-title">Proyectos y entregas</h1>
			<p class="section-intro">Motocicletas personalizadas, equipadas y preparadas para cada necesidad.</p>
		</div>
	</section>

	<div class="container">
		<?php if ( ! is_wp_error( $categories ) && $categories ) : ?>
			<div class="archive-toolbar">
				<nav class="filter-pills" aria-label="Filtrar proyectos">
					<a class="filter-pill<?php echo $current ? '' : ' is-active'; ?>" href="<?php echo esc_url( $archive_url ); ?>">Todos</a>
					<?php foreach ( $categories as $category ) : ?>
						<a class="filter-pill<?php echo $current === $category->slug ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'categoria', $category->slug, $archive_url ) ); ?>">
							<?php echo esc_html( $category->name ); ?>
						</a>
					<?php endforeach; ?>
				</nav>
				<p class="archive-count"><?php echo esc_html( $found . ' proyecto' . ( 1 === $found ? '' : 's' ) ); ?></p>
			</div>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="project-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/cards/proyecto' );
				endwhile;
				?>
			</div>
			<?php motopart_pagination(); ?>
		<?php else : ?>
			<div class="empty-block">
				<p>No hay proyectos publicados todavía.</p>
				<?php motopart_pending_notice( 'Publica proyectos para mostrarlos en este archivo.' ); ?>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
