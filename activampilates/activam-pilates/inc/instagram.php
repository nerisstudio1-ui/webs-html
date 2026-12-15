<?php
/**
 * Feed de Instagram que se actualiza solo.
 *
 * Uso: shortcode [activam_instagram] (o [activam_instagram numero="8"]) en cualquier página.
 *
 * Fuentes, por orden:
 *  1. Token de Instagram guardado en Apariencia → Instagram (API oficial de Instagram).
 *     Se piden las últimas publicaciones cada hora y el token se renueva solo cada semana.
 *  2. Si no hay token pero está activo el plugin "Smash Balloon Instagram Feed", se usa ese plugin.
 *  3. Si no hay nada conectado, se muestran los vídeos de muestra del tema.
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;

const ACTIVAM_IG_API       = 'https://graph.instagram.com';
const ACTIVAM_IG_CACHE     = 'activam_ig_feed';
const ACTIVAM_IG_CACHE_TTL = HOUR_IN_SECONDS;

/* -------------------------------------------------------------------------
 * Datos
 * ---------------------------------------------------------------------- */

function activam_ig_token() {
	return trim( (string) get_option( 'activam_ig_token', '' ) );
}

/**
 * Devuelve las últimas publicaciones (array) usando caché de 1 hora.
 * Si Instagram falla se devuelve la última copia buena.
 */
function activam_ig_posts( $force = false ) {
	$token = activam_ig_token();
	if ( '' === $token ) {
		return array();
	}

	if ( ! $force ) {
		$cached = get_transient( ACTIVAM_IG_CACHE );
		if ( is_array( $cached ) ) {
			return $cached;
		}
	}

	$url = add_query_arg(
		array(
			'fields'       => 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp',
			'limit'        => 12,
			'access_token' => $token,
		),
		ACTIVAM_IG_API . '/me/media'
	);

	$res  = wp_remote_get( $url, array( 'timeout' => 12 ) );
	$code = wp_remote_retrieve_response_code( $res );
	$body = json_decode( wp_remote_retrieve_body( $res ), true );

	if ( is_wp_error( $res ) || 200 !== (int) $code || empty( $body['data'] ) || ! is_array( $body['data'] ) ) {
		if ( is_wp_error( $res ) ) {
			$msg = $res->get_error_message();
		} elseif ( isset( $body['error']['message'] ) ) {
			$msg = $body['error']['message'];
		} else {
			$msg = sprintf( 'Respuesta inesperada de Instagram (código %s).', $code );
		}
		update_option( 'activam_ig_error', array( 'time' => time(), 'msg' => sanitize_text_field( $msg ) ), false );

		$last = get_option( 'activam_ig_last', array() );
		// Reintentar en 15 minutos en lugar de en cada visita.
		set_transient( ACTIVAM_IG_CACHE, is_array( $last ) ? $last : array(), 15 * MINUTE_IN_SECONDS );
		return is_array( $last ) ? $last : array();
	}

	$posts = array();
	foreach ( $body['data'] as $item ) {
		if ( empty( $item['permalink'] ) || empty( $item['media_url'] ) ) {
			continue;
		}
		$posts[] = array(
			'type'      => isset( $item['media_type'] ) ? $item['media_type'] : 'IMAGE',
			'media'     => $item['media_url'],
			'thumb'     => isset( $item['thumbnail_url'] ) ? $item['thumbnail_url'] : '',
			'permalink' => $item['permalink'],
			'caption'   => isset( $item['caption'] ) ? wp_strip_all_tags( $item['caption'] ) : '',
		);
	}

	set_transient( ACTIVAM_IG_CACHE, $posts, ACTIVAM_IG_CACHE_TTL );
	update_option( 'activam_ig_last', $posts, false );
	update_option( 'activam_ig_fetched', time(), false );
	delete_option( 'activam_ig_error' );

	return $posts;
}

/**
 * Renueva el token (dura 60 días; se renueva cada semana para que no caduque nunca).
 */
