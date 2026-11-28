<?php
/**
 * Portada del sitio.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="contenido" class="site-main">
	<?php get_template_part( 'template-parts/home/hero' ); ?>

	<?php if ( motopart_opt( 'show_categorias', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/categorias' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_destacados', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/destacados' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_personalizacion', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/personalizacion' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_institucional', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/institucional' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_promociones', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/promociones' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_repuestos', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/repuestos' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_servicio', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/servicio' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_experiencias', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/experiencias' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_redes', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/redes' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_nosotros', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/nosotros' ); ?>
	<?php endif; ?>

	<?php if ( motopart_opt( 'show_contacto', 1 ) ) : ?>
		<?php get_template_part( 'template-parts/home/contacto' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
