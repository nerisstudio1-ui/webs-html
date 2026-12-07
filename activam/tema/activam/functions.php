<?php
/**
 * Tema Activa'M: estilos, script del formulario de cita y estilos de botón.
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

// Enlaces del pie a las páginas legales: siempre a la página real aunque cambie su dirección.
add_filter( 'render_block_core/paragraph', function ( $html ) {
	if ( false === strpos( $html, 'href="/aviso-legal/"' ) ) {
		return $html;
	}
	foreach ( array( 'aviso-legal', 'privacidad', 'cookies' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$html = str_replace( 'href="/' . $slug . '/"', 'href="' . esc_url( get_permalink( $page ) ) . '"', $html );
		}
	}
	return $html;
} );

/*
 * Puesta en marcha automática (una vez por versión del tema, al entrar en el escritorio):
 * - Página en castellano y en catalán con su diseño (reutiliza la portada y la página "ca" existentes;
 *   lo que tenían queda guardado en Revisiones).
 * - La página en castellano como portada del sitio.
 * - Páginas Aviso legal, Privacidad y Cookies si no existen.
 */
add_action( 'admin_init', function () {
	$version = wp_get_theme()->get( 'Version' );
	if ( get_option( 'activam_setup' ) === $version || ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	update_option( 'activam_setup', $version );
	$registro = WP_Block_Patterns_Registry::get_instance();

	foreach ( array( 'es', 'ca' ) as $idioma ) {
		if ( activam_pagina_idioma( $idioma ) ) {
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
			wp_update_post( array( 'ID' => $destino, 'post_content' => $patron['content'], 'post_status' => 'publish', 'page_template' => '' ) );
		} else {
			wp_insert_post( array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'es' === $idioma ? 'Inicio' : 'Inici',
				'post_name'    => 'es' === $idioma ? 'inicio' : 'ca',
				'post_content' => $patron['content'],
			) );
		}
	}

	$es = activam_pagina_idioma( 'es' );
	if ( ! $es ) {
		global $wpdb;
		$es = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE '%activam_cita idioma=\"es\"%' ORDER BY ID DESC LIMIT 1" );
	}
	if ( $es ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $es );
	}

	$piezas = require get_theme_file_path( 'inc/piezas.php' );
	foreach ( $piezas['legal'] as $legal ) {
		if ( ! get_page_by_path( $legal['slug'] ) ) {
			wp_insert_post( array(
				'post_type'     => 'page',
				'post_status'   => 'publish',
				'post_title'    => $legal['title'],
				'post_name'     => $legal['slug'],
				'post_content'  => $legal['content'],
				'page_template' => 'legal',
			) );
		}
	}
} );

// Idioma de la página actual: la página con slug "ca" (o "inici") es la versión en catalán.
// Idioma de la página actual: es catalán la página que lleva el formulario en catalán
// ([activam_cita idioma="ca"]), tenga el slug que tenga.
function activam_idioma() {
	if ( is_page() ) {
		$contenido = (string) get_post_field( 'post_content', get_queried_object_id() );
		if ( false !== strpos( $contenido, 'idioma="ca"' ) ) {
			return 'ca';
		}
	}
	return 'es';
}

// Dirección de cada versión: castellano = página de inicio; catalán = la página con el patrón en catalán.
function activam_url_idioma( $idioma ) {
	$id = activam_pagina_idioma( $idioma );
	if ( ! $id || (int) get_option( 'page_on_front' ) === $id ) {
		return 'ca' === $idioma && ! $id ? home_url( '/ca/' ) : home_url( '/' );
	}
	return get_permalink( $id );
}

// ID de la página publicada que lleva el patrón de ese idioma (la busca por el formulario [activam_cita idioma="..."]).
function activam_pagina_idioma( $idioma ) {
	static $ids = array();
	if ( ! array_key_exists( $idioma, $ids ) ) {
		global $wpdb;
		$ids[ $idioma ] = (int) $wpdb->get_var( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY ID DESC LIMIT 1",
			'%' . $wpdb->esc_like( 'activam_cita idioma="' . $idioma . '"' ) . '%'
		) );
	}
	return $ids[ $idioma ];
}

// Los enlaces ES / CA de la cabecera apuntan siempre a la página correcta.
add_filter( 'render_block_core/paragraph', function ( $html, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'langs' ) ) {
		return $html;
	}
	$html = str_replace( 'href="/ca/"', 'href="' . esc_url( activam_url_idioma( 'ca' ) ) . '"', $html );
	return str_replace( 'href="/"', 'href="' . esc_url( activam_url_idioma( 'es' ) ) . '"', $html );
}, 10, 2 );

function activam_pieza( $clave, $idioma = '' ) {
	static $piezas = null;
	if ( null === $piezas ) {
		$piezas = require get_theme_file_path( 'inc/piezas.php' );
	}
	$idioma = isset( $piezas[ $idioma ] ) ? $idioma : activam_idioma();
	return $piezas[ $idioma ][ $clave ];
}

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
	if ( is_front_page() || 'ca' === activam_idioma() ) {
		echo '<script type="application/ld+json">' . activam_pieza( 'jsonld' ) . "</script>\n";
	}
} );

// Idioma de la página: la página con la plantilla en catalán (slug "ca") se marca como lang="ca".
add_filter( 'language_attributes', function ( $output ) {
	if ( 'ca' === activam_idioma() ) {
		return preg_replace( '/lang="[^"]*"/', 'lang="ca"', $output );
	}
	return $output;
} );