function activam_ig_refresh_token() {
	$token = activam_ig_token();
	if ( '' === $token ) {
		return;
	}
	$res  = wp_remote_get(
		add_query_arg(
			array(
				'grant_type'   => 'ig_refresh_token',
				'access_token' => $token,
			),
			ACTIVAM_IG_API . '/refresh_access_token'
		),
		array( 'timeout' => 12 )
	);
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( ! is_wp_error( $res ) && ! empty( $body['access_token'] ) ) {
		update_option( 'activam_ig_token', sanitize_text_field( $body['access_token'] ), false );
		update_option( 'activam_ig_token_time', time(), false );
	}
}
add_action( 'activam_ig_refresh', 'activam_ig_refresh_token' );

add_action(
	'init',
	function () {
		if ( activam_ig_token() && ! wp_next_scheduled( 'activam_ig_refresh' ) ) {
			wp_schedule_event( time() + DAY_IN_SECONDS, 'weekly', 'activam_ig_refresh' );
		}
	}
);

add_action(
	'switch_theme',
	function () {
		wp_clear_scheduled_hook( 'activam_ig_refresh' );
	}
);

/* -------------------------------------------------------------------------
 * Salida
 * ---------------------------------------------------------------------- */

function activam_ig_profile_url() {
	return get_theme_mod( 'activam_instagram', 'https://www.instagram.com/activampilatestraining/' );
}

function activam_ig_shortcode( $atts ) {
	$atts   = shortcode_atts( array( 'numero' => 0 ), $atts, 'activam_instagram' );
	$number = (int) $atts['numero'];
	if ( $number < 1 ) {
		$number = (int) get_option( 'activam_ig_number', 4 );
	}
	$number = max( 1, min( 12, $number ) );

	$posts = activam_ig_posts();

	// Sin token propio: usar Smash Balloon si está instalado.
	if ( empty( $posts ) && '' === activam_ig_token() && shortcode_exists( 'instagram-feed' ) ) {
		return '<div class="activam-igfeed activam-igfeed--plugin">' . do_shortcode( '[instagram-feed num="' . $number . '" cols="4"]' ) . '</div>';
	}

	$items = '';
	if ( $posts ) {
		foreach ( array_slice( $posts, 0, $number ) as $post ) {
			$label = $post['caption'] ? wp_trim_words( $post['caption'], 14, '…' ) : __( 'Ver publicación en Instagram', 'activam' );
			if ( 'VIDEO' === $post['type'] ) {
				$media = sprintf(
					'<video src="%s" poster="%s" autoplay muted loop playsinline preload="metadata"></video>',
					esc_url( $post['media'] ),
					esc_url( $post['thumb'] )
				);
			} else {
				$media = sprintf( '<img src="%s" alt="%s" loading="lazy" decoding="async">', esc_url( $post['media'] ), esc_attr( $label ) );
			}
			$items .= sprintf(
				'<a class="activam-igfeed__item" href="%s" target="_blank" rel="noopener" aria-label="%s">%s<span class="activam-igfeed__icon" aria-hidden="true"></span></a>',
				esc_url( $post['permalink'] ),
				esc_attr( $label ),
				$media
			);
		}
	} else {
		// Muestra del tema hasta que se conecte la cuenta.
		$demo = array( 'video-equipo-reformer.mp4', 'video-clase-3.mp4', 'video-clase-4.mp4', 'video-clase-5.mp4', 'video-clase-1.mp4', 'video-clase-2.mp4', 'video-clase-6.mp4', 'video-prueba-reformer.mp4' );
		$url  = activam_ig_profile_url();
		foreach ( array_slice( $demo, 0, min( $number, count( $demo ) ) ) as $file ) {
			$items .= sprintf(
				'<a class="activam-igfeed__item" href="%s" target="_blank" rel="noopener" aria-label="%s"><video src="%s" autoplay muted loop playsinline preload="metadata"></video><span class="activam-igfeed__icon" aria-hidden="true"></span></a>',
				esc_url( $url ),
				esc_attr__( 'Ver Instagram', 'activam' ),
				esc_url( get_template_directory_uri() . '/demo/media/' . $file )
			);
		}
	}

	$notice = '';
	if ( '' === activam_ig_token() && current_user_can( 'manage_options' ) ) {
		$notice = sprintf(
			'<p class="activam-igfeed__notice">%s <a href="%s">%s</a></p>',
			esc_html__( 'Solo lo ves tú: estos son vídeos de muestra.', 'activam' ),
			esc_url( admin_url( 'themes.php?page=activam-instagram' ) ),
			esc_html__( 'Conecta Instagram para que salgan tus publicaciones', 'activam' )
		);
	}

	return '<div class="activam-igfeed">' . $items . '</div>' . $notice;
}
add_shortcode( 'activam_instagram', 'activam_ig_shortcode' );

