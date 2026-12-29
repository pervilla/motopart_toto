<?php
/**
 * Panel de administración para revisar e importar novedades del catálogo Yamaha.
 *
 * @package MotopartCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Añade la página «Catálogo Yamaha» dentro del menú Motopart Toto.
 */
function motopart_yamaha_admin_menu() {
	add_submenu_page(
		'motopart-settings',
		'Catálogo Yamaha',
		'Catálogo Yamaha',
		'manage_motopart',
		'motopart-yamaha',
		'motopart_render_yamaha_page'
	);
}
add_action( 'admin_menu', 'motopart_yamaha_admin_menu', 11 );

/**
 * Clave del aviso temporal del usuario actual.
 *
 * @return string
 */
function motopart_yamaha_notice_key() {
	return 'motopart_yamaha_notice_' . get_current_user_id();
}

/**
 * Guarda un aviso para mostrarlo después de la redirección.
 *
 * @param string $type    success|warning|error|info.
 * @param string $message Mensaje principal.
 * @param array  $details Líneas de detalle opcionales.
 */
function motopart_yamaha_set_notice( $type, $message, $details = array() ) {
	set_transient(
		motopart_yamaha_notice_key(),
		array(
			'type'    => $type,
			'message' => $message,
			'details' => array_values( (array) $details ),
		),
		10 * MINUTE_IN_SECONDS
	);
}

/**
 * Devuelve y elimina el aviso temporal del usuario actual.
 *
 * @return array<string,mixed>|null
 */
function motopart_yamaha_pull_notice() {
	$key    = motopart_yamaha_notice_key();
	$notice = get_transient( $key );

	if ( false !== $notice ) {
		delete_transient( $key );
	}

	return is_array( $notice ) ? $notice : null;
}

/**
 * Redirige al panel del catálogo Yamaha.
 */
function motopart_yamaha_admin_redirect() {
	wp_safe_redirect( admin_url( 'admin.php?page=motopart-yamaha' ) );
	exit;
}

/**
 * Comprueba permisos y nonce en las acciones del panel.
 *
 * @param string $nonce_action Acción del nonce.
 */
function motopart_yamaha_admin_guard( $nonce_action ) {
	if ( ! current_user_can( 'manage_motopart' ) ) {
		wp_die( esc_html__( 'No tienes permisos para realizar esta acción.', 'motopart-core' ) );
	}

	check_admin_referer( $nonce_action );
}

/**
 * Acción: revisar novedades de Yamaha sin modificar el sitio.
 */
function motopart_yamaha_admin_scan_handler() {
	motopart_yamaha_admin_guard( 'motopart_yamaha_scan' );

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$scan = motopart_yamaha_scan_catalog( array( 'store' => true ) );

	if ( is_wp_error( $scan ) ) {
		motopart_yamaha_set_notice( 'error', 'No se pudo revisar la web de Yamaha: ' . $scan->get_error_message() );
		motopart_yamaha_admin_redirect();
	}

	$new       = 0;
	$prices    = 0;
	$unchanged = 0;

	foreach ( $scan['items'] as $entry ) {
		if ( 'new' === $entry['status'] ) {
			$new++;
		} elseif ( 'price_changed' === $entry['status'] ) {
			$prices++;
		} else {
			$unchanged++;
		}
	}

	$details = array();
	foreach ( $scan['unavailable'] as $item ) {
		$details[] = sprintf( '%s (%s): ficha no disponible en Yamaha; se omite.', $item['label'], $item['id'] );
	}

	$message = sprintf(
		'Revisión completada: %d modelo(s) nuevo(s), %d cambio(s) de precio y %d sin cambios.',
		$new,
		$prices,
		$unchanged
	);

	$type = ( $new || $prices ) ? 'success' : 'info';
	motopart_yamaha_set_notice( $type, $message, $details );
	motopart_yamaha_admin_redirect();
}
add_action( 'admin_post_motopart_yamaha_scan', 'motopart_yamaha_admin_scan_handler' );

/**
 * Acción: importar los modelos nuevos seleccionados.
 */
