<?php
/**
 * Importador de contenido: crea las páginas de la web (hechas con Elementor),
 * sube todas las fotos y vídeos a la Biblioteca de medios, crea los menús,
 * el formulario de contacto y los colores/tipografías globales de Elementor.
 *
 * Apariencia → Importar web Activa'M
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;

/**
 * Importador.
 */
class Activam_Importer {

	const OPTION     = 'activam_import_state';
	const PAGE_SLUG  = 'activam-import';
	const NONCE      = 'activam_import';
	const DEMO_DIR   = '/demo';

	/**
	 * Estado guardado (medios y páginas creados).
	 *
	 * @var array
	 */
	private $state = array();

	/**
	 * Registro de lo que ha pasado durante la importación.
	 *
	 * @var array
	 */
	private $log = array();

	/**
	 * Engancha la página de administración.
	 */
	public static function init() {
		$self = new self();
		add_action( 'admin_menu', array( $self, 'menu' ) );
		add_action( 'admin_post_activam_import', array( $self, 'handle' ) );
		add_action( 'admin_notices', array( $self, 'notice' ) );
	}

	/**
	 * Entrada en Apariencia.
	 */
	public function menu() {
		add_theme_page(
			__( "Importar web Activa'M", 'activam' ),
			__( "Importar web Activa'M", 'activam' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * Aviso tras activar el tema.
	 */
	public function notice() {
		$screen = get_current_screen();
		if ( ! current_user_can( 'manage_options' ) || ( $screen && 'appearance_page_' . self::PAGE_SLUG === $screen->id ) ) {
			return;
		}
		$state = get_option( self::OPTION, array() );
		if ( ! empty( $state['pages'] ) ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p><strong>%1$s</strong> %2$s <a class="button button-primary" style="margin-left:8px" href="%3$s">%4$s</a></p></div>',
			esc_html__( "Tema Activa'M activado.", 'activam' ),
			esc_html__( 'Importa las páginas, fotos y vídeos de la web para editarlas con Elementor.', 'activam' ),
			esc_url( admin_url( 'themes.php?page=' . self::PAGE_SLUG ) ),
			esc_html__( 'Importar ahora', 'activam' )
		);
	}

	/**
	 * Lee el manifiesto de páginas.
	 */
	private function manifest() {
		$file = ACTIVAM_DIR . self::DEMO_DIR . '/pages/manifest.json';
		$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore
		return is_array( $data ) ? $data : array();
	}

	/**
	 * Pantalla del importador.
	 */
	public function render() {
		$elementor = did_action( 'elementor/loaded' );
		$cf7       = class_exists( 'WPCF7_ContactForm' );
		$state     = get_option( self::OPTION, array() );
		$result    = get_transient( 'activam_import_result' );
		delete_transient( 'activam_import_result' );
		?>
		<div class="wrap" style="max-width:860px">
			<h1><?php esc_html_e( "Importar web Activa'M", 'activam' ); ?></h1>

			<?php if ( $result ) : ?>
				<div class="notice notice-success"><p><strong><?php esc_html_e( 'Importación terminada.', 'activam' ); ?></strong></p>
					<ul style="list-style:disc;padding-left:20px">
						<?php foreach ( $result as $line ) : ?>
							<li><?php echo wp_kses_post( $line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<p><?php esc_html_e( 'Con un clic se crean todas las páginas de la web (Inicio, Nosotros, Horarios, Servicios y tarifas, Contacto, FAQ y textos legales) montadas con Elementor, se suben todas las fotos y vídeos a la Biblioteca de medios, y se configuran el menú, la portada, el logo, el formulario de contacto y los colores y tipografías globales.', 'activam' ); ?></p>
			<p><?php esc_html_e( 'No se borra nada: si ya existe una página con el mismo nombre, la nueva se crea al lado. Si vuelves a importar, las páginas creadas por el importador se actualizan (los cambios hechos en ellas se perderían).', 'activam' ); ?></p>

			<h2><?php esc_html_e( 'Plugins', 'activam' ); ?></h2>
			<table class="widefat striped" style="max-width:600px">
				<tr>
					<td><strong>Elementor</strong> (<?php esc_html_e( 'obligatorio', 'activam' ); ?>)</td>
					<td><?php echo $elementor ? '✅ ' . esc_html__( 'Activo', 'activam' ) : '❌ <a href="' . esc_url( admin_url( 'plugin-install.php?s=elementor&tab=search&type=term' ) ) . '">' . esc_html__( 'Instalar', 'activam' ) . '</a>'; ?></td>
				</tr>
				<tr>
					<td><strong>Contact Form 7</strong> (<?php esc_html_e( 'para el formulario de contacto', 'activam' ); ?>)</td>
					<td><?php echo $cf7 ? '✅ ' . esc_html__( 'Activo', 'activam' ) : '⚠️ <a href="' . esc_url( admin_url( 'plugin-install.php?s=contact+form+7&tab=search&type=term' ) ) . '">' . esc_html__( 'Instalar', 'activam' ) . '</a>'; ?></td>
				</tr>
			</table>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:24px">
				<input type="hidden" name="action" value="activam_import" />
				<?php wp_nonce_field( self::NONCE ); ?>
				<p>
					<label><input type="checkbox" name="set_front" value="1" checked /> <?php esc_html_e( 'Usar la página "Inicio" como portada', 'activam' ); ?></label><br />
					<label><input type="checkbox" name="set_menus" value="1" checked /> <?php esc_html_e( 'Crear y asignar el menú principal y el menú legal', 'activam' ); ?></label><br />
					<label><input type="checkbox" name="set_kit" value="1" checked /> <?php esc_html_e( 'Aplicar colores y tipografías globales de Elementor', 'activam' ); ?></label><br />
					<label><input type="checkbox" name="set_logo" value="1" checked /> <?php esc_html_e( 'Poner el logo y el icono del sitio', 'activam' ); ?></label>
				</p>
				<?php
				submit_button(
					empty( $state['pages'] ) ? __( 'Importar la web', 'activam' ) : __( 'Volver a importar', 'activam' ),
					'primary hero',
					'submit',
					false,
					$elementor ? array() : array( 'disabled' => 'disabled' )
				);
				?>
				<?php if ( ! $elementor ) : ?>
					<p class="description"><?php esc_html_e( 'Instala y activa Elementor para poder importar.', 'activam' ); ?></p>
				<?php endif; ?>
			</form>

			<?php if ( ! empty( $state['pages'] ) ) : ?>
				<h2 style="margin-top:40px"><?php esc_html_e( 'Páginas importadas', 'activam' ); ?></h2>
				<table class="widefat striped">
					<?php
					foreach ( $state['pages'] as $slug => $id ) :
						if ( ! get_post( $id ) ) {
							continue;
						}
						?>
						<tr>
							<td><strong><?php echo esc_html( get_the_title( $id ) ); ?></strong></td>
							<td><a href="<?php echo esc_url( get_permalink( $id ) ); ?>" target="_blank"><?php esc_html_e( 'Ver', 'activam' ); ?></a></td>
							<td>
								<?php if ( get_post_meta( $id, '_elementor_edit_mode', true ) ) : ?>
									<a href="<?php echo esc_url( admin_url( 'post.php?post=' . $id . '&action=elementor' ) ); ?>"><?php esc_html_e( 'Editar con Elementor', 'activam' ); ?></a>
								<?php else : ?>
									<a href="<?php echo esc_url( get_edit_post_link( $id ) ); ?>"><?php esc_html_e( 'Editar', 'activam' ); ?></a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Procesa el formulario.
	 */
	public function handle() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No tienes permisos para hacer esto.', 'activam' ) );
		}
		check_admin_referer( self::NONCE );

		if ( ! did_action( 'elementor/loaded' ) ) {
			wp_die( esc_html__( 'Activa Elementor antes de importar.', 'activam' ) );
		}

		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 600 ); // phpcs:ignore
		}
		wp_raise_memory_limit( 'admin' );

		$this->run(
			array(
				'set_front' => ! empty( $_POST['set_front'] ),
				'set_menus' => ! empty( $_POST['set_menus'] ),
				'set_kit'   => ! empty( $_POST['set_kit'] ),
				'set_logo'  => ! empty( $_POST['set_logo'] ),
			)
		);

		set_transient( 'activam_import_result', $this->log, 300 );
		wp_safe_redirect( admin_url( 'themes.php?page=' . self::PAGE_SLUG ) );
		exit;
	}

	/**
	 * Importa todo.
	 *
	 * @param array $opts Opciones.
	 */
	public function run( $opts ) {
		$this->state = wp_parse_args( get_option( self::OPTION, array() ), array( 'media' => array(), 'pages' => array(), 'menus' => array(), 'form' => 0 ) );
		$manifest    = $this->manifest();

		$this->import_media();
		update_option( self::OPTION, $this->state, false );

		// 1) Crear las páginas vacías para conocer sus enlaces.
		foreach ( $manifest as $page ) {
			$this->ensure_page( $page );
		}

		// 2) Formulario de contacto.
		$this->ensure_form();

		// 3) Rellenar el contenido.
		foreach ( $manifest as $page ) {
			$this->fill_page( $page );
		}
		update_option( self::OPTION, $this->state, false );

		if ( $opts['set_front'] ) {
			$this->set_front( $manifest );
		}
		if ( $opts['set_menus'] ) {
			$this->set_menus( $manifest );
		}
		if ( $opts['set_kit'] ) {
			$this->set_kit();
		}
		if ( $opts['set_logo'] ) {
			$this->set_logo();
		}

		update_option( self::OPTION, $this->state, false );

		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		flush_rewrite_rules();
	}

	/**
	 * Sube las fotos y vídeos de /demo/media a la Biblioteca de medios.
	 */
	private function import_media() {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$dir   = ACTIVAM_DIR . self::DEMO_DIR . '/media';
		$files = glob( $dir . '/*.{jpg,jpeg,png,webp,mp4}', GLOB_BRACE );
		$new   = 0;

		foreach ( (array) $files as $path ) {
			$name = basename( $path );
			if ( ! empty( $this->state['media'][ $name ] ) && get_post( $this->state['media'][ $name ] ) ) {
				continue;
			}

			$tmp = wp_tempnam( $name );
			if ( ! $tmp || ! copy( $path, $tmp ) ) {
				$this->log[] = sprintf( __( 'No se pudo copiar %s.', 'activam' ), esc_html( $name ) );
				continue;
			}

			$id = media_handle_sideload(
				array(
					'name'     => $name,
					'tmp_name' => $tmp,
				),
				0,
				$this->title_from_file( $name )
			);

			if ( is_wp_error( $id ) ) {
				wp_delete_file( $tmp );
				$this->log[] = sprintf( __( 'Error al subir %1$s: %2$s', 'activam' ), esc_html( $name ), esc_html( $id->get_error_message() ) );
				continue;
			}

			update_post_meta( $id, '_wp_attachment_image_alt', $this->title_from_file( $name ) );
			update_post_meta( $id, '_activam_demo', 1 );
			$this->state['media'][ $name ] = $id;
			$new++;
		}

		$this->log[] = sprintf( __( 'Medios: %1$d nuevos, %2$d en total en la Biblioteca.', 'activam' ), $new, count( $this->state['media'] ) );
	}

	/**
	 * "grupos-pilates-mat.jpg" → "Grupos pilates mat".
	 */
	private function title_from_file( $name ) {
		$title = preg_replace( '/\.[a-z0-9]+$/i', '', $name );
		return ucfirst( str_replace( '-', ' ', $title ) );
	}

	/**
	 * Crea la página si no existe (o reutiliza la que creó el importador).
	 */
	private function ensure_page( $page ) {
		$slug = $page['slug'];
		if ( ! empty( $this->state['pages'][ $slug ] ) && get_post( $this->state['pages'][ $slug ] ) && 'trash' !== get_post_status( $this->state['pages'][ $slug ] ) ) {
			return;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $page['title'],
				'post_name'   => $slug,
				'menu_order'  => isset( $page['order'] ) ? (int) $page['order'] : 0,
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$this->log[] = sprintf( __( 'No se pudo crear la página %1$s: %2$s', 'activam' ), esc_html( $page['title'] ), esc_html( $id->get_error_message() ) );
			return;
		}
		update_post_meta( $id, '_activam_demo', 1 );
		$this->state['pages'][ $slug ] = $id;
		if ( get_post_field( 'post_name', $id ) !== $slug ) {
			$this->log[] = sprintf( __( 'Ya existía una página "%1$s": la nueva tiene la dirección /%2$s/.', 'activam' ), esc_html( $page['title'] ), esc_html( get_post_field( 'post_name', $id ) ) );
		}
	}

	/**
	 * Crea el formulario de Contact Form 7.
	 */
	private function ensure_form() {
		if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
			return;
		}
		if ( ! empty( $this->state['form'] ) && get_post( $this->state['form'] ) ) {
			return;
		}

		$privacy = $this->page_url( 'politica-de-privacidad' );
		$email   = activam_mod( 'activam_email' ) ? activam_mod( 'activam_email' ) : get_option( 'admin_email' );

		$form  = '<div class="activam-form-row"><p>[text* your-name placeholder "Nombre"]</p><p>[text* your-lastname placeholder "Apellidos"]</p></div>' . "\n";
		$form .= '<div class="activam-form-row"><p>[email* your-email placeholder "Email"]</p><p>[tel* tel placeholder "Teléfono"]</p></div>' . "\n";
		$form .= '<p>[select interes first_as_label "¿Qué te interesa?" "Pilates Reformer" "Pilates MAT" "Tonificación" "Fuerza" "Embarazadas" "Sesión de prueba"]</p>' . "\n";
		$form .= '<p>[textarea textarea placeholder "Cuéntanos qué buscas, tu disponibilidad…"]</p>' . "\n";
		$form .= '<p>[acceptance politica-privacidad] He leído y acepto la <a href="' . esc_url( $privacy ) . '" target="_blank">Política de Privacidad</a> [/acceptance]</p>' . "\n";
		$form .= '<p>[submit "Enviar"]</p>';

		$cf = WPCF7_ContactForm::get_template(
			array(
				'title' => "Contacto Activa'M",
			)
		);
		$props         = $cf->get_properties();
		$props['form'] = $form;
		$props['mail'] = array_merge(
			(array) $props['mail'],
			array(
				'subject'            => 'Nueva solicitud desde la web: [your-name] [your-lastname]',
				'recipient'          => $email,
				'body'               => "Nombre: [your-name] [your-lastname]\nEmail: [your-email]\nTeléfono: [tel]\nInterés: [interes]\n\nMensaje:\n[textarea]\n\n--\nEnviado desde [_site_url]",
				'additional_headers' => 'Reply-To: [your-email]',
			)
		);
		$cf->set_properties( $props );
		$cf->save();

		$this->state['form'] = $cf->id();
		$this->log[]         = __( 'Formulario de contacto creado (Contact Form 7). Los mensajes llegan al email configurado en Apariencia → Personalizar.', 'activam' );
	}

