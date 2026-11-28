<?php
/**
 * Template Name: Personalización
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$projects = motopart_get_projects( 9, 'personalizacion' );
$wa       = motopart_whatsapp_link( 'Hola Motopart Toto, deseo cotizar una personalización.' );
$items    = array(
	array( 'icon' => 'gear', 'title' => 'Accesorios', 'text' => 'Componentes y detalles para adaptar tu motocicleta.' ),
	array( 'icon' => 'tag', 'title' => 'Baúles y maleteros', 'text' => 'Espacio de carga para el día a día o el trabajo.' ),
	array( 'icon' => 'wrench', 'title' => 'Parrillas y soportes', 'text' => 'Soluciones de sujeción según el uso que necesites.' ),
	array( 'icon' => 'bolt', 'title' => 'Equipamiento de trabajo', 'text' => 'Adaptaciones para actividades operativas y comerciales.' ),
	array( 'icon' => 'shield', 'title' => 'Protección', 'text' => 'Accesorios de cuidado y equipamiento para el recorrido.' ),
	array( 'icon' => 'spark', 'title' => 'Uso particular', 'text' => 'Personalización enfocada en estilo, comodidad y funcionalidad.' ),
);
?>
<main id="contenido" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'personalizacion-page' ); ?>>
			<section class="page-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Hecho a tu medida</p>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php else : ?>
						<p class="section-intro">Adaptamos tu Yamaha con accesorios, equipamiento y soluciones para cada necesidad.</p>
					<?php endif; ?>
					<div class="actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Cotizar personalización</span>
						</a>
					</div>
				</div>
			</section>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container page-article__media">
					<?php the_post_thumbnail( 'motopart-wide', array( 'loading' => 'lazy' ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="container page-shell">
					<div class="rich-text"><?php the_content(); ?></div>
				</div>
			<?php endif; ?>

			<section class="section">
				<div class="container">
					<?php motopart_section_head( 'Posibilidades', 'Equipamiento y personalización' ); ?>
					<div class="feature-grid feature-grid--three">
						<?php foreach ( $items as $item ) : ?>
							<article class="feature-card">
								<span class="feature-card__icon"><?php motopart_icon( $item['icon'] ); ?></span>
								<h3 class="feature-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="feature-card__text"><?php echo esc_html( $item['text'] ); ?></p>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section class="section section--panel">
				<div class="container">
					<?php motopart_section_head( 'Galería', 'Proyectos personalizados', '', get_post_type_archive_link( 'proyecto' ), 'Ver todos los proyectos' ); ?>

					<?php if ( $projects ) : ?>
						<div class="project-grid">
							<?php
							foreach ( $projects as $post ) {
								setup_postdata( $post );
								get_template_part( 'template-parts/cards/proyecto' );
							}
							wp_reset_postdata();
							?>
						</div>
					<?php else : ?>
						<div class="empty-block">
							<p>Los proyectos personalizados se publicarán próximamente.</p>
							<?php motopart_pending_notice( 'Publica proyectos con la categoría de personalización.' ); ?>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<section class="cta-band">
				<div class="container cta-band__inner">
					<div>
						<h2 class="section-title">Diseñemos tu próxima configuración</h2>
						<p class="section-intro">Conversemos sobre el uso, los accesorios y el equipamiento que necesitas.</p>
					</div>
					<div class="actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Hablar con un asesor</span>
						</a>
						<a class="btn btn--ghost" href="<?php echo esc_url( motopart_catalog_url() ); ?>">Explorar motocicletas <?php motopart_icon( 'arrow-right' ); ?></a>
					</div>
				</div>
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
