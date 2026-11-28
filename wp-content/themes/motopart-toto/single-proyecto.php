<?php
/**
 * Ficha de proyecto.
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

		$post_id    = get_the_ID();
		$image      = motopart_post_image_url( $post_id, 'motopart-wide' );
		$terms      = get_the_terms( $post_id, 'categoria_proyecto' );
		$category   = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
		$model_id   = (int) motopart_meta_value( $post_id, 'modelo', 0 );
		$date       = motopart_meta_value( $post_id, 'fecha', '' );
		$client     = motopart_meta_value( $post_id, 'cliente', '' );
		$equipment  = motopart_lines( motopart_meta_value( $post_id, 'equipamiento', '' ) );
		$gallery    = motopart_gallery_ids( $post_id );
		$wa         = motopart_whatsapp_link( 'Hola Motopart Toto, deseo un proyecto similar a ' . get_the_title() . '.' );
		?>
		<article <?php post_class( 'project-single' ); ?>>
			<header class="page-hero page-hero--project">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<div class="badge-row">
						<?php if ( $category ) : ?>
							<span class="badge badge--red"><?php echo esc_html( $category->name ); ?></span>
						<?php endif; ?>
						<?php if ( $date ) : ?>
							<span class="badge"><?php echo esc_html( motopart_format_date( $date, 'F Y' ) ); ?></span>
						<?php endif; ?>
					</div>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</header>

			<?php if ( $image ) : ?>
				<div class="container page-article__media">
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" width="1440" height="810" />
				</div>
			<?php endif; ?>

			<div class="container project-body">
				<div class="project-body__main">
					<section class="block">
						<h2 class="block__title">El proyecto</h2>
						<div class="rich-text"><?php the_content(); ?></div>
					</section>

					<?php if ( $equipment ) : ?>
						<section class="block">
							<h2 class="block__title">Equipamiento instalado</h2>
							<ul class="check-list check-list--grid">
								<?php foreach ( $equipment as $item ) : ?>
									<li><?php motopart_icon( 'check' ); ?><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( $gallery ) : ?>
						<section class="block">
							<h2 class="block__title">Galería</h2>
							<div class="gallery-grid">
								<?php foreach ( $gallery as $attachment_id ) : ?>
									<figure class="gallery-grid__item">
										<?php echo wp_get_attachment_image( $attachment_id, 'motopart-card', false, array( 'loading' => 'lazy' ) ); ?>
									</figure>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>
				</div>

				<aside class="moto-aside">
					<div class="aside-card">
						<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Proyecto</p>
						<h2 class="aside-card__title">Ficha del proyecto</h2>
						<ul class="meta-list">
							<?php if ( $client ) : ?>
								<li><span>Cliente</span><strong><?php echo esc_html( $client ); ?></strong></li>
							<?php endif; ?>
							<?php if ( $model_id && get_post_status( $model_id ) ) : ?>
								<li><span>Modelo</span><strong><a href="<?php echo esc_url( get_permalink( $model_id ) ); ?>"><?php echo esc_html( get_the_title( $model_id ) ); ?></a></strong></li>
							<?php endif; ?>
							<?php if ( $date ) : ?>
								<li><span>Fecha</span><strong><?php echo esc_html( motopart_format_date( $date, 'd/m/Y' ) ); ?></strong></li>
							<?php endif; ?>
							<?php if ( $category ) : ?>
								<li><span>Categoría</span><strong><?php echo esc_html( $category->name ); ?></strong></li>
							<?php endif; ?>
						</ul>
						<a class="btn btn--primary btn--block" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Quiero un proyecto similar</span>
						</a>
						<a class="link-arrow" href="<?php echo esc_url( get_post_type_archive_link( 'proyecto' ) ); ?>">Ver todos los proyectos <?php motopart_icon( 'arrow-right' ); ?></a>
					</div>
				</aside>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
