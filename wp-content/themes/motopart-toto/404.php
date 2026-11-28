<?php
/**
 * Página no encontrada.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="contenido" class="site-main">
	<div class="container error-page">
		<p class="error-page__code">404</p>
		<h1 class="page-title">Esta ruta no existe.</h1>
		<p class="section-intro">Puede que el enlace haya cambiado o que el contenido ya no esté disponible.</p>
		<div class="actions actions--center">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio <?php motopart_icon( 'arrow-right' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( motopart_catalog_url() ); ?>">Explorar motocicletas <?php motopart_icon( 'arrow-right' ); ?></a>
		</div>
	</div>
</main>
<?php
get_footer();