/* -------------------------------------------------------------------------
 * Ajustes: Apariencia → Instagram
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Instagram', 'activam' ), __( 'Instagram', 'activam' ), 'manage_options', 'activam-instagram', 'activam_ig_settings_page' );
	}
);

add_action(
	'admin_post_activam_ig_save',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No tienes permiso.', 'activam' ) );
		}
		check_admin_referer( 'activam_ig_save' );

		$msg = 'saved';
		if ( isset( $_POST['disconnect'] ) ) {
			delete_option( 'activam_ig_token' );
			delete_option( 'activam_ig_last' );
			delete_option( 'activam_ig_error' );
			delete_transient( ACTIVAM_IG_CACHE );
			wp_clear_scheduled_hook( 'activam_ig_refresh' );
			$msg = 'disconnected';
		} else {
			$token = isset( $_POST['activam_ig_token'] ) ? sanitize_text_field( wp_unslash( $_POST['activam_ig_token'] ) ) : '';
			$num   = isset( $_POST['activam_ig_number'] ) ? absint( $_POST['activam_ig_number'] ) : 4;
			update_option( 'activam_ig_number', max( 1, min( 12, $num ) ) );
			if ( '' !== $token && $token !== activam_ig_token() ) {
				update_option( 'activam_ig_token', $token, false );
				update_option( 'activam_ig_token_time', time(), false );
			}
			if ( activam_ig_token() ) {
				$posts = activam_ig_posts( true );
				$msg   = $posts && ! get_option( 'activam_ig_error' ) ? 'ok' : 'error';
			}
		}
		wp_safe_redirect( add_query_arg( 'activam_ig', $msg, admin_url( 'themes.php?page=activam-instagram' ) ) );
		exit;
	}
);

function activam_ig_settings_page() {
	$token   = activam_ig_token();
	$number  = (int) get_option( 'activam_ig_number', 4 );
	$fetched = (int) get_option( 'activam_ig_fetched', 0 );
	$error   = get_option( 'activam_ig_error' );
	$last    = get_option( 'activam_ig_last', array() );
	$status  = isset( $_GET['activam_ig'] ) ? sanitize_key( $_GET['activam_ig'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Instagram', 'activam' ); ?></h1>

		<?php if ( 'ok' === $status ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( '¡Conectado! Tus publicaciones ya salen en la web y se actualizarán solas cada hora.', 'activam' ); ?></p></div>
		<?php elseif ( 'error' === $status && $error ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( sprintf( __( 'Instagram ha respondido con un error: %s', 'activam' ), $error['msg'] ) ); ?></p></div>
		<?php elseif ( 'disconnected' === $status ) : ?>
			<div class="notice notice-info"><p><?php esc_html_e( 'Cuenta desconectada. Se muestran los vídeos de muestra.', 'activam' ); ?></p></div>
		<?php elseif ( 'saved' === $status ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Ajustes guardados.', 'activam' ); ?></p></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'La sección "Síguenos en Instagram" de la portada muestra tus últimas publicaciones y se actualiza sola. Puedes ponerla en cualquier otra página con un bloque "Código corto" que contenga:', 'activam' ); ?> <code>[activam_instagram]</code></p>

		<h2><?php esc_html_e( 'Estado', 'activam' ); ?></h2>
		<?php if ( $token ) : ?>
			<p>
				<strong style="color:#008a20">● <?php esc_html_e( 'Conectado', 'activam' ); ?></strong>
				<?php
				if ( $fetched ) {
					/* translators: %s: tiempo transcurrido */
					echo ' — ' . esc_html( sprintf( __( 'última actualización hace %s', 'activam' ), human_time_diff( $fetched ) ) );
				}
				echo ' — ' . esc_html( sprintf( _n( '%d publicación', '%d publicaciones', count( (array) $last ), 'activam' ), count( (array) $last ) ) );
				?>
			</p>
			<?php if ( $error ) : ?>
				<p style="color:#b32d2e"><?php echo esc_html( sprintf( __( 'Último error (%1$s): %2$s', 'activam' ), human_time_diff( $error['time'] ), $error['msg'] ) ); ?></p>
			<?php endif; ?>
		<?php elseif ( shortcode_exists( 'instagram-feed' ) ) : ?>
			<p><strong>● <?php esc_html_e( 'Usando el plugin Smash Balloon Instagram Feed.', 'activam' ); ?></strong> <?php esc_html_e( 'Las publicaciones salen de la cuenta conectada en ese plugin.', 'activam' ); ?></p>
		<?php else : ?>
			<p><strong style="color:#996800">● <?php esc_html_e( 'Sin conectar', 'activam' ); ?></strong> — <?php esc_html_e( 'ahora se ven vídeos de muestra del tema.', 'activam' ); ?></p>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="activam_ig_save">
			<?php wp_nonce_field( 'activam_ig_save' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="activam_ig_token"><?php esc_html_e( 'Token de acceso de Instagram', 'activam' ); ?></label></th>
					<td>
						<input type="password" class="large-text" id="activam_ig_token" name="activam_ig_token" value="" autocomplete="off" placeholder="<?php echo $token ? esc_attr__( '•••••••• (guardado — déjalo vacío para mantenerlo)', 'activam' ) : 'IGAA…'; ?>">
						<p class="description"><?php esc_html_e( 'Se renueva solo cada semana, así que no caduca.', 'activam' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="activam_ig_number"><?php esc_html_e( 'Publicaciones a mostrar', 'activam' ); ?></label></th>
					<td>
						<select id="activam_ig_number" name="activam_ig_number">
							<?php foreach ( array( 4, 8, 12 ) as $n ) : ?>
								<option value="<?php echo (int) $n; ?>" <?php selected( $number, $n ); ?>><?php echo (int) $n; ?></option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
			</table>
			<p class="submit">
				<?php submit_button( $token ? __( 'Guardar y actualizar ahora', 'activam' ) : __( 'Conectar', 'activam' ), 'primary', 'submit', false ); ?>
				<?php if ( $token ) : ?>
					&nbsp;<?php submit_button( __( 'Desconectar', 'activam' ), 'secondary', 'disconnect', false ); ?>
				<?php endif; ?>
			</p>
		</form>

		<h2><?php esc_html_e( 'Cómo conseguir el token (una sola vez)', 'activam' ); ?></h2>
		<ol>
			<li><?php esc_html_e( 'La cuenta de Instagram tiene que ser profesional (Empresa o Creador). Se cambia gratis en la app: Configuración → Tipo de cuenta.', 'activam' ); ?></li>
			<li><?php echo wp_kses_post( __( 'Entra en <a href="https://developers.facebook.com/apps" target="_blank" rel="noopener">developers.facebook.com/apps</a> → <strong>Crear app</strong> → caso de uso <strong>"Administrar mensajes y contenido en Instagram"</strong>.', 'activam' ) ); ?></li>
			<li><?php echo wp_kses_post( __( 'En la app: <strong>API de Instagram → Configuración de la API con inicio de sesión de Instagram</strong> → <strong>Generar tokens de acceso</strong> → <strong>Añadir cuenta</strong> e inicia sesión con la cuenta de Instagram del estudio.', 'activam' ) ); ?></li>
			<li><?php esc_html_e( 'Pulsa "Generar token", cópialo y pégalo arriba. Listo.', 'activam' ); ?></li>
		</ol>
		<p><em><?php echo wp_kses_post( __( 'Alternativa sin token: instala el plugin gratuito <strong>Smash Balloon Social Photo Feed</strong> (Plugins → Añadir nuevo), conecta la cuenta desde ese plugin y deja este campo vacío. El tema lo usará automáticamente.', 'activam' ) ); ?></em></p>
	</div>
	<?php
}
