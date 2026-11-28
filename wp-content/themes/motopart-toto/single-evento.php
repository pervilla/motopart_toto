<?php
/**
 * Ficha de evento.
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

		$post_id  = get_the_ID();
		$image    = motopart_post_image_url( $post_id, 'motopart-wide' );
		$date     = motopart_meta_value( $post_id, 'fecha', '' );
		$location = motopart_meta_value( $post_id, 'ubicacion', '' );
		$status   = motopart_meta_value( $post_id, 'estado_evento', 'proximo' );
		$link     = motopart_meta_value( $post_id, 'enlace', '' );
		$gallery  = motopart_gallery_ids( $post_id );
		$wa       = motopart_whatsapp_link( 'Hola Motopart Toto, deseo información sobre ' . get_the_title() . '.' );
		?>
		<article <?php post_class( 'event-single' ); ?>>
			<header class="page-hero page-hero--project">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<div class="badge-row">
						<span class="badge <?php echo 'proximo' === $status ? 'badge--red' : ''; ?>"><?php echo esc_html( 'proximo' === $status ? 'Próximo' : 'Finalizado' ); ?></span>
						<?php if ( $date ) : ?>
							<span class="badge"><?php echo esc_html( motopart_format_date( $date, 'j \d\e F \d\e Y' ) ); ?></span>
						<?php endif; ?>
						<?php if ( $location ) : ?>
							<span class="badge"><?php echo esc_html( $location ); ?></span>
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
						<h2 class="block__title">Sobre la experiencia</h2>
						<div class="rich-text"><?php the_content(); ?></div>
					</section>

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
						<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Evento</p>
						<h2 class="aside-card__title">Información</h2>
						<ul class="meta-list">
							<?php if ( $date ) : ?>
								<li><span>Fecha</span><strong><?php echo esc_html( motopart_format_date( $date, 'j \d\e F \d\e Y' ) ); ?></strong></li>
							<?php endif; ?>
							<?php if ( $location ) : ?>
								<li><span>Ubicación</span><strong><?php echo esc_html( $location ); ?></strong></li>
							<?php endif; ?>
							<li><span>Estado</span><strong><?php echo esc_html( 'proximo' === $status ? 'Próximo' : 'Finalizado' ); ?></strong></li>
						</ul>

						<?php if ( $link ) : ?>
							<a class="btn btn--primary btn--block" href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener noreferrer">
								<?php motopart_icon( 'external' ); ?>
								<span>Inscripción / información</span>
							</a>
						<?php endif; ?>

						<a class="btn btn--wa btn--block" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Consultar por WhatsApp</span>
						</a>

						<a class="link-arrow" href="<?php echo esc_url( motopart_experiences_url() ); ?>">Ver experiencias <?php motopart_icon( 'arrow-right' ); ?></a>
					</div>
				</aside>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
