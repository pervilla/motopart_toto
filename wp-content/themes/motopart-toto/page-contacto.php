<?php
/**
 * Template Name: Contacto
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$phone   = motopart_opt( 'phone', '' );
$phone2  = motopart_opt( 'phone_secondary', '' );
$whatsapp = motopart_whatsapp_link( 'Hola Motopart Toto, deseo recibir asesoría.' );
$email   = motopart_opt( 'email', '' );
$address = motopart_opt( 'address', '' );
$hours   = motopart_opt( 'hours', '' );
$maps    = motopart_opt( 'maps_url', '' );
?>
<main id="contenido" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'contact-page' ); ?>>
			<section class="page-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Contacto</p>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php else : ?>
						<p class="section-intro">Estamos para ayudarte a elegir, equipar y mantener tu motocicleta.</p>
					<?php endif; ?>
				</div>
			</section>

			<section class="section">
				<div class="container contact-page__grid">
					<div class="contact-page__panel">
						<h2 class="section-title">Canales de atención</h2>
						<ul class="contact-list contact-list--large">
							<?php if ( $phone ) : ?>
								<li>
									<?php motopart_icon( 'phone' ); ?>
									<a href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $phone ) : 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
								</li>
							<?php endif; ?>
							<?php if ( $phone2 ) : ?>
								<li>
									<?php motopart_icon( 'phone' ); ?>
									<a href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $phone2 ) : 'tel:' . preg_replace( '/[^\d+]/', '', $phone2 ) ); ?>"><?php echo esc_html( $phone2 ); ?></a>
								</li>
							<?php endif; ?>
							<?php if ( $email ) : ?>
								<li>
									<?php motopart_icon( 'mail' ); ?>
									<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
								</li>
							<?php endif; ?>
							<?php if ( $address ) : ?>
								<li>
									<?php motopart_icon( 'pin' ); ?>
									<span><?php echo esc_html( $address ); ?></span>
								</li>
							<?php endif; ?>
							<?php if ( $hours ) : ?>
								<li>
									<?php motopart_icon( 'clock' ); ?>
									<span><?php echo esc_html( $hours ); ?></span>
								</li>
							<?php endif; ?>
						</ul>

						<?php if ( ! motopart_has_contact_config() ) : ?>
							<?php motopart_pending_notice( 'Configura los datos de contacto en Motopart Toto → Configuración → Datos de contacto.' ); ?>
						<?php endif; ?>
					</div>

					<aside class="contact-page__aside">
						<div class="aside-card">
							<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Atención directa</p>
							<h2 class="aside-card__title">Conversemos</h2>
							<p class="aside-card__text">Para consultas de modelos, repuestos, personalización o servicio técnico, escríbenos por WhatsApp.</p>
							<a class="btn btn--wa btn--block" href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer">
								<?php motopart_icon( 'whatsapp' ); ?>
								<span>Hablar por WhatsApp</span>
							</a>
							<?php if ( $maps ) : ?>
								<a class="btn btn--ghost btn--block" href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener noreferrer">
									<?php motopart_icon( 'external' ); ?>
									<span>Ver ubicación</span>
								</a>
							<?php endif; ?>
						</div>
					</aside>
				</div>
			</section>

			<?php if ( trim( get_the_content() ) ) : ?>
				<section class="section section--panel">
					<div class="container page-shell">
						<div class="rich-text"><?php the_content(); ?></div>
					</div>
				</section>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
