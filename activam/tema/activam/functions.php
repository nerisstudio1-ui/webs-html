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
	if ( 'ca' !== $idioma ) {
		return home_url( '/' );
	}
	static $url = null;
	if ( null === $url ) {
		global $wpdb;
		$id  = $wpdb->get_var( $wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND post_content LIKE %s ORDER BY ID DESC LIMIT 1",
			'%' . $wpdb->esc_like( 'activam_cita idioma="ca"' ) . '%'
		) );
		$url = $id ? get_permalink( $id ) : home_url( '/ca/' );
	}
	return $url;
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