	/**
	 * Rellena la página con su contenido.
	 */
	private function fill_page( $page ) {
		$slug = $page['slug'];
		if ( empty( $this->state['pages'][ $slug ] ) ) {
			return;
		}
		$id   = $this->state['pages'][ $slug ];
		$file = ACTIVAM_DIR . self::DEMO_DIR . '/pages/' . $page['file'];
		$raw  = (string) file_get_contents( $file ); // phpcs:ignore

		if ( 'elementor' === $page['type'] ) {
			$data = json_decode( $raw, true );
			if ( ! is_array( $data ) ) {
				$this->log[] = sprintf( __( 'Contenido no válido en %s.', 'activam' ), esc_html( $page['file'] ) );
				return;
			}
			$data = $this->replace_tokens( $data );

			wp_update_post(
				array(
					'ID'           => $id,
					'post_title'   => $page['title'],
					'post_content' => '',
				)
			);
			update_post_meta( $id, '_elementor_edit_mode', 'builder' );
			update_post_meta( $id, '_elementor_template_type', 'wp-page' );
			update_post_meta( $id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
			update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
			update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
			update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			delete_post_meta( $id, '_elementor_css' );
			delete_post_meta( $id, '_elementor_element_cache' );
			delete_post_meta( $id, '_elementor_page_assets' );
		} else {
			wp_update_post(
				array(
					'ID'           => $id,
					'post_title'   => $page['title'],
					'post_content' => $this->replace_string_tokens( $raw ),
				)
			);
			update_post_meta( $id, '_wp_page_template', 'default' );
		}
	}

	/**
	 * Sustituye los marcadores {{id:…}}, {{media:…}}, {{page:…}}, {{form}}, {{home}}.
	 */
	private function replace_tokens( $value ) {
		if ( is_array( $value ) ) {
			foreach ( $value as $k => $v ) {
				$value[ $k ] = $this->replace_tokens( $v );
			}
			return $value;
		}
		if ( ! is_string( $value ) ) {
			return $value;
		}
		if ( preg_match( '/^\{\{id:([^}]+)\}\}$/', $value, $m ) ) {
			return isset( $this->state['media'][ $m[1] ] ) ? (int) $this->state['media'][ $m[1] ] : '';
		}
		return $this->replace_string_tokens( $value );
	}

	/**
	 * Sustituye marcadores dentro de un texto.
	 */
	private function replace_string_tokens( $text ) {
		return preg_replace_callback(
			'/\{\{(media|page|form|home|phone_link|whatsapp)(?::([^}]+))?\}\}/',
			function ( $m ) {
				$arg = isset( $m[2] ) ? $m[2] : '';
				switch ( $m[1] ) {
					case 'media':
						if ( isset( $this->state['media'][ $arg ] ) ) {
							$url = wp_get_attachment_url( $this->state['media'][ $arg ] );
							if ( $url ) {
								return $url;
							}
						}
						return ACTIVAM_URI . self::DEMO_DIR . '/media/' . $arg;
					case 'page':
						return $this->page_url( $arg );
					case 'home':
						return home_url( '/' );
					case 'phone_link':
						return 'tel:' . preg_replace( '/[^0-9+]/', '', activam_mod( 'activam_phone' ) );
					case 'whatsapp':
						return 'https://wa.me/' . preg_replace( '/\D/', '', activam_mod( 'activam_whatsapp_number' ) );
					case 'form':
						if ( ! empty( $this->state['form'] ) ) {
							return '[contact-form-7 id="' . (int) $this->state['form'] . '" title="Contacto Activa\'M"]';
						}
						return '<p>' . esc_html__( 'Instala Contact Form 7 y vuelve a importar para mostrar aquí el formulario.', 'activam' ) . '</p>';
				}
				return $m[0];
			},
			$text
		);
	}

	/**
	 * Enlace de una página importada.
	 */
	private function page_url( $slug ) {
		if ( ! empty( $this->state['pages'][ $slug ] ) ) {
			$url = get_permalink( $this->state['pages'][ $slug ] );
			if ( $url ) {
				return $url;
			}
		}
		return home_url( '/' . $slug . '/' );
	}

	/**
	 * Portada estática.
	 */
	private function set_front( $manifest ) {
		foreach ( $manifest as $page ) {
			if ( ! empty( $page['front'] ) && ! empty( $this->state['pages'][ $page['slug'] ] ) ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $this->state['pages'][ $page['slug'] ] );
				$this->log[] = sprintf( __( 'Portada: "%s".', 'activam' ), esc_html( $page['title'] ) );
			}
		}
	}

