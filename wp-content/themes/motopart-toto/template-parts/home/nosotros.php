<?php
/**
 * Sección de presentación institucional.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title  = motopart_opt( 'home_nosotros_title', 'MOTOPART TOTO' );
$intro  = motopart_opt( 'home_nosotros_intro', '' );
$about  = motopart_opt( 'company_about', '' );
$page   = motopart_page_url( 'nosotros' );
$logo   = motopart_logo_url();
?>
<section class="section about-section" id="nosotros">
	<div class="container">
		<div class="about-section__grid">
			<div class="about-section__visual">
				<span class="about-section__logo">
					<?php if ( $logo ) : ?>
						<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( motopart_opt( 'company_name', 'Motopart Toto' ) ); ?>" loading="lazy" width="140" height="140" />
					<?php else : ?>
						<?php motopart_icon( 'moto' ); ?>
					<?php endif; ?>
				</span>
				<p class="about-section__concept"><?php echo esc_html( motopart_opt( 'company_concept', 'Evolucionamos contigo.' ) ); ?></p>
			</div>

			<div class="about-section__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Quiénes somos</p>
				<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>

				<?php if ( $about ) : ?>
					<div class="rich-text"><?php echo wp_kses_post( wpautop( $about ) ); ?></div>
				<?php elseif ( $intro ) : ?>
					<p class="section-intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>

				<ul class="pillars">
					<li><?php motopart_icon( 'bolt' ); ?><span>Pasión por las motocicletas</span></li>
					<li><?php motopart_icon( 'gear' ); ?><span>Tecnología y equipamiento</span></li>
					<li><?php motopart_icon( 'users' ); ?><span>Atención cercana</span></li>
				</ul>

				<a class="btn btn--ghost" href="<?php echo esc_url( $page ); ?>">Conoce más sobre nosotros <?php motopart_icon( 'arrow-right' ); ?></a>
			</div>
		</div>
	</div>
</section>
