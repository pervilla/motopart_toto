<?php
/**
 * Pie de página.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$motopart_company = motopart_opt( 'company_name', get_bloginfo( 'name' ) );
$motopart_logo    = motopart_logo_url();
$motopart_about   = motopart_opt( 'company_about', '' );
$motopart_phone   = motopart_opt( 'phone', '' );
$motopart_phone2  = motopart_opt( 'phone_secondary', '' );
$motopart_email   = motopart_opt( 'email', '' );
$motopart_address = motopart_opt( 'address', '' );
$motopart_hours   = motopart_opt( 'hours', '' );
$motopart_maps    = motopart_opt( 'maps_url', '' );
$motopart_social  = function_exists( 'motopart_social_links' ) ? motopart_social_links() : array();
$motopart_cotiza  = motopart_page_url( 'cotiza' );
$motopart_whatsapp_number = function_exists( 'motopart_whatsapp_number' ) ? motopart_whatsapp_number() : '';
$motopart_legal_links = array(
	'privacy_url' => 'Política de privacidad',
	'terms_url'   => 'Términos y condiciones',
	'claims_url'  => 'Libro de Reclamaciones',
);
?>
<footer class="site-footer">
	<div class="container footer__grid">
		<div class="footer__brand">
			<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php if ( $motopart_logo ) : ?>
					<img class="brand__logo" src="<?php echo esc_url( $motopart_logo ); ?>" alt="<?php echo esc_attr( $motopart_company ); ?>" width="48" height="48" />
				<?php endif; ?>
				<span class="brand__text">
					<span class="brand__name"><?php echo esc_html( $motopart_company ); ?></span>
					<span class="brand__tag"><?php echo esc_html( motopart_opt( 'company_tagline', '' ) ); ?></span>
				</span>
			</a>

			<?php if ( $motopart_about ) : ?>
				<p class="footer__about"><?php echo esc_html( wp_trim_words( $motopart_about, 30, '…' ) ); ?></p>
			<?php endif; ?>

			<?php if ( $motopart_social ) : ?>
				<ul class="social-list" aria-label="Redes sociales">
					<?php foreach ( $motopart_social as $network => $url ) : ?>
						<li>
							<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php motopart_icon( $network ); ?>
								<span class="sr-only"><?php echo esc_html( motopart_platform_label( $network ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<nav class="footer__nav" aria-label="Enlaces del sitio">
			<h2 class="footer__title">Explora</h2>
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer__menu',
						'depth'          => 1,
					)
				);
				?>
			<?php else : ?>
				<ul class="footer__menu">
					<li><a href="<?php echo esc_url( motopart_catalog_url() ); ?>">Motocicletas</a></li>
					<?php if ( motopart_opt( 'show_personalizacion_menu', 0 ) ) : ?>
						<li><a href="<?php echo esc_url( motopart_page_url( 'personalizacion' ) ); ?>">Personalización</a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( motopart_page_url( 'soluciones-empresariales' ) ); ?>">Soluciones empresariales</a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'promocion' ) ? get_post_type_archive_link( 'promocion' ) : home_url( '/promociones/' ) ); ?>">Promociones</a></li>
					<li><a href="<?php echo esc_url( motopart_experiences_url() ); ?>">Experiencias</a></li>
					<li><a href="<?php echo esc_url( motopart_page_url( 'nosotros' ) ); ?>">Nosotros</a></li>
				</ul>
			<?php endif; ?>
		</nav>

		<div class="footer__contact">
			<h2 class="footer__title">Contacto</h2>
			<ul class="contact-list">
				<?php if ( $motopart_address ) : ?>
					<li>
						<?php motopart_icon( 'pin' ); ?>
						<span><?php echo esc_html( $motopart_address ); ?></span>
					</li>
				<?php endif; ?>
				<?php if ( $motopart_phone ) : ?>
					<li>
						<?php motopart_icon( 'phone' ); ?>
						<a href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $motopart_phone ) : 'tel:' . preg_replace( '/[^\d+]/', '', $motopart_phone ) ); ?>"><?php echo esc_html( $motopart_phone ); ?></a>
					</li>
				<?php endif; ?>
				<?php if ( $motopart_phone2 ) : ?>
					<li>
						<?php motopart_icon( 'phone' ); ?>
						<a href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $motopart_phone2 ) : 'tel:' . preg_replace( '/[^\d+]/', '', $motopart_phone2 ) ); ?>"><?php echo esc_html( $motopart_phone2 ); ?></a>
					</li>
				<?php endif; ?>
				<?php if ( $motopart_email ) : ?>
					<li>
						<?php motopart_icon( 'mail' ); ?>
						<a href="mailto:<?php echo esc_attr( $motopart_email ); ?>"><?php echo esc_html( $motopart_email ); ?></a>
					</li>
				<?php endif; ?>
				<?php if ( $motopart_hours ) : ?>
					<li>
						<?php motopart_icon( 'clock' ); ?>
						<span><?php echo esc_html( $motopart_hours ); ?></span>
					</li>
				<?php endif; ?>
			</ul>

			<?php if ( $motopart_maps ) : ?>
				<a class="link-arrow footer__maps" href="<?php echo esc_url( $motopart_maps ); ?>" target="_blank" rel="noopener noreferrer">
					Ver ubicación <?php motopart_icon( 'external' ); ?>
				</a>
			<?php endif; ?>

			<?php if ( ! motopart_opt( 'phone', '' ) && motopart_is_preview() ) : ?>
				<p class="pending-notice">Configura los datos de contacto en el administrador.</p>
			<?php endif; ?>
		</div>

		<div class="footer__cta">
			<h2 class="footer__title">Cotiza en línea</h2>
			<p>Elige tu modelo y recibe una propuesta personalizada.</p>
			<a class="btn btn--primary btn--block" href="<?php echo esc_url( $motopart_cotiza ); ?>">
				<?php motopart_icon( 'arrow-right' ); ?>
				<span>Cotizar mi Yamaha</span>
			</a>
		</div>
	</div>

	<div class="container footer__bottom">
		<p class="footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $motopart_company ); ?>. Todos los derechos reservados.</p>

		<?php if ( has_nav_menu( 'legal' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'legal',
					'container'      => false,
					'menu_class'     => 'footer__legal',
					'depth'          => 1,
				)
			);
			?>
		<?php else : ?>
			<ul class="footer__legal">
				<?php foreach ( $motopart_legal_links as $key => $label ) : ?>
					<?php $url = motopart_opt( $key, '' ); ?>
					<?php if ( $url ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $label ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</footer>

<?php if ( $motopart_whatsapp_number ) : ?>
	<a class="wa-fab" href="<?php echo esc_url( motopart_whatsapp_link( 'Hola Motopart Toto, deseo más información.' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Escríbenos por WhatsApp">
		<?php motopart_icon( 'whatsapp' ); ?>
	</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
