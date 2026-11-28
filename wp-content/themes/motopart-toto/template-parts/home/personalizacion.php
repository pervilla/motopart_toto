<?php
/**
 * Sección de personalización.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$projects = motopart_get_projects( 3, 'personalizacion' );
$images   = array();

foreach ( $projects as $project ) {
	$thumb = motopart_post_image_url( $project->ID, 'motopart-card' );
	if ( $thumb ) {
		$images[] = array(
			'url' => $thumb,
			'alt' => get_the_title( $project->ID ),
		);
	}
}

$title  = motopart_opt( 'home_personalizacion_title', 'Personaliza tu Yamaha' );
$intro  = motopart_opt( 'home_personalizacion_intro', '' );
$page   = motopart_page_url( 'personalizacion' );
$wa     = motopart_whatsapp_link( 'Hola Motopart Toto, deseo personalizar mi motocicleta.' );
$items  = array(
	'Accesorios y equipamiento',
	'Baúles y maleteros',
	'Parrillas y soportes',
	'Adaptaciones para trabajo',
);
?>
<section class="section section--panel" id="personalizacion">
	<div class="container">
		<div class="feature-split">
			<div class="feature-split__copy">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Hecho a tu medida</p>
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
					<a class="btn btn--primary" href="<?php echo esc_url( $page ); ?>">Ver proyectos <?php motopart_icon( 'arrow-right' ); ?></a>
					<a class="btn btn--wa" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
						<?php motopart_icon( 'whatsapp' ); ?>
						<span>Cotizar personalización</span>
					</a>
				</div>
			</div>

			<div class="feature-split__media">
				<?php if ( $images ) : ?>
					<div class="media-collage">
						<?php foreach ( array_slice( $images, 0, 3 ) as $index => $image ) : ?>
							<img class="media-collage__item media-collage__item--<?php echo esc_attr( $index + 1 ); ?>" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" loading="lazy" width="720" height="460" />
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="media-placeholder media-placeholder--panel">
						<?php motopart_icon( 'gear' ); ?>
						<span>Fotografías de proyectos pendientes</span>
					</div>
					<?php motopart_pending_notice( 'Publica proyectos con la categoría de personalización para mostrar fotografías aquí.' ); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
