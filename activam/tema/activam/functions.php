<?php
/**
 * Tema Activa'M: estilos, formulario de cita, idiomas, páginas legales, 404 y redirecciones de la web antigua.
 */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'activam', get_stylesheet_uri(), array(), $v );
	wp_enqueue_script( 'activam', get_theme_file_uri( 'assets/js/activam.js' ), array(), $v, array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

// Estilos de botón que el cliente puede elegir en la barra lateral del editor.
add_action( 'init', function () {
	$styles = array(
		'solid'   => 'Granate',
		'outline' => 'Contorno',
		'light'   => 'Claro (sobre foto o granate)',
		'ghost'   => 'Transparente (sobre foto o granate)',
	);
	foreach ( $styles as $name => $label ) {
		register_block_style( 'core/button', array( 'name' => $name, 'label' => $label ) );
	}
	register_block_pattern_category( 'activam', array( 'label' => "Activa'M" ) );
} );

// Icono del navegador si no se ha elegido uno en Ajustes > Identidad del sitio.
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( get_theme_file_uri( 'assets/img/simbolo-burdeos.png' ) ) . '">' . "\n";
	}
	echo '<meta name="theme-color" content="#49252f">' . "\n";
} );

/* ------------------------------------------------------------------ datos e idiomas */

function activam_piezas() {
	static $piezas = null;
	if ( null === $piezas ) {
		$piezas = require get_theme_file_path( 'inc/piezas.php' );
	}
	return $piezas;
}

function activam_pieza( $clave, $idioma = '' ) {
	$piezas = activam_piezas();
	$idioma = isset( $piezas[ $idioma ][ $clave ] ) ? $idioma : activam_idioma();
	return $piezas[ $idioma ][ $clave ];
}

// Ruta pedida sin la dirección del sitio ni barras: "ca/contacte".
function activam_ruta() {
	$ruta = (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( $base && 0 === strpos( $ruta, $base ) ) {
		$ruta = substr( $ruta, strlen( $base ) );
	}
	return trim( rawurldecode( $ruta ), '/' );
}

// ID de la página publicada que lleva el patrón de ese idioma (la busca por el formulario [activam_cita idioma="..."]).
function activam_pagina_idioma( $idioma, $refrescar = false ) {
	static $ids = array();
	if ( $refrescar || ! array_key_exists( $idioma, $ids ) ) {
		global $wpdb;
		$ids[ $idioma ] = (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY ID DESC LIMIT 1",
			'%' . $wpdb->esc_like( 'activam_cita idioma="' . $idioma . '"' ) . '%'
		) );
	}
	return $ids[ $idioma ];
}

// Dirección de la portada de cada idioma (la página de inicio del sitio sale como "/").
function activam_url_idioma( $idioma ) {
	$id = activam_pagina_idioma( $idioma );
	if ( ! $id ) {
		return home_url( 'ca' === $idioma ? '/ca/' : '/' );
	}
	return (int) get_option( 'page_on_front' ) === $id ? home_url( '/' ) : get_permalink( $id );
}

// Idioma de la portada del sitio.
function activam_idioma_portada() {
	$portada = (int) get_option( 'page_on_front' );
	return $portada && false !== strpos( (string) get_post_field( 'post_content', $portada ), 'idioma="ca"' ) ? 'ca' : 'es';
}

// Si la página actual es una página legal: array( idioma, posición ) — 0 aviso, 1 privacidad, 2 cookies.
function activam_legal_actual() {
	if ( ! is_page() ) {
		return null;
	}
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	foreach ( activam_piezas()['legal'] as $idioma => $paginas ) {
		foreach ( $paginas as $i => $legal ) {
			if ( $legal['slug'] === $slug ) {
				return array( $idioma, $i );
			}
		}
	}
	return null;
}