	/**
	 * Menú principal y menú legal.
	 */
	private function set_menus( $manifest ) {
		$menus = array(
			'primary' => array( "Menú principal Activa'M", 'menu' ),
			'legal'   => array( "Menú legal Activa'M", 'legal' ),
		);
		$locations = get_theme_mod( 'nav_menu_locations', array() );

		foreach ( $menus as $location => $conf ) {
			$menu_id = ! empty( $this->state['menus'][ $location ] ) ? (int) $this->state['menus'][ $location ] : 0;
			if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
				$existing = wp_get_nav_menu_object( $conf[0] );
				$menu_id  = $existing ? $existing->term_id : wp_create_nav_menu( $conf[0] );
			}
			if ( is_wp_error( $menu_id ) ) {
				continue;
			}
			foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
				wp_delete_post( $item->ID, true );
			}
			$position = 1;
			foreach ( $manifest as $page ) {
				if ( empty( $page[ $conf[1] ] ) || empty( $this->state['pages'][ $page['slug'] ] ) ) {
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => isset( $page['menu_label'] ) ? $page['menu_label'] : $page['title'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $this->state['pages'][ $page['slug'] ],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
						'menu-item-position'  => $position++,
					)
				);
			}
			$this->state['menus'][ $location ] = $menu_id;
			$locations[ $location ]             = $menu_id;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		$this->log[] = __( 'Menús creados y asignados (Apariencia → Menús).', 'activam' );
	}

	/**
	 * Colores y tipografías globales en el Kit de Elementor.
	 */
	private function set_kit() {
		$kit_id = (int) get_option( 'elementor_active_kit' );
		if ( ! $kit_id && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->kits_manager ) ) {
			$kit_id = (int) \Elementor\Plugin::$instance->kits_manager->get_active_id();
		}
		if ( ! $kit_id ) {
			$this->log[] = __( 'No se encontró el kit de Elementor; colores globales no aplicados.', 'activam' );
			return;
		}

		$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
		$settings = is_array( $settings ) ? $settings : array();
		$kit      = json_decode( (string) file_get_contents( ACTIVAM_DIR . self::DEMO_DIR . '/elementor-kit.json' ), true ); // phpcs:ignore

		if ( is_array( $kit ) ) {
			$settings = array_merge( $settings, $kit );
			update_post_meta( $kit_id, '_elementor_page_settings', $settings );
		}

		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
		update_option( 'elementor_experiment-container', 'active' );
		update_option( 'elementor_experiment-e_font_icon_svg', 'active' );

		$this->log[] = __( 'Colores y tipografías globales aplicados (Elementor → Ajustes del sitio).', 'activam' );
	}

	/**
	 * Logo e icono del sitio.
	 */
	private function set_logo() {
		if ( ! empty( $this->state['media']['logo-activam-pilates.png'] ) ) {
			set_theme_mod( 'custom_logo', (int) $this->state['media']['logo-activam-pilates.png'] );
		}
		if ( ! get_option( 'site_icon' ) && ! empty( $this->state['media']['icono-activam-512.jpg'] ) ) {
			update_option( 'site_icon', (int) $this->state['media']['icono-activam-512.jpg'] );
		}
		$this->log[] = __( 'Logo e icono del sitio configurados (Apariencia → Personalizar → Identidad del sitio).', 'activam' );
	}
}

Activam_Importer::init();
