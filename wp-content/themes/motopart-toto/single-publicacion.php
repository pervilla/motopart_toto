<?php
/**
 * Ficha de publicación social.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="contenido" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();

		$post_id  = get_the_ID();
		$platform = motopart_meta_value( $post_id, 'plataforma', 'facebook' );
		$date     = motopart_meta_value( $post_id, 'fecha', '' );
		$link     = motopart_meta_value( $post_id, 'enlace', '' );
		?>
		<article <?php post_class( 'social-single' ); ?>>
			<header class="page-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<div class="badge-row">
						<span class="badge badge--red"><?php echo esc_html( motopart_platform_label( $platform ) ); ?></span>
						<?php if ( $date ) : ?>
							<span class="badge"><?php echo esc_html( motopart_format_date( $date, 'd/m/Y' ) ); ?></span>
						<?php endif; ?>
					</div>
					<h1 class="page-title"><?php the_title(); ?></h1>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container page-article__media">
					<?php the_post_thumbnail( 'motopart-wide', array( 'loading' => 'lazy' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="container page-shell">
				<div class="rich-text"><?php the_content(); ?></div>

				<?php if ( $link ) : ?>
					<a class="btn btn--primary" href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener noreferrer">
						<?php motopart_icon( 'external' ); ?>
						<span>Ver publicación original</span>
					</a>
				<?php endif; ?>

				<a class="link-arrow" href="<?php echo esc_url( home_url( '/#redes' ) ); ?>">Volver a novedades <?php motopart_icon( 'arrow-right' ); ?></a>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
