<?php
/**
 * Ficha de motocicleta.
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

		$post_id    = get_the_ID();
		$image      = function_exists( 'motopart_moto_main_image_url' ) ? motopart_moto_main_image_url( $post_id ) : motopart_post_image_url( $post_id, 'motopart-wide' );
		$terms      = get_the_terms( $post_id, 'segmento' );
		$segment    = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
		$cilindrada = motopart_meta_value( $post_id, 'cilindrada', '' );
		$price      = function_exists( 'motopart_moto_price_usd' ) ? motopart_moto_price_usd( $post_id ) : 0;
		$short      = motopart_meta_value( $post_id, 'descripcion_corta', '' );
		$features   = motopart_features( $post_id );
		$specs      = motopart_specs( $post_id );
		$gallery    = motopart_gallery_ids( $post_id );
		$colors     = motopart_moto_colors( $post_id );
		$fuel       = motopart_moto_fuel_profile( $post_id );
		$pdf_id     = (int) motopart_meta_value( $post_id, 'ficha_pdf', 0 );
		$pdf_url    = $pdf_id ? wp_get_attachment_url( $pdf_id ) : '';
		$phone      = motopart_opt( 'phone', '' );
		$related    = motopart_related_motos( $post_id, 3 );

		if ( $colors && ! empty( $colors[0]['image_url'] ) ) {
			$image = $colors[0]['image_url'];
		} elseif ( ! $image && $colors ) {
			foreach ( $colors as $color ) {
				if ( ! empty( $color['image_url'] ) ) {
					$image = $color['image_url'];
					break;
				}
			}
		}
		?>
		<article <?php post_class( 'moto-single' ); ?>>
			<header class="moto-hero">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>

					<div class="moto-hero__grid">
						<div class="moto-hero__media" data-color-gallery data-color-alt-base="<?php echo esc_attr( get_the_title() ); ?>">
							<p class="sr-only" role="status" aria-live="polite" data-color-status></p>
							<?php if ( $image ) : ?>
								<img data-color-main src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" width="1200" height="900" />
							<?php else : ?>
								<span class="media-placeholder media-placeholder--large"><span>Imagen pendiente</span></span>
							<?php endif; ?>

							<?php if ( $colors ) : ?>
								<div class="color-picker">
									<p class="color-picker__label">Color: <strong data-color-name><?php echo esc_html( $colors[0]['name'] ? $colors[0]['name'] : 'Color' ); ?></strong></p>
									<div class="color-swatches" role="group" aria-label="Seleccionar color">
										<?php foreach ( $colors as $index => $color ) : ?>
											<button type="button" class="color-swatch<?php echo 0 === $index ? ' is-active' : ''; ?>" data-color-option data-color-name="<?php echo esc_attr( $color['name'] ? $color['name'] : 'Color' ); ?>" data-color-image="<?php echo esc_url( $color['image_url'] ); ?>" aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>" style="--swatch: <?php echo esc_attr( $color['hex'] ? $color['hex'] : '#ffffff' ); ?>;">
												<span class="color-swatch__dot" aria-hidden="true"></span>
												<span class="color-swatch__name"><?php echo esc_html( $color['name'] ? $color['name'] : 'Color' ); ?></span>
											</button>
										<?php endforeach; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="moto-hero__copy">
							<div class="badge-row">
								<?php if ( $segment ) : ?>
									<span class="badge badge--red"><?php echo esc_html( $segment ); ?></span>
								<?php endif; ?>
								<?php if ( $cilindrada ) : ?>
									<span class="badge"><?php echo esc_html( $cilindrada ); ?></span>
								<?php endif; ?>
							</div>

							<h1 class="page-title"><?php the_title(); ?></h1>

							<?php if ( $price > 0 ) : ?>
								<p class="moto-hero__price">
									<span class="moto-hero__price-label">Precio en dólares</span>
									<strong><?php echo esc_html( motopart_format_price_usd( $price ) ); ?></strong>
								</p>
							<?php endif; ?>

							<?php if ( $short ) : ?>
								<p class="section-intro"><?php echo esc_html( $short ); ?></p>
							<?php endif; ?>

							<div class="actions">
								<a class="btn btn--primary" href="#cotizar">
									<?php motopart_icon( 'arrow-right' ); ?>
									<span>Cotizar ahora</span>
								</a>
								<?php if ( $pdf_url ) : ?>
									<a class="btn btn--ghost" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer">
										<?php motopart_icon( 'download' ); ?>
										<span>Ficha técnica</span>
									</a>
								<?php endif; ?>
							</div>

							<?php if ( $phone ) : ?>
								<p class="moto-hero__phone">
									<?php motopart_icon( 'phone' ); ?>
									<a href="<?php echo esc_url( function_exists( 'motopart_tel_href' ) ? motopart_tel_href( $phone ) : 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
								</p>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</header>

			<div class="container moto-body">
				<div class="moto-body__main">
					<section class="block">
						<h2 class="block__title">Descripción</h2>
						<div class="rich-text">
							<?php the_content(); ?>
						</div>
					</section>

					<?php if ( $features ) : ?>
						<section class="block">
							<h2 class="block__title">Características destacadas</h2>
							<ul class="check-list check-list--grid">
								<?php foreach ( $features as $feature ) : ?>
									<li><?php motopart_icon( 'check' ); ?><?php echo esc_html( $feature ); ?></li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( $specs ) : ?>
						<section class="block">
							<h2 class="block__title">Especificaciones técnicas</h2>
							<div class="spec-grid">
								<?php foreach ( $specs as $spec ) : ?>
									<div class="spec-cell">
										<span class="spec-cell__label"><?php echo esc_html( $spec['label'] ); ?></span>
										<span class="spec-cell__value"><?php echo esc_html( $spec['value'] ); ?></span>
									</div>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>

					<?php if ( $fuel ) : ?>
						<section class="block">
							<h2 class="block__title">Calculadora de combustible</h2>
							<p class="section-intro">Estima cuánto gastarías en combustible según la distancia o el tiempo de recorrido.</p>
							<?php motopart_render_fuel_calculator( $post_id ); ?>
						</section>
					<?php endif; ?>

					<?php if ( $gallery ) : ?>
						<section class="block">
							<h2 class="block__title">Galería</h2>
							<div class="gallery-grid">
								<?php foreach ( $gallery as $attachment_id ) : ?>
									<figure class="gallery-grid__item">
										<?php echo wp_get_attachment_image( $attachment_id, 'large', false, array( 'loading' => 'lazy' ) ); ?>
									</figure>
								<?php endforeach; ?>
							</div>
						</section>
					<?php endif; ?>
				</div>

				<aside class="moto-aside">
					<div class="aside-card">
						<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Asesoría</p>
						<h2 class="aside-card__title">¿Te interesa este modelo?</h2>
						<p class="aside-card__text">Consulta disponibilidad, equipamiento y opciones de personalización con nuestro equipo.</p>
						<a class="btn btn--primary btn--block" href="#cotizar">
							<?php motopart_icon( 'arrow-right' ); ?>
							<span>Cotizar esta motocicleta</span>
						</a>
						<?php if ( $pdf_url ) : ?>
							<a class="btn btn--ghost btn--block" href="<?php echo esc_url( $pdf_url ); ?>" target="_blank" rel="noopener noreferrer">
								<?php motopart_icon( 'download' ); ?>
								<span>Descargar ficha técnica</span>
							</a>
						<?php endif; ?>
						<a class="link-arrow" href="<?php echo esc_url( motopart_catalog_url() ); ?>">Ver todo el catálogo <?php motopart_icon( 'arrow-right' ); ?></a>
					</div>
				</aside>
			</div>

			<?php motopart_cotizador( get_the_ID() ); ?>

			<?php if ( $related ) : ?>
				<section class="section section--panel">
					<div class="container">
						<?php motopart_section_head( 'También te puede interesar', 'Modelos relacionados', '', motopart_catalog_url(), 'Ver catálogo' ); ?>
						<div class="bike-grid">
							<?php
							foreach ( $related as $related_post ) {
								setup_postdata( $related_post );
								get_template_part( 'template-parts/cards/motocicleta' );
							}
							wp_reset_postdata();
							?>
						</div>
					</div>
				</section>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