// Dirección de una página legal en un idioma (si no existe en ese idioma, la de castellano).
function activam_url_legal( $i, $idioma ) {
	$legal = activam_piezas()['legal'];
	foreach ( array_unique( array( $idioma, 'es', 'ca' ) ) as $l ) {
		$slug = $legal[ $l ][ $i ]['slug'] ?? '';
		$page = $slug ? get_page_by_path( $slug ) : null;
		if ( $page && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}
	return activam_url_idioma( $idioma );
}

// Idioma de lo que se está viendo: portada catalana (lleva [activam_cita idioma="ca"]), páginas legales
// catalanas y errores 404 de direcciones /ca/...; el resto, castellano.
function activam_idioma() {
	if ( is_404() ) {
		if ( preg_match( '#^(ca|es)(/|$)#', activam_ruta(), $m ) ) {
			return $m[1];
		}
		return activam_idioma_portada();
	}
	if ( is_page() ) {
		$legal = activam_legal_actual();
		if ( $legal ) {
			return $legal[0];
		}
		if ( false !== strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), 'idioma="ca"' ) ) {
			return 'ca';
		}
	}
	return 'es';
}

add_filter( 'language_attributes', function ( $output ) {
	if ( 'ca' === activam_idioma() ) {
		return preg_replace( '/lang="[^"]*"/', 'lang="ca"', $output );
	}
	return $output;
} );

/* ------------------------------------------------------------------ enlaces */

// Botones ES / CA: llevan a la otra portada o, en una página legal, a la misma página en el otro idioma.
add_filter( 'render_block_core/paragraph', function ( $html, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'langs' ) ) {
		return $html;
	}
	$legal = activam_legal_actual();
	$url   = function ( $l ) use ( $legal ) {
		return esc_url( $legal ? activam_url_legal( $legal[1], $l ) : activam_url_idioma( $l ) );
	};
	return strtr( $html, array( 'href="/ca/"' => 'href="' . $url( 'ca' ) . '"', 'href="/"' => 'href="' . $url( 'es' ) . '"' ) );
}, 10, 2 );

// Enlaces legales del pie: a la página real del idioma que se está viendo, más "Configurar cookies" (CookieYes).
add_filter( 'render_block_core/paragraph', function ( $html ) {
	$legal = activam_piezas()['legal'];
	if ( false === strpos( $html, 'href="/' . $legal['es'][0]['slug'] . '/"' ) && false === strpos( $html, 'href="/' . $legal['ca'][0]['slug'] . '/"' ) ) {
		return $html;
	}
	$idioma = activam_idioma();
	$cambio = array();
	foreach ( $legal as $paginas ) {
		foreach ( $paginas as $i => $p ) {
			$cambio[ 'href="/' . $p['slug'] . '/"' ] = 'href="' . esc_url( activam_url_legal( $i, $idioma ) ) . '"';
		}
	}
	$html = strtr( $html, $cambio );
	if ( false === strpos( $html, 'cky-banner-element' ) ) {
		$texto = 'ca' === $idioma ? 'Configurar galetes' : 'Configurar cookies';
		$html  = preg_replace( '#</p>(\s*)$#', ' · <a href="#" class="cky-banner-element">' . $texto . '</a></p>$1', $html, 1 );
	}
	return $html;
} );

// Cabecera, pie y contenido del 404 (partes de plantilla): versión catalana cuando toca.
add_filter( 'render_block_data', function ( $block ) {
	if ( 'core/template-part' === ( $block['blockName'] ?? '' )
		&& in_array( $block['attrs']['slug'] ?? '', array( 'cabecera', 'pie', 'error-404' ), true )
		&& 'ca' === activam_idioma() ) {
		$block['attrs']['slug'] .= '-ca';
	}
	return $block;
} );

// En las partes de plantilla, "/" y "/ca/" (con o sin #ancla) apuntan a la portada real de cada idioma.
add_filter( 'render_block_core/template-part', function ( $html ) {
	$es = esc_url( activam_url_idioma( 'es' ) );
	$ca = esc_url( activam_url_idioma( 'ca' ) );
	return strtr( $html, array(
		'href="/ca/#' => 'href="' . $ca . '#',
		'href="/ca/"' => 'href="' . $ca . '"',
		'href="/#'    => 'href="' . $es . '#',
		'href="/"'    => 'href="' . $es . '"',
		// Las imágenes de las partes apuntan a la carpeta del tema aunque se renombre o WordPress esté en una subcarpeta.
		'src="/wp-content/themes/activam/assets/img/' => 'src="' . esc_url( get_theme_file_uri( 'assets/img/' ) ),
	) );
} );

/* ------------------------------------------------------------------ web antigua y 404 */

