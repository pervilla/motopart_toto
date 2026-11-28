<?php
/**
 * Template Name: Servicio técnico
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wa      = motopart_whatsapp_link( 'Hola Motopart Toto, deseo agendar una atención de servicio técnico.' );
$hours   = motopart_opt( 'hours', '' );
$address = motopart_opt( 'address', '' );
$phone   = motopart_opt( 'phone', '' );
$items   = array(
	array( 'icon' => 'wrench', 'title' => 'Mantenimiento', 'text' => 'Servicios de mantenimiento preventivo y cuidado general.' ),
	array( 'icon' => 'gear', 'title' => 'Repuestos', 'text' => 'Componentes y repuestos para mantener tu motocicleta en óptimas condiciones.' ),
	array( 'icon' => 'bolt', 'title' => 'Lubricantes', 'text' => 'Productos para el rendimiento y protección del motor.' ),
	array( 'icon' => 'shield', 'title' => 'Postventa', 'text' => 'Acompañamiento y orientación después de tu compra.' ),
);
?>
<main id="contenido" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'service-page' ); ?>>
			<section class="page-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Postventa</p>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php else : ?>
						<p class="section-intro">Mantenimiento y atención para que tu Yamaha rinda en cada recorrido.</p>
					<?php endif; ?>
					<div class="actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Agendar atención</span>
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
					<?php motopart_section_head( 'Servicios', 'Atención para tu motocicleta' ); ?>
					<div class="feature-grid">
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
					<div class="feature-split">
						<div class="feature-split__copy">
							<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Información</p>
							<h2 class="section-title">Coordina tu visita</h2>
							<p class="section-intro">Escríbenos para consultar disponibilidad, tiempos de atención y servicios para tu modelo.</p>
							<div class="actions">
								<a class="btn btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
									<?php motopart_icon( 'whatsapp' ); ?>
									<span>Contactar por WhatsApp</span>
								</a>
								<a class="btn btn--ghost" href="<?php echo esc_url( motopart_page_url( 'contacto' ) ); ?>">Ver contacto <?php motopart_icon( 'arrow-right' ); ?></a>
							</div>
						</div>
						<div class="feature-split__media">
							<div class="info-panel">
								<h3 class="info-panel__title">Datos de atención</h3>
								<ul class="contact-list">
									<?php if ( $hours ) : ?>
										<li><?php motopart_icon( 'clock' ); ?><span><?php echo esc_html( $hours ); ?></span></li>
									<?php endif; ?>
									<?php if ( $address ) : ?>
										<li><?php motopart_icon( 'pin' ); ?><span><?php echo esc_html( $address ); ?></span></li>
									<?php endif; ?>
									<?php if ( $phone ) : ?>
										<li>
											<?php motopart_icon( 'phone' ); ?>
											<a href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $phone ) : 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
										</li>
									<?php endif; ?>
								</ul>
								<?php if ( ! motopart_has_contact_config() ) : ?>
									<?php motopart_pending_notice( 'Configura los datos de contacto para mostrar horarios y ubicación.' ); ?>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
