<?php
/**
 * Sección de redes sociales.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$posts  = motopart_get_social_posts( 3 );
$title  = motopart_opt( 'home_redes_title', 'Novedades y redes sociales' );
$intro  = motopart_opt( 'home_redes_intro', '' );
$social = function_exists( 'motopart_social_links' ) ? motopart_social_links() : array();

if ( ! $posts && ! $social && ! motopart_is_preview() ) {
	return;
}
?>
<section class="section section--panel" id="redes">
	<div class="container">
		<?php motopart_section_head( 'Comunidad digital', $title, $intro ); ?>

		<?php if ( $social ) : ?>
			<ul class="social-links">
				<?php foreach ( $social as $network => $url ) : ?>
					<li>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( $network ); ?>
							<span><?php echo esc_html( motopart_platform_label( $network ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $posts ) : ?>
			<div class="social-grid">
				<?php
				foreach ( $posts as $post ) {
					setup_postdata( $post );
					get_template_part( 'template-parts/cards/publicacion' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="empty-block">
				<p>Síguenos para conocer nuestras novedades.</p>
				<?php motopart_pending_notice( 'Añade publicaciones sociales y configura tus redes en el administrador.' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
