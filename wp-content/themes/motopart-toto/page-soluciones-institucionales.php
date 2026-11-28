<?php
/**
 * Template Name: Soluciones para empresas e instituciones
 *
 * @package MotopartToto
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$projects            = motopart_get_projects( 6, 'institucional' );
$wa_quote            = motopart_whatsapp_link( 'Hola Motopart Toto, deseo solicitar una cotización para motocicletas de mi empresa o institución.' );
$wa_advisor          = motopart_whatsapp_link( 'Hola Motopart Toto, deseo asesoría para un proyecto de motocicletas para mi empresa o institución.' );
$contact_url         = motopart_page_url( 'contacto' );
$catalog_url         = motopart_catalog_url();
$personalization_url = motopart_page_url( 'personalizacion' );
$page_id             = get_queried_object_id();
$gallery             = motopart_gallery_ids( $page_id );
$faqs                = motopart_institutional_faqs();
$hero_title          = 'Motocicletas y soluciones de movilidad para empresas e instituciones';
$hero_intro          = has_excerpt() ? get_the_excerpt() : 'Equipamos tus proyectos. Impulsamos tus operaciones.';

$solutions = array(
	array(
		'icon'       => 'users',
		'title'      => 'Flotas empresariales y corporativas',
		'lead'       => 'Motocicletas para empresas que requieren unidades de movilidad para sus actividades comerciales, operativas y de supervisión.',
		'text'       => 'Alternativas para distribución, mensajería, supervisión en campo, logística y otras actividades empresariales, de acuerdo con las características de cada operación.',
		'link_label' => 'Ver motocicletas',
		'link_url'   => $catalog_url,
	),
	array(
		'icon'       => 'shield',
		'title'      => 'Serenazgo y seguridad ciudadana',
		'lead'       => 'Motocicletas que pueden configurarse para actividades de vigilancia, patrullaje y seguridad ciudadana municipal.',
		'text'       => 'Evaluamos alternativas de equipamiento como sistemas de señalización, iluminación, comunicación, defensas, maleteros y otros accesorios según los requerimientos del proyecto y la normativa aplicable.',
		'link_label' => 'Consultar equipamiento',
		'link_url'   => $wa_advisor,
	),
	array(
		'icon'       => 'shield',
		'title'      => 'Policía e instituciones',
		'lead'       => 'Soluciones de motocicletas y equipamiento para proyectos institucionales que requieren unidades adaptadas a determinadas condiciones de operación.',
		'text'       => 'Cada configuración debe evaluarse según el modelo, las especificaciones técnicas y los requerimientos de la institución.',
		'link_label' => 'Solicitar cotización',
		'link_url'   => $wa_quote,
	),
	array(
		'icon'       => 'tag',
		'title'      => 'Personalización y equipamiento especial',
		'lead'       => 'Adaptamos la presentación y el equipamiento de las motocicletas según el uso previsto.',
		'text'       => 'Balizas y sistemas de iluminación, sirenas y megáfonos, defensas y protecciones, maleteros y baúles, parrillas y soportes, parabrisas, accesorios y elementos de identificación visual.',
		'link_label' => 'Ver personalización',
		'link_url'   => $personalization_url,
	),
);

$components = array(
	'Balizas y sistemas de iluminación',
	'Sirenas y megáfonos',
	'Defensas y protecciones',
	'Maleteros y baúles',
	'Parrillas y soportes',
	'Parabrisas',
	'Accesorios y elementos de identificación visual',
);

$steps = array(
	array( 'title' => 'Cuéntanos qué necesitas', 'text' => 'Comparte el tipo de operación y los objetivos de tu empresa o institución.' ),
	array( 'title' => 'Evaluamos las alternativas', 'text' => 'Revisamos modelos, cantidades y equipamiento requerido.' ),
	array( 'title' => 'Preparamos una propuesta', 'text' => 'Definimos una alternativa de motocicletas y configuración para tu proyecto.' ),
	array( 'title' => 'Coordinamos la atención', 'text' => 'Revisamos contigo las condiciones comerciales y los siguientes pasos.' ),
);

$request_items = array(
	'Nombre de la empresa o institución.',
	'Persona de contacto y cargo.',
	'Cantidad aproximada de motocicletas.',
	'Ciudad o zona de operación.',
	'Tipo de actividad.',
	'Modelo o cilindrada de interés, si ya lo tienes definido.',
	'Equipamiento requerido.',
	'Términos de Referencia o especificaciones técnicas, cuando corresponda.',
);
?>
<main id="contenido" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'institutional-page' ); ?>>
			<section class="page-hero page-hero--institutional">
				<div class="container">
					<?php motopart_breadcrumbs( get_the_title() ); ?>
					<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Soluciones para empresas e instituciones</p>
					<h1 class="page-title"><?php echo esc_html( $hero_title ); ?></h1>
					<p class="section-intro"><strong><?php echo esc_html( $hero_intro ); ?></strong></p>
					<p class="section-intro">En MOTOPART TOTO ofrecemos soluciones en motocicletas Yamaha, equipamiento y personalización para empresas, instituciones y organizaciones que necesitan vehículos eficientes para sus operaciones.</p>
					<div class="actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $wa_quote ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Solicitar cotización</span>
						</a>
						<a class="btn btn--ghost" href="<?php echo esc_url( $contact_url ); ?>">Contactar con un asesor <?php motopart_icon( 'arrow-right' ); ?></a>
					</div>
				</div>
			</section>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="container page-article__media">
					<?php the_post_thumbnail( 'motopart-wide', array( 'loading' => 'lazy' ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( trim( get_the_content() ) ) : ?>
				<div class="container page-shell">
					<div class="rich-text"><?php the_content(); ?></div>
				</div>
			<?php endif; ?>

			<?php if ( $gallery ) : ?>
				<section class="section section--panel">
					<div class="container">
						<?php motopart_section_head( 'Soluciones en acción', 'Galería institucional' ); ?>
						<div class="institutional-gallery">
							<?php foreach ( $gallery as $index => $attachment_id ) : ?>
								<figure class="institutional-gallery__item<?php echo 0 === $index ? ' is-wide' : ''; ?>">
									<?php echo wp_get_attachment_image( $attachment_id, 'full', false, array( 'loading' => 'lazy' ) ); ?>
								</figure>
							<?php endforeach; ?>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<section class="section">
				<div class="container">
					<?php motopart_section_head( 'Soluciones', 'Soluciones para diferentes operaciones', 'Alternativas de motocicletas y equipamiento para empresas, instituciones y flotas.' ); ?>
					<div class="feature-grid feature-grid--three">
						<?php foreach ( $solutions as $solution ) : ?>
							<article class="feature-card">
								<span class="feature-card__icon"><?php motopart_icon( $solution['icon'] ); ?></span>
								<h3 class="feature-card__title"><?php echo esc_html( $solution['title'] ); ?></h3>
								<p class="feature-card__text"><?php echo esc_html( $solution['lead'] ); ?></p>
								<p class="feature-card__text"><?php echo esc_html( $solution['text'] ); ?></p>
								<a class="link-arrow" href="<?php echo esc_url( $solution['link_url'] ); ?>"<?php echo 0 === strpos( $solution['link_url'], 'https://wa.me' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
									<?php echo esc_html( $solution['link_label'] ); ?>
									<?php motopart_icon( 'arrow-right' ); ?>
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section class="section section--panel">
				<div class="container">
					<div class="feature-split">
						<div class="feature-split__copy">
							<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Personalización y equipamiento</p>
							<h2 class="section-title">Adaptamos tu motocicleta al uso previsto</h2>
							<p class="section-intro">Adaptamos la presentación y el equipamiento de las motocicletas según el uso previsto. Entre las opciones que pueden evaluarse se encuentran:</p>
							<div class="actions">
								<a class="btn btn--primary" href="<?php echo esc_url( $wa_advisor ); ?>" target="_blank" rel="noopener noreferrer">
									<?php motopart_icon( 'whatsapp' ); ?>
									<span>Consultar equipamiento</span>
								</a>
								<a class="btn btn--ghost" href="<?php echo esc_url( $personalization_url ); ?>">Ver personalización <?php motopart_icon( 'arrow-right' ); ?></a>
							</div>
						</div>
						<div class="feature-split__media">
							<ul class="tag-list">
								<?php foreach ( $components as $component ) : ?>
									<li><?php echo esc_html( $component ); ?></li>
								<?php endforeach; ?>
							</ul>
							<p class="section-intro">La disponibilidad, compatibilidad y condiciones de instalación se evalúan para cada motocicleta y proyecto.</p>
						</div>
					</div>
				</div>
			</section>

			<section class="section">
				<div class="container">
					<div class="feature-split">
						<div class="feature-split__copy">
							<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Asesoría</p>
							<h2 class="section-title">Una solución adecuada comienza con conocer tu proyecto</h2>
							<p class="section-intro">Cada empresa e institución tiene necesidades distintas. Por eso, la elección de una motocicleta y su equipamiento debe considerar el tipo de actividad, el terreno, la frecuencia de uso y las condiciones de operación.</p>
							<p class="section-intro">Nuestro equipo puede ayudarte a evaluar las alternativas disponibles y preparar una propuesta de acuerdo con tus requerimientos.</p>
						</div>
						<div class="feature-split__media">
							<h2 class="section-title">¿Cómo iniciar tu proyecto?</h2>
							<ol class="process">
								<?php foreach ( $steps as $index => $step ) : ?>
									<li class="process__item">
										<span class="process__number"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>
										<div>
											<h3 class="process__title"><?php echo esc_html( $step['title'] ); ?></h3>
											<p class="process__text"><?php echo esc_html( $step['text'] ); ?></p>
										</div>
									</li>
								<?php endforeach; ?>
							</ol>
						</div>
					</div>
				</div>
			</section>

			<section class="section section--panel">
				<div class="container">
					<?php motopart_section_head( 'Preguntas frecuentes', 'Resolvemos tus dudas' ); ?>
					<div class="faq-list">
						<?php foreach ( $faqs as $faq ) : ?>
							<details class="faq-item">
								<summary class="faq-item__question"><?php echo esc_html( $faq['question'] ); ?></summary>
								<div class="faq-item__answer">
									<p><?php echo esc_html( $faq['answer'] ); ?></p>
								</div>
							</details>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section class="section">
				<div class="container">
					<div class="feature-split">
						<div class="feature-split__copy">
							<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Prepara tu solicitud</p>
							<h2 class="section-title">¿Necesitas motocicletas para tu empresa o institución?</h2>
							<p class="section-intro">Envíanos los detalles de tu proyecto. Podemos evaluar requerimientos para una motocicleta individual o una flota de unidades.</p>
							<div class="actions">
								<a class="btn btn--primary" href="<?php echo esc_url( $wa_quote ); ?>" target="_blank" rel="noopener noreferrer">
									<?php motopart_icon( 'whatsapp' ); ?>
									<span>Solicitar cotización institucional</span>
								</a>
								<a class="btn btn--ghost" href="<?php echo esc_url( $wa_advisor ); ?>" target="_blank" rel="noopener noreferrer">
									<?php motopart_icon( 'whatsapp' ); ?>
									<span>Hablar por WhatsApp</span>
								</a>
							</div>
						</div>
						<div class="feature-split__media">
							<p class="institutional__label">Para atender tu solicitud, comparte:</p>
							<ul class="check-list">
								<?php foreach ( $request_items as $item ) : ?>
									<li><?php motopart_icon( 'check' ); ?><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
			</section>

			<?php if ( $projects ) : ?>
				<section class="section section--panel">
					<div class="container">
						<?php motopart_section_head( 'Casos de referencia', 'Proyectos institucionales', '', get_post_type_archive_link( 'proyecto' ), 'Ver proyectos' ); ?>
						<div class="project-grid">
							<?php
							foreach ( $projects as $post ) {
								setup_postdata( $post );
								get_template_part( 'template-parts/cards/proyecto' );
							}
							wp_reset_postdata();
							?>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<section class="cta-band">
				<div class="container cta-band__inner">
					<div>
						<h2 class="section-title">MOTOPART TOTO – Evolucionamos contigo.</h2>
						<p class="section-intro">Solicita información y asesoría para tu próximo proyecto.</p>
					</div>
					<div class="actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $wa_quote ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Solicitar cotización institucional</span>
						</a>
						<a class="btn btn--ghost" href="<?php echo esc_url( $wa_advisor ); ?>" target="_blank" rel="noopener noreferrer">
							<?php motopart_icon( 'whatsapp' ); ?>
							<span>Hablar por WhatsApp</span>
						</a>
					</div>
				</div>
			</section>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
