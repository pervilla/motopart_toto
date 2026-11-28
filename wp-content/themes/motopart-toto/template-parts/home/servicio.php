<?php
/**
 * Sección de servicio técnico.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = motopart_opt( 'home_servicio_title', 'Servicio técnico' );
$intro = motopart_opt( 'home_servicio_intro', '' );
$page  = motopart_page_url( 'servicio-tecnico' );
$wa    = motopart_whatsapp_link( 'Hola Motopart Toto, deseo agendar un servicio técnico.' );
$items = array(
	'Mantenimiento preventivo',
	'Revisión y ajuste',
	'Atención de postventa',
	'Asesoría técnica',
);
?>
<section class="section" id="servicio-tecnico">
	<div class="container">
		<div class="feature-split feature-split--reverse">
			<div class="feature-split__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Postventa</p>
				<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>

				<?php if ( $intro ) : ?>
					<p class="section-intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>

				<ul class="check-list">
					<?php foreach ( $items as $item ) : ?>
						<li><?php motopart_icon( 'check' ); ?><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>

				<div class="actions">
					<a class="btn btn--primary" href="<?php echo esc_url( $page ); ?>">Ver servicio técnico <?php motopart_icon( 'arrow-right' ); ?></a>
					<a class="btn btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
						<?php motopart_icon( 'whatsapp' ); ?>
						<span>Agendar atención</span>
					</a>
				</div>
			</div>

			<div class="feature-split__media">
				<div class="service-panel">
					<span class="service-panel__icon"><?php motopart_icon( 'wrench' ); ?></span>
					<p class="service-panel__title">Atención especializada</p>
					<p class="service-panel__text">Consulta los servicios disponibles y coordina tu visita con nuestro equipo.</p>
					<ul class="service-panel__list">
						<li><?php motopart_icon( 'check' ); ?>Diagnóstico y mantenimiento</li>
						<li><?php motopart_icon( 'check' ); ?>Repuestos y lubricantes</li>
						<li><?php motopart_icon( 'check' ); ?>Acompañamiento postventa</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>