function motopart_yamaha_admin_import_new_handler() {
	motopart_yamaha_admin_guard( 'motopart_yamaha_import_new' );

	$ids = isset( $_POST['yamaha_ids'] ) ? (array) wp_unslash( $_POST['yamaha_ids'] ) : array();
	$ids = array_values( array_filter( array_map( 'sanitize_text_field', array_map( 'strval', $ids ) ) ) );

	if ( ! $ids ) {
		motopart_yamaha_set_notice( 'warning', 'Selecciona al menos un modelo nuevo para importar.' );
		motopart_yamaha_admin_redirect();
	}

	$scan = get_transient( 'motopart_yamaha_scan' );
	if ( empty( $scan['items'] ) || ! is_array( $scan['items'] ) ) {
		motopart_yamaha_set_notice( 'error', 'La revisión caducó. Vuelve a pulsar «Revisar novedades de Yamaha».' );
		motopart_yamaha_admin_redirect();
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$result = motopart_yamaha_import_new_from_scan(
		$scan,
		$ids,
		array(
			'skip_media' => false,
			'store'      => true,
		)
	);

	$details = array_merge( $result['log'], $result['warnings'] );

	if ( $result['count'] > 0 ) {
		$message = sprintf( '%d modelo(s) nuevo(s) importado(s) con todos sus datos e imágenes.', $result['count'] );
		$type    = $result['warnings'] ? 'warning' : 'success';
	} else {
		$message = 'No se importó ningún modelo nuevo.';
		$type    = 'warning';
	}

	motopart_yamaha_set_notice( $type, $message, $details );
	motopart_yamaha_admin_redirect();
}
add_action( 'admin_post_motopart_yamaha_import_new', 'motopart_yamaha_admin_import_new_handler' );

/**
 * Acción: aplicar los cambios de precio seleccionados.
 */
function motopart_yamaha_admin_apply_prices_handler() {
	motopart_yamaha_admin_guard( 'motopart_yamaha_apply_prices' );

	$ids = isset( $_POST['price_ids'] ) ? (array) wp_unslash( $_POST['price_ids'] ) : array();
	$ids = array_values( array_filter( array_map( 'sanitize_text_field', array_map( 'strval', $ids ) ) ) );

	if ( ! $ids ) {
		motopart_yamaha_set_notice( 'warning', 'Selecciona al menos un cambio de precio para aplicar.' );
		motopart_yamaha_admin_redirect();
	}

	$scan = get_transient( 'motopart_yamaha_scan' );
	if ( empty( $scan['items'] ) || ! is_array( $scan['items'] ) ) {
		motopart_yamaha_set_notice( 'error', 'La revisión caducó. Vuelve a pulsar «Revisar novedades de Yamaha».' );
		motopart_yamaha_admin_redirect();
	}

	$result = motopart_yamaha_apply_price_updates(
		$scan,
		$ids,
		array(
			'store' => true,
		)
	);

	$details = array_merge( $result['log'], $result['warnings'] );
	$message = $result['count'] > 0
		? sprintf( '%d precio(s) actualizado(s).', $result['count'] )
		: 'No se actualizó ningún precio.';
	$type    = $result['count'] > 0 ? ( $result['warnings'] ? 'warning' : 'success' ) : 'warning';

	motopart_yamaha_set_notice( $type, $message, $details );
	motopart_yamaha_admin_redirect();
}
add_action( 'admin_post_motopart_yamaha_apply_prices', 'motopart_yamaha_admin_apply_prices_handler' );

/**
 * Renderiza la página «Catálogo Yamaha».
 */
function motopart_render_yamaha_page() {
	if ( ! current_user_can( 'manage_motopart' ) ) {
		wp_die( esc_html__( 'No tienes permisos para acceder a esta página.', 'motopart-core' ) );
	}

	$notice   = motopart_yamaha_pull_notice();
	$scan     = get_transient( 'motopart_yamaha_scan' );
	$last     = (int) get_option( 'motopart_yamaha_last_scan', 0 );
	$local    = (int) wp_count_posts( 'motocicleta' )->publish;
	$manuals  = 0;

	$new_items  = array();
	$price_items = array();
	$unchanged  = 0;

	if ( is_array( $scan ) && ! empty( $scan['items'] ) ) {
		foreach ( $scan['items'] as $entry ) {
			if ( 'new' === $entry['status'] ) {
				$new_items[] = $entry;
			} elseif ( 'price_changed' === $entry['status'] ) {
				$price_items[] = $entry;
			} else {
				$unchanged++;
			}
		}
	}

	$local_yamaha = get_posts(
		array(
			'post_type'      => 'motocicleta',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_motopart_yamaha_id',
		)
	);
	$manuals = max( 0, $local - count( $local_yamaha ) );
	?>
	<div class="wrap motopart-yamaha">
		<h1>Motopart Toto · Catálogo Yamaha</h1>

		<?php if ( $notice ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice['type'] ); ?> is-dismissible">
				<p><strong><?php echo esc_html( $notice['message'] ); ?></strong></p>
				<?php if ( ! empty( $notice['details'] ) ) : ?>
					<ul class="motopart-yamaha-log">
						<?php foreach ( $notice['details'] as $detail ) : ?>
							<li><?php echo esc_html( $detail ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<p class="motopart-yamaha__intro">
			Revisa si <strong>Yamaha Motor Perú</strong> publicó nuevos modelos de motos o cambió algún precio en dólares.
			La revisión <strong>no modifica nada</strong> hasta que confirmes qué importar o actualizar.
		</p>

		<p class="description">
			Catálogo local: <strong><?php echo esc_html( (string) $local ); ?></strong> motos publicadas
			(<?php echo esc_html( (string) ( $local - $manuals ) ); ?> sincronizadas con Yamaha<?php echo $manuals ? ', ' . esc_html( (string) $manuals ) . ' creadas manualmente' : ''; ?>).
			<?php if ( $last ) : ?>
				Última revisión: <strong><?php echo esc_html( date_i18n( 'd/m/Y H:i', $last ) ); ?></strong>.
			<?php endif; ?>
		</p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="motopart-yamaha-form">
			<input type="hidden" name="action" value="motopart_yamaha_scan" />
			<?php wp_nonce_field( 'motopart_yamaha_scan' ); ?>
			<p>
				<button type="submit" class="button button-primary" data-loading-text="Revisando web de Yamaha…">
					<?php echo $scan ? 'Revisar de nuevo' : 'Revisar novedades de Yamaha'; ?>
				</button>
				<span class="description">Consulta el menú y las fichas de motos de Yamaha; puede tardar unos segundos.</span>
			</p>
		</form>

		<?php if ( ! is_array( $scan ) || empty( $scan['scanned_at'] ) ) : ?>
			<div class="motopart-yamaha-empty">
				<p>Pulsa <strong>«Revisar novedades de Yamaha»</strong> para comprobar si hay modelos nuevos o cambios de precio.</p>
			</div>
		<?php else : ?>
			<div class="motopart-yamaha-summary">
				<span class="motopart-yamaha-stat motopart-yamaha-stat--new"><strong><?php echo esc_html( (string) count( $new_items ) ); ?></strong> nuevos</span>
				<span class="motopart-yamaha-stat motopart-yamaha-stat--price"><strong><?php echo esc_html( (string) count( $price_items ) ); ?></strong> cambios de precio</span>
				<span class="motopart-yamaha-stat"><strong><?php echo esc_html( (string) $unchanged ); ?></strong> sin cambios</span>
				<span class="motopart-yamaha-stat"><strong><?php echo esc_html( (string) $scan['catalog_count'] ); ?></strong> modelos en Yamaha</span>
			</div>

			<?php if ( ! empty( $scan['unavailable'] ) || ! empty( $scan['warnings'] ) ) : ?>
				<details class="motopart-yamaha-warnings">
					<summary>Avisos de la revisión (<?php echo esc_html( (string) ( count( $scan['unavailable'] ) + count( $scan['warnings'] ) ) ); ?>)</summary>
					<ul class="motopart-yamaha-log">
						<?php foreach ( $scan['unavailable'] as $item ) : ?>
							<li><?php echo esc_html( sprintf( '%s (%s): ficha no disponible en Yamaha; se omite.', $item['label'], $item['id'] ) ); ?></li>
						<?php endforeach; ?>
						<?php foreach ( $scan['warnings'] as $warning ) : ?>
							<li><?php echo esc_html( $warning ); ?></li>
						<?php endforeach; ?>
					</ul>
				</details>
			<?php endif; ?>

			<h2>Modelos nuevos</h2>
			<?php if ( $new_items ) : ?>
				<p>Estos modelos están publicados en Yamaha y todavía no existen en el catálogo local. Se importarán con su ficha completa, colores, imágenes y precio en USD.</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="motopart-yamaha-form">
					<input type="hidden" name="action" value="motopart_yamaha_import_new" />
					<?php wp_nonce_field( 'motopart_yamaha_import_new' ); ?>
					<table class="widefat striped motopart-yamaha-table">
						<thead>
							<tr>
								<th class="check-column"><input type="checkbox" data-check-all="yamaha-new" aria-label="Seleccionar todos los modelos nuevos" checked /></th>
								<th>Modelo</th>
								<th>Categoría</th>
								<th>Precio USD</th>
								<th>Contenido</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $new_items as $entry ) : ?>
								<?php
								$product = $entry['product'];
								$thumb   = ! empty( $product['colors'][0]['photo'] ) ? $product['colors'][0]['photo'] : ( ! empty( $product['featured'] ) ? $product['featured'] : '' );
								?>
								<tr>
									<th scope="row" class="check-column">
										<input type="checkbox" name="yamaha_ids[]" value="<?php echo esc_attr( $entry['id'] ); ?>" data-group="yamaha-new" checked />
									</th>
									<td>
										<div class="motopart-yamaha-model">
											<?php if ( $thumb ) : ?>
												<img class="motopart-yamaha-thumb" src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy" />
											<?php endif; ?>
											<div>
												<strong><?php echo esc_html( $entry['title'] ); ?></strong><br />
												<a href="<?php echo esc_url( $entry['url'] ); ?>" target="_blank" rel="noopener noreferrer">Ver ficha en Yamaha ↗</a>
											</div>
										</div>
									</td>
									<td><?php echo esc_html( $entry['category'] ); ?></td>
									<td><strong><?php echo esc_html( motopart_format_price_usd( $entry['price'] ) ); ?></strong></td>
									<td>
										<?php echo esc_html( (string) count( $product['specs'] ) ); ?> especificaciones ·
										<?php echo esc_html( (string) count( $product['colors'] ) ); ?> color(es) ·
										<?php echo esc_html( (string) min( 4, count( $product['gallery'] ) ) ); ?> imágenes de galería
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
					<p class="submit">
						<button type="submit" class="button button-primary" data-loading-text="Importando modelos e imágenes…">Importar seleccionados</button>
						<span class="description">La importación descarga las imágenes a la Biblioteca de Medios y puede tardar.</span>
					</p>
				</form>
			<?php else : ?>
				<p class="motopart-yamaha-ok">No hay modelos nuevos en Yamaha.</p>
			<?php endif; ?>

			<h2>Cambios de precio</h2>
			<?php if ( $price_items ) : ?>
				<p>Yamaha cambió el precio en dólares de estos modelos. Al aplicar, solo se actualiza el precio; no se modifican textos, especificaciones, colores ni imágenes.</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="motopart-yamaha-form" data-confirm="¿Aplicar los precios seleccionados?">
					<input type="hidden" name="action" value="motopart_yamaha_apply_prices" />
					<?php wp_nonce_field( 'motopart_yamaha_apply_prices' ); ?>
					<table class="widefat striped motopart-yamaha-table">
						<thead>
							<tr>
								<th class="check-column"><input type="checkbox" data-check-all="yamaha-price" aria-label="Seleccionar todos los cambios de precio" checked /></th>
								<th>Modelo</th>
								<th>Precio actual</th>
								<th>Precio en Yamaha</th>
								<th>Diferencia</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $price_items as $entry ) : ?>
								<?php $diff = (float) $entry['price'] - (float) $entry['old_price']; ?>
								<tr>
									<th scope="row" class="check-column">
										<input type="checkbox" name="price_ids[]" value="<?php echo esc_attr( $entry['id'] ); ?>" data-group="yamaha-price" checked />
									</th>
									<td>
										<strong>
											<?php if ( $entry['local_id'] ) : ?>
												<a href="<?php echo esc_url( (string) get_edit_post_link( (int) $entry['local_id'] ) ); ?>"><?php echo esc_html( $entry['title'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $entry['title'] ); ?>
											<?php endif; ?>
										</strong>
										<br /><span class="description"><?php echo esc_html( $entry['category'] ); ?></span>
									</td>
									<td><?php echo esc_html( $entry['old_price'] > 0 ? motopart_format_price_usd( $entry['old_price'] ) : 'Sin precio' ); ?></td>
									<td><strong><?php echo esc_html( motopart_format_price_usd( $entry['price'] ) ); ?></strong></td>
									<td>
										<?php if ( $entry['old_price'] > 0 && $diff ) : ?>
											<span class="motopart-yamaha-diff <?php echo $diff > 0 ? 'is-up' : 'is-down'; ?>">
												<?php echo $diff > 0 ? '▲' : '▼'; ?>
												<?php echo esc_html( motopart_format_price_usd( abs( $diff ) ) ); ?>
											</span>
										<?php else : ?>
											—
										<?php endif; ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
					<p class="submit">
						<button type="submit" class="button button-primary" data-loading-text="Aplicando precios…">Aplicar precios seleccionados</button>
					</p>
				</form>
			<?php else : ?>
				<p class="motopart-yamaha-ok">Sin cambios de precio.</p>
			<?php endif; ?>

			<?php if ( ! empty( $scan['discontinued'] ) ) : ?>
				<h2>Posibles modelos descontinuados</h2>
				<p>Estos modelos están en el catálogo local pero ya no aparecen en el menú de motos de Yamaha. Revísalos antes de despublicarlos; no se modifican automáticamente.</p>
				<table class="widefat striped motopart-yamaha-table">
					<thead>
						<tr>
							<th>Modelo local</th>
							<th>ID Yamaha</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $scan['discontinued'] as $entry ) : ?>
							<tr>
								<td><a href="<?php echo esc_url( (string) get_edit_post_link( (int) $entry['post_id'] ) ); ?>"><?php echo esc_html( $entry['title'] ); ?></a></td>
								<td><?php echo esc_html( $entry['id'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<?php
}
