<?php
/**
 * Activa'M Pilates — funciones del tema.
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;

define( 'ACTIVAM_VERSION', '1.2.0' );
define( 'ACTIVAM_DIR', get_template_directory() );
define( 'ACTIVAM_URI', get_template_directory_uri() );

require_once ACTIVAM_DIR . '/inc/customizer.php';
require_once ACTIVAM_DIR . '/inc/template-tags.php';
require_once ACTIVAM_DIR . '/inc/importer.php';
require_once ACTIVAM_DIR . '/inc/instagram.php';

/**
 * Configuración básica del tema.
 */
function activam_setup() {
	load_theme_textdomain( 'activam', ACTIVAM_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 450,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Compatibilidad con Elementor y con "Elementor Header & Footer Builder".
	add_theme_support( 'elementor' );
	add_theme_support( 'header-footer-elementor' );

	// Editor de bloques: mismas tipografías y estilos que la web.
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_editor_style( array( activam_fonts_url(), 'assets/css/blocks.css', 'assets/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Menú principal', 'activam' ),
			'legal'   => __( 'Menú legal (pie)', 'activam' ),
		)
	);
}
add_action( 'after_setup_theme', 'activam_setup' );

/**
 * Ancho de contenido por defecto (lo usa Elementor como referencia).
 */
function activam_content_width() {
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'activam_content_width', 0 );

/**
 * URL de Google Fonts con las tipografías de la marca.
 */
function activam_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600&family=Gayathri:wght@400;700&family=Gilda+Display&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap';
}

/**
 * Estilos y scripts.
 */
function activam_scripts() {
	wp_enqueue_style( 'activam-fonts', activam_fonts_url(), array(), null );
	wp_enqueue_style( 'activam-theme', ACTIVAM_URI . '/assets/css/theme.css', array( 'activam-fonts' ), ACTIVAM_VERSION );
	wp_add_inline_style( 'activam-theme', activam_customizer_css() );
	wp_enqueue_style( 'activam-blocks', ACTIVAM_URI . '/assets/css/blocks.css', array( 'activam-theme' ), ACTIVAM_VERSION );
	wp_enqueue_script( 'activam-theme', ACTIVAM_URI . '/assets/js/theme.js', array(), ACTIVAM_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'activam_scripts' );

/**
 * Mismas tipografías dentro del editor de Elementor.
 */
function activam_elementor_editor_styles() {
	wp_enqueue_style( 'activam-fonts', activam_fonts_url(), array(), null );
}
add_action( 'elementor/editor/after_enqueue_styles', 'activam_elementor_editor_styles' );
add_action( 'elementor/preview/enqueue_styles', 'activam_elementor_editor_styles' );

/**
 * Preconexión a Google Fonts.
 */
function activam_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'activam_resource_hints', 10, 2 );

/**
 * Clases del body: cabecera transparente en la portada.
 */
function activam_body_classes( $classes ) {
	if ( is_front_page() && get_theme_mod( 'activam_header_transparent', true ) ) {
		$classes[] = 'activam-header-transparent';
	}
	if ( get_theme_mod( 'activam_header_sticky', true ) ) {
		$classes[] = 'activam-header-sticky';
	}
	return $classes;
}
add_filter( 'body_class', 'activam_body_classes' );

/**
 * Ubicaciones para Elementor Pro (Theme Builder): si se crea una cabecera
 * o pie con Elementor Pro, sustituye a los del tema.
 */
function activam_register_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'activam_register_elementor_locations' );

/**
 * Menú de reserva si todavía no hay menú asignado.
 */
function activam_menu_fallback( $args ) {
	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'parent'      => 0,
			'number'      => 6,
			'exclude'     => (int) get_option( 'page_on_front' ),
		)
	);
	echo '<ul class="' . esc_attr( $args['menu_class'] ) . '">';
	foreach ( $pages as $page ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( get_permalink( $page ) ), esc_html( get_the_title( $page ) ) );
	}
	echo '</ul>';
}

/**
 * Favicon por defecto si no se ha subido un "Icono del sitio".
 */
function activam_default_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%s" />' . "\n", esc_url( ACTIVAM_URI . '/assets/img/favicon.jpg' ) );
}
add_action( 'wp_head', 'activam_default_favicon' );
