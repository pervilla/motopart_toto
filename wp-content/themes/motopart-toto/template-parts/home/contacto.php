<?php
/**
 * Sección de contacto.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title   = motopart_opt( 'home_contacto_title', 'Hablemos' );
$intro   = motopart_opt( 'home_contacto_intro', '' );
$phone   = motopart_opt( 'phone', '' );
$email   = motopart_opt( 'email', '' );
$address = motopart_opt( 'address', '' );
$hours   = motopart_opt( 'hours', '' );
$maps    = motopart_opt( 'maps_url', '' );
$wa      = motopart_whatsapp_link( 'Hola Motopart Toto, deseo recibir asesoría.' );
$page    = motopart_page_url( 'contacto' );
?>
<section class="section contact-section" id="contacto">
	<div class="container">
		<div class="contact-section__grid">
			<div class="contact-section__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Contacto</p>
				<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>

				<?php if ( $intro ) : ?>
					<p class="section-intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>

				<div class="actions">
					<a class="btn btn--primary" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
						<?php motopart_icon( 'whatsapp' ); ?>
						<span>Escríbenos por WhatsApp</span>
					</a>
					<a class="btn btn--ghost" href="<?php echo esc_url( $page ); ?>">Ver contacto completo <?php motopart_icon( 'arrow-right' ); ?></a>
				</div>
			</div>

			<div class="contact-section__panel">
				<ul class="contact-list contact-list--large">
					<?php if ( $phone ) : ?>
						<li>
							<?php motopart_icon( 'phone' ); ?>
							<a href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $phone ) : 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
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

				<?php if ( $maps ) : ?>
					<a class="link-arrow" href="<?php echo esc_url( $maps ); ?>" target="_blank" rel="noopener noreferrer">
						Ver ubicación <?php motopart_icon( 'external' ); ?>
					</a>
				<?php endif; ?>

				<?php if ( ! motopart_has_contact_config() ) : ?>
					<?php motopart_pending_notice( 'Configura teléfono, correo, dirección y horario en Motopart Toto → Configuración → Datos de contacto.' ); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