// Direcciones de la web antigua (/contacto/, /ca/contacte/, /nosotros/...): redirección 301 a su apartado.
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$partes  = explode( '/', strtolower( activam_ruta() ) );
	$prefijo = in_array( $partes[0], array( 'es', 'ca' ), true ) ? $partes[0] : '';
	$slug    = end( $partes );
	if ( '' === $slug || $slug === $prefijo ) {
		return;
	}
	$r       = activam_piezas()['redir'];
	$destino = '';
	foreach ( 'ca' === $prefijo ? array( 'ca', 'es' ) : array( 'es', 'ca' ) as $l ) {
		if ( isset( $r['legal'][ $l ][ $slug ] ) ) {
			$destino = activam_url_legal( (int) $r['legal'][ $l ][ $slug ], $l );
			break;
		}
		if ( isset( $r['ancla'][ $l ][ $slug ] ) ) {
			$ancla   = $r['ancla'][ $l ][ $slug ];
			$destino = activam_url_idioma( $l ) . ( $ancla ? '#' . $ancla : '' );
			break;
		}
	}
	if ( $destino ) {
		wp_safe_redirect( $destino, 301, "Activa'M" );
		exit;
	}
}, 5 );

/* ------------------------------------------------------------------ datos legales */

// Ajustes > Generales: razón social y NIF; sustituyen al texto entre corchetes de las páginas legales.
add_action( 'admin_init', function () {
	$campos = array(
		'activam_titular' => "Titular de la web (Activa'M)",
		'activam_nif'     => 'NIF / CIF del titular',
	);
	foreach ( $campos as $opcion => $etiqueta ) {
		register_setting( 'general', $opcion, array( 'type' => 'string', 'sanitize_callback' => 'sanitize_text_field', 'default' => '' ) );
		add_settings_field( $opcion, $etiqueta, function () use ( $opcion ) {
			printf( '<input type="text" class="regular-text" name="%1$s" id="%1$s" value="%2$s">', esc_attr( $opcion ), esc_attr( get_option( $opcion, '' ) ) );
			if ( 'activam_titular' === $opcion ) {
				echo '<p class="description">Razón social o nombre y apellidos. Sale en el aviso legal y la política de privacidad (castellano y catalán).</p>';
			}
		}, 'general', 'default', array( 'label_for' => $opcion ) );
	}
} );

add_filter( 'the_content', function ( $html ) {
	$titular = trim( (string) get_option( 'activam_titular', '' ) );
	$nif     = trim( (string) get_option( 'activam_nif', '' ) );
	if ( $titular ) {
		$html = str_replace( array_values( activam_piezas()['titular'] ), esc_html( $titular ), $html );
	}
	if ( $nif ) {
		$html = str_replace( '[NIF/CIF]', esc_html( $nif ), $html );
	}
	return $html;
}, 5 );

/* ------------------------------------------------------------------ puesta en marcha */

/*
 * Una vez por versión del tema, al entrar en el escritorio:
 * - Página en castellano y en catalán con su diseño si no existen (reutiliza la portada y la página "ca"
 *   antiguas; lo que tenían queda en Revisiones).
 * - Portada: si la página de inicio no es ninguna de las dos, pone la de castellano. Si ya es una de ellas, no la toca.
 * - Aplica a las dos páginas los cambios de texto de esta versión, solo donde el texto sigue igual que lo dejó el tema.
 * - Crea las páginas legales que falten (castellano y catalán) y actualiza las que siguen tal como las creó el tema.
 */
