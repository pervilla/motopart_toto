<?php
/**
 * Template Name: Repuestos y accesorios
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wa    = motopart_whatsapp_link( 'Hola Motopart Toto, deseo consultar repuestos y accesorios.' );
$items = array(
	array( 'icon' => 'gear', 'title' => 'Repuestos', 'text' => 'Componentes para mantenimiento y cuidado de tu motocicleta.' ),
	array( 'icon' => 'spark', 'title' => 'Accesorios', 'text' => 'Equipamiento y detalles para personalizar tu moto.' ),
	array( 'icon' => 'bolt', 'title' => 'Lubricantes', 'text' => 'Productos para el rendimiento del motor.' ),
	array( 'icon' => 'shield', 'title' => 'Equipamiento', 'text' => 'Protección y accesorios para el recorrido.' ),
);
?>
<main id="contenido" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'parts-page' ); ?>>
			<section class="page-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Catálogo comercial</p>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php else : ?>
						<p class="section-intro">Repuestos, accesorios, lubricantes y equipamiento para tu Yamaha.</p>
					<?php endif; ?>
					<div class="actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Consultar disponibilidad</span>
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
					<?php motopart_section_head( 'Categorías', 'Encuentra lo que necesitas' ); ?>
					<div class="feature-grid">
						<?php foreach ( $items as $item ) : ?>
							<article class="feature-card">
								<span class="feature-card__icon"><?php motopart_icon( $item['icon'] ); ?></span>
								<h3 class="feature-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
								<p class="feature-card__text"><?php echo esc_html( $item['text'] ); ?></p>
								<a class="link-arrow" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">Consultar <?php motopart_icon( 'arrow-right' ); ?></a>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section class="cta-band">
				<div class="container cta-band__inner">
					<div>
						<h2 class="section-title">¿Buscas un repuesto específico?</h2>
						<p class="section-intro">Envíanos el modelo y el componente que necesitas para orientarte.</p>
					</div>
					<div class="actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Consultar por WhatsApp</span>
						</a>
						<a class="btn btn--ghost" href="<?php echo esc_url( motopart_page_url( 'contacto' ) ); ?>">Ver contacto <?php motopart_icon( 'arrow-right' ); ?></a>
					</div>
				</div>
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
