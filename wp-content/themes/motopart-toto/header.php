<?php
/**
 * Cabecera del sitio.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$motopart_company  = motopart_opt( 'company_name', get_bloginfo( 'name' ) );
$motopart_tagline  = motopart_opt( 'company_tagline', get_bloginfo( 'description' ) );
$motopart_logo     = motopart_logo_url();
$motopart_whatsapp = motopart_whatsapp_link( 'Hola Motopart Toto, deseo recibir asesoría.' );
$motopart_phone    = motopart_opt( 'phone', '' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<header class="site-header" id="site-header">
	<div class="container header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( $motopart_company ); ?>">
			<?php if ( $motopart_logo ) : ?>
				<img class="brand__logo" src="<?php echo esc_url( $motopart_logo ); ?>" alt="<?php echo esc_attr( $motopart_company ); ?>" width="48" height="48" />
			<?php endif; ?>
			<span class="brand__text">
				<span class="brand__name"><?php echo esc_html( $motopart_company ); ?></span>
				<?php if ( $motopart_tagline ) : ?>
					<span class="brand__tag"><?php echo esc_html( $motopart_tagline ); ?></span>
				<?php endif; ?>
			</span>
		</a>

		<span class="header__desktop-title"><?php echo esc_html( $motopart_tagline ); ?></span>

		<nav class="primary-nav" aria-label="Menú principal">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'motopart_fallback_menu',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="header__actions">
			<a class="btn btn--wa btn--sm header__wa" href="<?php echo esc_url( $motopart_whatsapp ); ?>" target="_blank" rel="noopener noreferrer">
				<?php motopart_icon( 'whatsapp' ); ?>
				<span>WhatsApp</span>
			</a>
			<?php if ( $motopart_phone ) : ?>
				<a class="header__phone" href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $motopart_phone ) : 'tel:' . preg_replace( '/[^\d+]/', '', $motopart_phone ) ); ?>">
					<?php motopart_icon( 'phone' ); ?>
					<span><?php echo esc_html( $motopart_phone ); ?></span>
				</a>
			<?php endif; ?>
			<button class="nav-toggle" type="button" aria-controls="mobile-drawer" aria-expanded="false" data-drawer-open>
				<?php motopart_icon( 'menu' ); ?>
				<span class="sr-only">Abrir menú</span>
			</button>
		</div>
	</div>
</header>

<aside class="desktop-rail" aria-label="Menú lateral de escritorio">
	<div class="rail__brand">
		<a class="rail__brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( $motopart_logo ) : ?>
				<img class="rail__logo" src="<?php echo esc_url( $motopart_logo ); ?>" alt="<?php echo esc_attr( $motopart_company ); ?>" width="48" height="48" />
			<?php endif; ?>
			<span class="rail__brand-text">
				<span class="rail__brand-name"><?php echo esc_html( $motopart_company ); ?></span>
				<span class="rail__brand-tag"><?php echo esc_html( $motopart_tagline ); ?></span>
			</span>
		</a>
	</div>

	<nav class="rail__nav" aria-label="Menú principal de escritorio">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'rail__menu',
				'fallback_cb'    => 'motopart_rail_fallback_menu',
				'depth'          => 1,
				'walker'         => new Motopart_Icon_Walker_Nav_Menu(),
			)
		);
		?>
	</nav>

	<div class="rail__foot">
		<?php if ( motopart_opt( 'hours', '' ) ) : ?>
			<p class="rail__hours"><?php motopart_icon( 'clock' ); ?><?php echo esc_html( motopart_opt( 'hours', '' ) ); ?></p>
		<?php endif; ?>

		<a class="btn btn--wa btn--block" href="<?php echo esc_url( $motopart_whatsapp ); ?>" target="_blank" rel="noopener noreferrer">
			<?php motopart_icon( 'whatsapp' ); ?>
			<span>Cotizar por WhatsApp</span>
		</a>

		<?php if ( $motopart_phone ) : ?>
			<a class="rail__phone" href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $motopart_phone ) : 'tel:' . preg_replace( '/[^\d+]/', '', $motopart_phone ) ); ?>">
				<?php motopart_icon( 'phone' ); ?>
				<span><?php echo esc_html( $motopart_phone ); ?></span>
			</a>
		<?php endif; ?>
	</div>
</aside>

<div class="drawer" id="mobile-drawer" aria-hidden="true" data-drawer>
	<div class="drawer__overlay" data-drawer-close></div>
	<div class="drawer__panel" role="dialog" aria-modal="true" aria-label="Menú de navegación">
		<div class="drawer__head">
			<span class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Menú</span>
			<button class="drawer__close" type="button" data-drawer-close>
				<?php motopart_icon( 'close' ); ?>
				<span class="sr-only">Cerrar menú</span>
			</button>
		</div>

		<nav class="drawer__nav" aria-label="Menú móvil">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'motopart_fallback_menu',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="drawer__foot">
			<?php if ( motopart_opt( 'hours', '' ) ) : ?>
				<p class="drawer__meta"><?php motopart_icon( 'clock' ); ?><?php echo esc_html( motopart_opt( 'hours', '' ) ); ?></p>
			<?php endif; ?>
			<a class="btn btn--primary btn--block" href="<?php echo esc_url( $motopart_whatsapp ); ?>" target="_blank" rel="noopener noreferrer">
				<?php motopart_icon( 'whatsapp' ); ?>
				<span>Asesoría por WhatsApp</span>
			</a>
		</div>
	</div>
</div>
