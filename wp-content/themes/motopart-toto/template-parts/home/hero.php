<?php
/**
 * Hero audiovisual.
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$video_id     = (int) motopart_opt( 'hero_video_id', 0 );
$video_mobile = (int) motopart_opt( 'hero_video_mobile_id', 0 );
$video_url    = $video_id ? wp_get_attachment_url( $video_id ) : '';
$mobile_url   = $video_mobile ? wp_get_attachment_url( $video_mobile ) : '';
$poster       = motopart_hero_poster_url();
$eyebrow      = motopart_opt( 'hero_eyebrow', '' );
$title        = motopart_opt( 'hero_title', '' );
$subtitle     = motopart_opt( 'hero_subtitle', '' );
$btn1_text    = motopart_opt( 'hero_btn1_text', '' );
$btn1_url     = motopart_opt( 'hero_btn1_url', '' );
$btn2_text    = motopart_opt( 'hero_btn2_text', '' );
$btn2_url     = motopart_opt( 'hero_btn2_url', '' );

if ( ! $btn1_url ) {
	$btn1_url = motopart_catalog_url();
}

if ( ! $btn2_url ) {
	$btn2_url = motopart_whatsapp_link( 'Hola Motopart Toto, deseo cotizar una motocicleta.' );
}

$btn2_is_whatsapp = false !== strpos( $btn2_url, 'wa.me' );

$hero_modifier = $video_url ? ' hero--video' : ( $poster ? ' hero--poster' : ' hero--empty' );
?>
<section class="hero<?php echo esc_attr( $hero_modifier ); ?>" aria-labelledby="hero-title">
	<div class="hero__media">
		<?php if ( $video_url ) : ?>
			<video
				class="hero__video"
				muted
				loop
				playsinline
				preload="none"
				<?php echo $poster ? 'poster="' . esc_url( $poster ) . '"' : ''; ?>
				aria-hidden="true"
				data-hero-video
				<?php echo $mobile_url ? 'data-mobile-src="' . esc_url( $mobile_url ) . '"' : ''; ?>
			>
				<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4" />
			</video>
		<?php elseif ( $poster ) : ?>
			<img class="hero__poster" src="<?php echo esc_url( $poster ); ?>" alt="" width="1920" height="1080" fetchpriority="high" />
		<?php else : ?>
			<div class="hero__placeholder" aria-hidden="true"></div>
		<?php endif; ?>
		<span class="hero__scrim" aria-hidden="true"></span>
	</div>

	<div class="container hero__content">
		<div class="hero__copy">
			<?php if ( $eyebrow ) : ?>
				<p class="hero__eyebrow">
					<span class="hero__pulse" aria-hidden="true"></span>
					<?php echo esc_html( $eyebrow ); ?>
				</p>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h1 class="hero__title" id="hero-title"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>

			<?php if ( $subtitle ) : ?>
				<p class="hero__subtitle"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<?php if ( $btn1_text || $btn2_text ) : ?>
				<div class="hero__actions">
					<?php if ( $btn1_text ) : ?>
						<a class="btn btn--primary" href="<?php echo esc_url( $btn1_url ); ?>">
							<span><?php echo esc_html( $btn1_text ); ?></span>
							<?php motopart_icon( 'arrow-right' ); ?>
						</a>
					<?php endif; ?>

					<?php if ( $btn2_text ) : ?>
						<a class="btn <?php echo $btn2_is_whatsapp ? 'btn--wa' : 'btn--ghost'; ?>" href="<?php echo esc_url( $btn2_url ); ?>"<?php echo $btn2_is_whatsapp ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<?php motopart_icon( $btn2_is_whatsapp ? 'whatsapp' : 'arrow-up-right' ); ?>
							<span><?php echo esc_html( $btn2_text ); ?></span>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php if ( motopart_is_preview() && ! $video_url ) : ?>
			<p class="pending-notice">El vídeo principal aún no está configurado. Súbelo en Motopart Toto → Configuración → Portada audiovisual.</p>
		<?php endif; ?>
	</div>
</section>
