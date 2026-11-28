<?php
/**
 * Sección de soluciones institucionales.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = motopart_opt( 'home_institucional_title', 'Soluciones para empresas e instituciones' );
$intro = motopart_opt( 'home_institucional_intro', '' );
$page  = motopart_page_url( 'soluciones-empresariales' );
$wa    = motopart_whatsapp_link( 'Hola Motopart Toto, deseo información sobre soluciones para empresas e instituciones.' );
$items = array(
	array( 'icon' => 'shield', 'label' => 'Serenazgo y policía' ),
	array( 'icon' => 'users', 'label' => 'Instituciones y empresas' ),
	array( 'icon' => 'bolt', 'label' => 'Flotas operativas' ),
);
?>
<section class="section institutional" id="institucional">
	<div class="container">
		<div class="institutional__grid">
			<div class="institutional__copy">
				<p class="eyebrow eyebrow--light"><span class="eyebrow__dot" aria-hidden="true"></span>Equipamiento especializado</p>
				<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>

				<?php if ( $intro ) : ?>
					<p class="section-intro"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>

				<ul class="institutional__list">
					<?php foreach ( $items as $item ) : ?>
						<li>
							<span class="institutional__icon"><?php motopart_icon( $item['icon'] ); ?></span>
							<?php echo esc_html( $item['label'] ); ?>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="actions">
					<a class="btn btn--primary" href="<?php echo esc_url( $page ); ?>">Conocer soluciones <?php motopart_icon( 'arrow-right' ); ?></a>
					<a class="btn btn--ghost" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
						<?php motopart_icon( 'whatsapp' ); ?>
						<span>Solicitar cotización</span>
					</a>
				</div>
			</div>

			<div class="institutional__panel">
				<p class="institutional__label">Equipamiento</p>
				<ul class="tag-list tag-list--light">
					<li>Balizas y luces</li>
					<li>Sirenas y megáfonos</li>
					<li>Defensas</li>
					<li>Maleteros</li>
					<li>Parabrisas</li>
					<li>Soportes</li>
					<li>Rotulado</li>
					<li>Accesorios especializados</li>
				</ul>
				<p class="institutional__note">Cada requerimiento se evalúa según el uso operativo de la institución.</p>
			</div>
		</div>
	</div>
</section>
