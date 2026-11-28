<?php
/**
 * Sección de repuestos y accesorios.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = motopart_opt( 'home_repuestos_title', 'Repuestos y accesorios' );
$intro = motopart_opt( 'home_repuestos_intro', '' );
$page  = motopart_page_url( 'repuestos-y-accesorios' );
$items = array(
	array( 'icon' => 'gear', 'title' => 'Repuestos', 'text' => 'Componentes y mantenimiento para tu motocicleta.' ),
	array( 'icon' => 'spark', 'title' => 'Accesorios', 'text' => 'Equipamiento y detalles para personalizar tu moto.' ),
	array( 'icon' => 'bolt', 'title' => 'Lubricantes', 'text' => 'Productos para el cuidado y rendimiento del motor.' ),
	array( 'icon' => 'shield', 'title' => 'Equipamiento', 'text' => 'Protección y accesorios para cada recorrido.' ),
);
?>
<section class="section section--panel" id="repuestos">
	<div class="container">
		<?php motopart_section_head( 'Catálogo comercial', $title, $intro, $page, 'Ver repuestos y accesorios' ); ?>

		<div class="feature-grid">
			<?php foreach ( $items as $item ) : ?>
				<article class="feature-card">
					<span class="feature-card__icon"><?php motopart_icon( $item['icon'] ); ?></span>
					<h3 class="feature-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
					<p class="feature-card__text"><?php echo esc_html( $item['text'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="actions actions--center">
			<a class="btn btn--primary" href="<?php echo esc_url( $page ); ?>">Explorar catálogo <?php motopart_icon( 'arrow-right' ); ?></a>
		</div>
	</div>
</section>
