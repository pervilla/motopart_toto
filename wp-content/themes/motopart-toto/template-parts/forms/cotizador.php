<?php
/**
 * Formulario de cotización.
 *
 * @package MotopartToto
 *
 * @var array $args Argumentos del template part.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$modelo_id    = isset( $args['modelo_id'] ) ? absint( $args['modelo_id'] ) : 0;
$modelos      = motopart_cotizador_modelos();
$modelo_actual = $modelo_id ? get_post( $modelo_id ) : null;

if ( ! $modelo_actual || 'motocicleta' !== $modelo_actual->post_type ) {
	$modelo_id     = 0;
	$modelo_actual = null;
}

$consulta_activa = function_exists( 'motopart_factiliza_activa' ) && motopart_factiliza_activa();
$privacidad      = (string) motopart_opt( 'privacy_url', '' );
$whatsapp        = motopart_whatsapp_link( 'Hola Motopart Toto, deseo cotizar una motocicleta.' );
$nombre_modelo   = $modelo_actual ? $modelo_actual->post_title : '';
?>
<section class="cotizador" id="cotizar" aria-labelledby="cotizador-title">
	<div class="container cotizador__layout">
		<div class="cotizador__intro">
			<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Cotización</p>
			<h2 class="section-title" id="cotizador-title">
				<?php echo $nombre_modelo ? 'Cotiza tu ' . esc_html( $nombre_modelo ) : 'Cotiza tu Yamaha'; ?>
			</h2>
			<p class="section-intro">Completa tus datos y un asesor te contacta con precio, disponibilidad y opciones de financiamiento.</p>

			<ul class="cotizador__beneficios">
				<li><?php motopart_icon( 'check' ); ?><span>Respuesta en horario de atención</span></li>
				<li><?php motopart_icon( 'check' ); ?><span>Sin compromiso de compra</span></li>
				<li><?php motopart_icon( 'shield' ); ?><span>Tus datos se usan solo para contactarte</span></li>
			</ul>

			<p class="cotizador__alt">
				<?php motopart_icon( 'whatsapp' ); ?>
				¿Prefieres escribirnos?
				<a href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer">Cotiza por WhatsApp</a>
			</p>
		</div>

		<div class="cotizador__panel">
			<script>document.documentElement.classList.add('js');</script>

			<form class="cotizador__form" data-cotizador novalidate>
				<input type="hidden" name="origen" value="<?php echo esc_url( home_url( add_query_arg( array() ) ) ); ?>" />
				<input type="hidden" name="ts" value="<?php echo esc_attr( time() ); ?>" />
				<div class="cotizador__hp" aria-hidden="true">
					<label for="cot-website">No completar</label>
					<input type="text" id="cot-website" name="website" tabindex="-1" autocomplete="off" />
				</div>

				<ol class="cotizador__progress" aria-label="Pasos de la cotización">
					<li class="is-active" data-progress="1"><span>1</span>Modelo</li>
					<li data-progress="2"><span>2</span>Tus datos</li>
					<li data-progress="3"><span>3</span>Preferencias</li>
				</ol>

				<div class="cotizador__alert" role="alert" data-cotizador-alert hidden></div>

				<div class="cotizador__step is-active" data-step="1">
					<fieldset class="cotizador__group">
						<legend class="sr-only">Modelo de interés</legend>

						<div class="cotizador__field">
							<label for="cot-modelo">Modelo de interés</label>
							<select id="cot-modelo" name="modelo_id" required>
								<option value="">Selecciona un modelo</option>
								<?php foreach ( $modelos as $modelo ) : ?>
									<option value="<?php echo esc_attr( $modelo->ID ); ?>" <?php selected( $modelo_id, $modelo->ID ); ?>>
										<?php echo esc_html( $modelo->post_title ); ?>
									</option>
								<?php endforeach; ?>
								<option value="0" <?php selected( 0, $modelo_id ); ?>>Aún no lo sé / otro modelo</option>
							</select>
						</div>

						<div class="cotizador__field">
							<label for="cot-distrito">Distrito o ciudad</label>
							<input type="text" id="cot-distrito" name="distrito" autocomplete="address-level2" placeholder="Ej. Surco, Lima" required />
						</div>
					</fieldset>

					<div class="cotizador__actions">
						<button type="button" class="btn btn--primary" data-siguiente>
							Continuar
							<?php motopart_icon( 'arrow-right' ); ?>
						</button>
					</div>
				</div>

				<div class="cotizador__step" data-step="2">
					<fieldset class="cotizador__group">
						<legend class="sr-only">Tus datos</legend>

						<div class="cotizador__field">
							<label for="cot-doc-tipo">Tipo de documento</label>
							<select id="cot-doc-tipo" name="documento_tipo">
								<option value="dni">DNI</option>
								<option value="ruc">RUC</option>
							</select>
						</div>

						<div class="cotizador__field">
							<label for="cot-doc">Número de documento</label>
							<div class="cotizador__doc">
								<input type="text" id="cot-doc" name="documento" inputmode="numeric" autocomplete="off" maxlength="11" placeholder="8 u 11 dígitos" required />
								<?php if ( $consulta_activa ) : ?>
									<button type="button" class="btn btn--ghost btn--sm" data-consultar>Consultar</button>
								<?php endif; ?>
							</div>
							<p class="cotizador__hint" data-doc-status role="status" aria-live="polite">
								<?php echo $consulta_activa ? 'Consulta tus datos y se completan automáticamente.' : 'Escribe tus datos manualmente.'; ?>
							</p>
						</div>

						<div class="cotizador__field">
							<label for="cot-nombre">Nombre completo o razón social</label>
							<input type="text" id="cot-nombre" name="nombre" autocomplete="name" required minlength="3" />
						</div>

						<div class="cotizador__row">
							<div class="cotizador__field">
								<label for="cot-email">Correo electrónico</label>
								<input type="email" id="cot-email" name="email" autocomplete="email" required />
							</div>

							<div class="cotizador__field">
								<label for="cot-telefono">Celular</label>
								<input type="tel" id="cot-telefono" name="telefono" autocomplete="tel" inputmode="tel" placeholder="9 dígitos" required />
							</div>
						</div>
					</fieldset>

					<div class="cotizador__actions">
						<button type="button" class="btn btn--ghost" data-atras>Atrás</button>
						<button type="button" class="btn btn--primary" data-siguiente>
							Continuar
							<?php motopart_icon( 'arrow-right' ); ?>
						</button>
					</div>
				</div>

				<div class="cotizador__step" data-step="3">
					<fieldset class="cotizador__group">
						<legend class="cotizador__legend">¿Cuándo piensas comprar?</legend>
						<div class="cotizador__options">
							<label class="cotizador__option">
								<input type="radio" name="urgencia" value="ahora" required />
								<span>Ya mismo</span>
							</label>
							<label class="cotizador__option">
								<input type="radio" name="urgencia" value="mes" />
								<span>Este mes</span>
							</label>
							<label class="cotizador__option">
								<input type="radio" name="urgencia" value="trimestre" />
								<span>En 3 meses</span>
							</label>
						</div>
					</fieldset>

					<div class="cotizador__row">
						<div class="cotizador__field">
							<label for="cot-horario">¿En qué horario te llamamos?</label>
							<select id="cot-horario" name="horario">
								<option value="mañana">Mañana (9 a 12)</option>
								<option value="tarde">Tarde (12 a 18)</option>
								<option value="noche">Noche (18 a 21)</option>
								<option value="indiferente">Indiferente</option>
							</select>
						</div>

						<div class="cotizador__field cotizador__field--check">
							<label class="cotizador__check" for="cot-financiamiento">
								<input type="checkbox" id="cot-financiamiento" name="financiamiento" value="1" />
								<span>Necesito financiamiento</span>
							</label>
						</div>
					</div>

					<div class="cotizador__field">
						<label for="cot-mensaje">Mensaje (opcional)</label>
						<textarea id="cot-mensaje" name="mensaje" rows="3" placeholder="Color, accesorios, cuota que buscas…"></textarea>
					</div>

					<div class="cotizador__field cotizador__field--check">
						<label class="cotizador__check" for="cot-consent">
							<input type="checkbox" id="cot-consent" name="consent" value="1" required />
							<span>
								Acepto el tratamiento de mis datos personales para recibir información comercial.
								<?php if ( $privacidad ) : ?>
									<a href="<?php echo esc_url( $privacidad ); ?>" target="_blank" rel="noopener noreferrer">Política de privacidad</a>.
								<?php endif; ?>
							</span>
						</label>
					</div>
				</fieldset>

				<div class="cotizador__actions">
					<button type="button" class="btn btn--ghost" data-atras>Atrás</button>
					<button type="submit" class="btn btn--primary" data-enviar>Enviar cotización</button>
				</div>

				<p class="cotizador__legal">No compartimos tus datos con terceros. Respondemos en horario de atención.</p>
			</form>

			<div class="cotizador__success" data-cotizador-success hidden tabindex="-1">
				<p class="eyebrow"><span class="eyebrow__dot" aria-hidden="true"></span>Listo</p>
				<h3>Recibimos tu cotización</h3>
				<p data-success-text>Un asesor te contactará con precio, disponibilidad y opciones de financiamiento.</p>
				<a class="btn btn--wa" data-success-whatsapp href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer">
					<?php motopart_icon( 'whatsapp' ); ?>
					<span>Continuar por WhatsApp</span>
				</a>
				<a class="link-arrow" href="<?php echo esc_url( motopart_catalog_url() ); ?>">Seguir viendo el catálogo <?php motopart_icon( 'arrow-right' ); ?></a>
			</div>

			<noscript>
				<p class="pending-notice">
					El formulario necesita JavaScript. Escríbenos por
					<a href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
					o llama al <?php echo esc_html( motopart_opt( 'phone', 'teléfono de contacto' ) ); ?>.
				</p>
			</noscript>
		</div>
	</div>
</section>