add_action( 'admin_init', function () {
	$version = wp_get_theme()->get( 'Version' );
	if ( get_option( 'activam_setup' ) === $version || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	update_option( 'activam_setup', $version );
	$registro = WP_Block_Patterns_Registry::get_instance();
	$piezas   = activam_piezas();

	foreach ( array( 'es', 'ca' ) as $idioma ) {
		if ( activam_pagina_idioma( $idioma, true ) ) {
			continue;
		}
		$patron = $registro->get_registered( 'activam/inicio-' . $idioma );
		if ( ! $patron ) {
			continue;
		}
		$destino = 0;
		if ( 'es' === $idioma ) {
			$portada = (int) get_option( 'page_on_front' );
			if ( 'page' === get_option( 'show_on_front' ) && $portada && false === strpos( (string) get_post_field( 'post_content', $portada ), 'activam_cita' ) ) {
				$destino = $portada;
			}
		} else {
			$antigua = get_page_by_path( 'ca' );
			if ( $antigua && false === strpos( $antigua->post_content, 'activam_cita' ) ) {
				$destino = $antigua->ID;
			}
		}
		if ( $destino ) {
			wp_update_post( wp_slash( array( 'ID' => $destino, 'post_content' => $patron['content'], 'post_status' => 'publish', 'page_template' => '' ) ) );
		} else {
			wp_insert_post( wp_slash( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'es' === $idioma ? 'Inicio' : 'Inici',
				'post_name'    => 'es' === $idioma ? 'inicio' : 'ca',
				'post_content' => $patron['content'],
			) ) );
		}
	}

	$ids     = array( 'es' => activam_pagina_idioma( 'es', true ), 'ca' => activam_pagina_idioma( 'ca', true ) );
	$portada = (int) get_option( 'page_on_front' );
	if ( $ids['es'] && ( 'page' !== get_option( 'show_on_front' ) || ! in_array( $portada, array_values( $ids ), true ) ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['es'] );
	}

	foreach ( $ids as $idioma => $id ) {
		if ( ! $id ) {
			continue;
		}
		$antes   = (string) get_post_field( 'post_content', $id );
		$despues = $antes;
		foreach ( $piezas['migrar'][ $idioma ] as $par ) {
			$despues = str_replace( $par[0], $par[1], $despues );
		}
		if ( $despues !== $antes ) {
			wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $despues ) ) );
		}
	}

	foreach ( $piezas['legal'] as $idioma => $paginas ) {
		foreach ( $paginas as $legal ) {
			$pagina = get_page_by_path( $legal['slug'] );
			if ( ! $pagina ) {
				wp_insert_post( wp_slash( array(
					'post_type'     => 'page',
					'post_status'   => 'publish',
					'post_title'    => $legal['title'],
					'post_name'     => $legal['slug'],
					'post_content'  => $legal['content'],
					'page_template' => 'legal',
				) ) );
				continue;
			}
			$actual = trim( $pagina->post_content );
			$v11    = $piezas['legal_v11'][ $legal['slug'] ] ?? '';
			if ( ( $v11 && md5( $actual ) === $v11 ) || ( 'cookies' === $legal['slug'] && false !== strpos( $actual, $piezas['legal_v11_marca'] ) ) ) {
				wp_update_post( wp_slash( array( 'ID' => $pagina->ID, 'post_content' => $legal['content'] ) ) );
			}
		}
	}
} );

/* ------------------------------------------------------------------ piezas que pinta el tema */

// [activam_cita idioma="es"]: formulario que prepara el mensaje de WhatsApp.
add_shortcode( 'activam_cita', function ( $atts ) {
	$atts = shortcode_atts( array( 'idioma' => '' ), $atts );
	return activam_pieza( 'form', $atts['idioma'] );
} );

// [activam_instagram feed="..."]: feed de Instagram de Behold (el feed-id sale del panel de Behold).
add_shortcode( 'activam_instagram', function ( $atts ) {
	$atts = shortcode_atts( array( 'feed' => '' ), $atts );
	if ( ! $atts['feed'] ) {
		return '';
	}
	add_action( 'wp_footer', function () {
		echo '<script type="module" src="https://w.behold.so/widget.js"></script>' . "\n";
	} );
	return '<div class="insta-full"><div class="insta-widget" id="instagram-feed"><behold-widget feed-id="' . esc_attr( $atts['feed'] ) . '"></behold-widget></div></div>';
} );

// Botón flotante de WhatsApp en todas las páginas.
add_action( 'wp_footer', function () {
	echo activam_pieza( 'float' ) . "\n";
} );

// Datos estructurados para Google (centro, servicios y preguntas frecuentes) en las dos portadas.
add_action( 'wp_head', function () {
	$id = get_queried_object_id();
	if ( is_front_page() || ( is_page() && $id && in_array( $id, array( activam_pagina_idioma( 'es' ), activam_pagina_idioma( 'ca' ) ), true ) ) ) {
		echo '<script type="application/ld+json">' . activam_pieza( 'jsonld' ) . "</script>\n";
	}
} );
