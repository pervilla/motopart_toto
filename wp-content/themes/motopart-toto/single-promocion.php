<?php
/**
 * Ficha de promoción.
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

		$post_id   = get_the_ID();
		$image     = motopart_post_image_url( $post_id, 'motopart-wide' );
		$active    = motopart_promotion_is_active( $post_id );
		$start     = motopart_meta_value( $post_id, 'fecha_inicio', '' );
		$end       = motopart_meta_value( $post_id, 'fecha_fin', '' );
		$benefits  = motopart_lines( motopart_meta_value( $post_id, 'beneficios', '' ) );
		$conditions = motopart_meta_value( $post_id, 'condiciones', '' );
		$model_id  = (int) motopart_meta_value( $post_id, 'modelo_relacionado', 0 );
		$archive   = get_post_type_archive_link( 'promocion' );
		$wa        = motopart_whatsapp_link( 'Hola Motopart Toto, deseo información sobre la promoción ' . get_the_title() . '.' );
		?>
		<article <?php post_class( 'promo-single' ); ?>>
			<header class="page-hero page-hero--project">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<div class="badge-row">
						<span class="badge <?php echo $active ? 'badge--red' : ''; ?>"><?php echo esc_html( $active ? 'Promoción vigente' : 'Promoción finalizada' ); ?></span>
						<?php if ( $start || $end ) : ?>
							<span class="badge">
								<?php
								echo esc_html(
									trim(
										( $start ? motopart_format_date( $start, 'd/m/Y' ) : '' ) . ( $end ? ' — ' . motopart_format_date( $end, 'd/m/Y' ) : '' )
									)
								);
								?>
							</span>
						<?php endif; ?>
					</div>
					<h1 class="page-title"><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?>
						<p class="section-intro"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>
				</div>
			</header>

			<?php if ( $image ) : ?>
				<div class="container page-article__media">
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" width="1440" height="810" />
				</div>
			<?php endif; ?>

			<div class="container project-body">
				<div class="project-body__main">
					<section class="block">
						<h2 class="block__title">Detalles de la campaña</h2>
						<div class="rich-text"><?php the_content(); ?></div>
					</section>

					<?php if ( $benefits ) : ?>
						<section class="block">
							<h2 class="block__title">Beneficios</h2>
							<ul class="check-list check-list--grid">
								<?php foreach ( $benefits as $benefit ) : ?>
									<li><?php motopart_icon( 'check' ); ?><?php echo esc_html( $benefit ); ?></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( $conditions ) : ?>
						<section class="block">
							<h2 class="block__title">Condiciones</h2>
							<div class="rich-text"><?php echo wp_kses_post( wpautop( $conditions ) ); ?></div>
						</section>
					<?php endif; ?>
				</div>

				<aside class="moto-aside">
					<div class="aside-card">
						<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Campaña</p>
						<h2 class="aside-card__title"><?php echo esc_html( $active ? 'Aprovecha esta promoción' : 'Campaña finalizada' ); ?></h2>
						<p class="aside-card__text">
							<?php echo esc_html( $active ? 'Consulta condiciones y disponibilidad con un asesor.' : 'Escríbenos para conocer las promociones vigentes.' ); ?>
						</p>

						<?php if ( $model_id && get_post_status( $model_id ) ) : ?>
							<a class="btn btn--ghost btn--block" href="<?php echo esc_url( get_permalink( $model_id ) ); ?>">
								<?php motopart_icon( 'moto' ); ?>
								<span>Ver <?php echo esc_html( get_the_title( $model_id ) ); ?></span>
							</a>
						<?php endif; ?>

						<a class="btn btn--primary btn--block" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Consultar promoción</span>
						</a>

						<?php if ( $archive ) : ?>
							<a class="link-arrow" href="<?php echo esc_url( $archive ); ?>">Ver todas las promociones <?php motopart_icon( 'arrow-right' ); ?></a>
						<?php endif; ?>
					</div>
				</aside>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
