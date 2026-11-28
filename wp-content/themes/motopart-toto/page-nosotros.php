<?php
/**
 * Template Name: Nosotros
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$about   = motopart_opt( 'company_about', '' );
$concept = motopart_opt( 'company_concept', 'Evolucionamos contigo.' );
$logo    = motopart_logo_url();
?>
<main id="contenido" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'about-page' ); ?>>
			<section class="page-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Quiénes somos</p>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<p class="section-intro"><?php echo esc_html( $concept ); ?></p>
				</div>
			</section>

			<section class="section">
				<div class="container">
					<div class="about-section__grid">
						<div class="about-section__visual">
							<span class="about-section__logo">
								<?php if ( $logo ) : ?>
									<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( motopart_opt( 'company_name', 'Motopart Toto' ) ); ?>" loading="lazy" width="160" height="160" />
								<?php else : ?>
									<?php motopart_icon( 'moto' ); ?>
								<?php endif; ?>
							</span>
							<p class="about-section__concept"><?php echo esc_html( $concept ); ?></p>
						</div>

						<div class="about-section__copy">
							<h2 class="section-title">Nuestra empresa</h2>
							<?php if ( $about ) : ?>
								<div class="rich-text"><?php echo wp_kses_post( wpautop( $about ) ); ?></div>
							<?php else : ?>
								<p class="section-intro">La presentación institucional se encuentra pendiente de publicación.</p>
								<?php motopart_pending_notice( 'Completa la presentación de la empresa en Motopart Toto → Configuración → Empresa.' ); ?>
							<?php endif; ?>

							<ul class="pillars">
								<li><?php motopart_icon( 'bolt' ); ?><span>Pasión por las motocicletas</span></li>
								<li><?php motopart_icon( 'gear' ); ?><span>Tecnología y equipamiento</span></li>
								<li><?php motopart_icon( 'users' ); ?><span>Atención cercana</span></li>
							</ul>
						</div>
					</div>
				</div>
			</section>

			<?php if ( trim( get_the_content() ) ) : ?>
				<section class="section section--panel">
					<div class="container page-shell">
						<div class="rich-text"><?php the_content(); ?></div>
					</div>
				</section>
			<?php endif; ?>

			<section class="cta-band">
				<div class="container cta-band__inner">
					<div>
						<h2 class="section-title">Evolucionamos contigo</h2>
						<p class="section-intro">Conoce nuestro catálogo y conversa con un asesor.</p>
					</div>
					<div class="actions">
						<a class="btn btn--primary" href="<?php echo esc_url( motopart_catalog_url() ); ?>">Explorar motocicletas <?php motopart_icon( 'arrow-right' ); ?></a>
						<a class="btn btn--ghost" href="<?php echo esc_url( motopart_page_url( 'contacto' ) ); ?>">Contacto <?php motopart_icon( 'arrow-right' ); ?></a>
					</div>
				</div>
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
