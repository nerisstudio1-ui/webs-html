<?php
/**
 * Opciones del tema en Apariencia → Personalizar.
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;

/**
 * Valores por defecto de todas las opciones.
 */
function activam_defaults() {
	return array(
		'activam_header_transparent' => true,
		'activam_header_sticky'      => true,
		'activam_header_bg'          => '#C1A78C',
		'activam_header_text'        => '#FFFFFF',
		'activam_header_cta_text'    => '',
		'activam_header_cta_url'     => '',
		'activam_color_accent'       => '#C1A78C',
		'activam_color_dark'         => '#27282C',
		'activam_color_text'         => '#232323',
		'activam_color_bg'           => '#F3F3F3',
		'activam_footer_bg'          => '#C1A78C',
		'activam_footer_text'        => '#232323',
		'activam_footer_logo'        => '',
		'activam_footer_tagline'     => 'Pilates Reformer, Pilates MAT, Tonificación y Fuerza en grupos reducidos en Sant Andreu, Barcelona.',
		'activam_footer_cta_text'    => 'Reserva tu clase de prueba',
		'activam_footer_cta_url'     => '',
		'activam_nav_title'          => 'Explora',
		'activam_contact_title'      => 'Contacto',
		'activam_address'            => 'Carrer Gran de Sant Andreu, 346. Sant Andreu, Barcelona',
		'activam_phone'              => '+34 611 95 63 53',
		'activam_email'              => 'activamsl@gmail.com',
		'activam_social_title'       => 'Síguenos',
		'activam_facebook'           => 'https://www.facebook.com/profile.php?id=61574647427659',
		'activam_instagram'          => 'https://www.instagram.com/activampilatestraining/',
		'activam_copyright'          => '© {year} Design by Neris Studio',
		'activam_whatsapp_enabled'   => true,
		'activam_whatsapp_number'    => '34611956353',
		'activam_whatsapp_message'   => 'Hola, me gustaría información sobre las clases de Pilates.',
	);
}

/**
 * Lee una opción con su valor por defecto.
 */
function activam_mod( $key ) {
	$defaults = activam_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Sanea casillas.
 */
function activam_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Registra paneles, secciones y controles.
 */
function activam_customize_register( $wp_customize ) {
	$d = activam_defaults();

	$wp_customize->add_panel(
		'activam_panel',
		array(
			'title'    => __( "Tema Activa'M", 'activam' ),
			'priority' => 30,
		)
	);

	// --- Cabecera.
	$wp_customize->add_section( 'activam_header', array( 'title' => __( 'Cabecera', 'activam' ), 'panel' => 'activam_panel' ) );

	$checks = array(
		'activam_header_transparent' => __( 'Cabecera transparente sobre el vídeo de portada', 'activam' ),
		'activam_header_sticky'      => __( 'Cabecera fija al hacer scroll', 'activam' ),
	);
	foreach ( $checks as $id => $label ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'activam_sanitize_checkbox' ) );
		$wp_customize->add_control( $id, array( 'label' => $label, 'section' => 'activam_header', 'type' => 'checkbox' ) );
	}

	$wp_customize->add_setting( 'activam_header_cta_text', array( 'default' => $d['activam_header_cta_text'], 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'refresh' ) );
	$wp_customize->add_control( 'activam_header_cta_text', array( 'label' => __( 'Botón de la cabecera (texto, vacío = sin botón)', 'activam' ), 'section' => 'activam_header', 'type' => 'text' ) );
	$wp_customize->add_setting( 'activam_header_cta_url', array( 'default' => $d['activam_header_cta_url'], 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'activam_header_cta_url', array( 'label' => __( 'Botón de la cabecera (enlace)', 'activam' ), 'section' => 'activam_header', 'type' => 'url' ) );

	// --- Colores.
	$colors = array(
		'activam_color_accent' => array( __( 'Color de acento (botones, detalles)', 'activam' ), 'colors' ),
		'activam_color_dark'   => array( __( 'Color de títulos', 'activam' ), 'colors' ),
		'activam_color_text'   => array( __( 'Color del texto', 'activam' ), 'colors' ),
		'activam_color_bg'     => array( __( 'Fondo de la web', 'activam' ), 'colors' ),
		'activam_header_bg'    => array( __( 'Fondo de la cabecera (páginas interiores)', 'activam' ), 'activam_header' ),
		'activam_header_text'  => array( __( 'Color del menú', 'activam' ), 'activam_header' ),
		'activam_footer_bg'    => array( __( 'Fondo del pie de página', 'activam' ), 'activam_footer' ),
		'activam_footer_text'  => array( __( 'Texto del pie de página', 'activam' ), 'activam_footer' ),
	);

	$wp_customize->add_section( 'activam_footer', array( 'title' => __( 'Pie de página y contacto', 'activam' ), 'panel' => 'activam_panel' ) );

	foreach ( $colors as $id => $conf ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => 'sanitize_hex_color' ) );
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array( 'label' => $conf[0], 'section' => $conf[1] ) ) );
	}

	// --- Pie: logo y datos de contacto.
	$wp_customize->add_setting( 'activam_footer_logo', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		new WP_Customize_Media_Control(
			$wp_customize,
			'activam_footer_logo',
			array(
				'label'     => __( 'Logo del pie (vacío = el mismo que la cabecera)', 'activam' ),
				'section'   => 'activam_footer',
				'mime_type' => 'image',
			)
		)
	);

	$texts = array(
		'activam_footer_tagline'  => array( __( 'Frase bajo el logo', 'activam' ), 'textarea', 'sanitize_textarea_field' ),
		'activam_footer_cta_text' => array( __( 'Botón del pie (texto, vacío = sin botón)', 'activam' ), 'text', 'sanitize_text_field' ),
		'activam_footer_cta_url'  => array( __( 'Botón del pie (enlace, vacío = página Contacto)', 'activam' ), 'url', 'esc_url_raw' ),
		'activam_nav_title'       => array( __( 'Título de la columna de menú', 'activam' ), 'text', 'sanitize_text_field' ),
		'activam_contact_title' => array( __( 'Título de contacto', 'activam' ), 'text', 'sanitize_text_field' ),
		'activam_address'       => array( __( 'Dirección', 'activam' ), 'textarea', 'sanitize_textarea_field' ),
		'activam_phone'         => array( __( 'Teléfono', 'activam' ), 'text', 'sanitize_text_field' ),
		'activam_email'         => array( __( 'Email', 'activam' ), 'text', 'sanitize_email' ),
		'activam_social_title'  => array( __( 'Título de redes sociales', 'activam' ), 'text', 'sanitize_text_field' ),
		'activam_facebook'      => array( __( 'Facebook (URL)', 'activam' ), 'url', 'esc_url_raw' ),
		'activam_instagram'     => array( __( 'Instagram (URL)', 'activam' ), 'url', 'esc_url_raw' ),
		'activam_copyright'     => array( __( 'Copyright ({year} = año actual)', 'activam' ), 'text', 'wp_kses_post' ),
	);
	foreach ( $texts as $id => $conf ) {
		$wp_customize->add_setting( $id, array( 'default' => $d[ $id ], 'sanitize_callback' => $conf[2] ) );
		$wp_customize->add_control( $id, array( 'label' => $conf[0], 'section' => 'activam_footer', 'type' => $conf[1] ) );
	}

	// --- WhatsApp.
	$wp_customize->add_section( 'activam_whatsapp', array( 'title' => __( 'Botón de WhatsApp', 'activam' ), 'panel' => 'activam_panel' ) );
	$wp_customize->add_setting( 'activam_whatsapp_enabled', array( 'default' => $d['activam_whatsapp_enabled'], 'sanitize_callback' => 'activam_sanitize_checkbox' ) );
	$wp_customize->add_control( 'activam_whatsapp_enabled', array( 'label' => __( 'Mostrar botón flotante de WhatsApp', 'activam' ), 'section' => 'activam_whatsapp', 'type' => 'checkbox' ) );
	$wp_customize->add_setting( 'activam_whatsapp_number', array( 'default' => $d['activam_whatsapp_number'], 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'activam_whatsapp_number', array( 'label' => __( 'Número (con prefijo, sin + ni espacios)', 'activam' ), 'section' => 'activam_whatsapp', 'type' => 'text' ) );
	$wp_customize->add_setting( 'activam_whatsapp_message', array( 'default' => $d['activam_whatsapp_message'], 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'activam_whatsapp_message', array( 'label' => __( 'Mensaje inicial', 'activam' ), 'section' => 'activam_whatsapp', 'type' => 'text' ) );
}
add_action( 'customize_register', 'activam_customize_register' );

/**
 * CSS con las variables de color elegidas.
 */
function activam_customizer_css() {
	$vars = array(
		'--activam-accent'      => activam_mod( 'activam_color_accent' ),
		'--activam-dark'        => activam_mod( 'activam_color_dark' ),
		'--activam-text'        => activam_mod( 'activam_color_text' ),
		'--activam-bg'          => activam_mod( 'activam_color_bg' ),
		'--activam-header-bg'   => activam_mod( 'activam_header_bg' ),
		'--activam-header-text' => activam_mod( 'activam_header_text' ),
		'--activam-footer-bg'   => activam_mod( 'activam_footer_bg' ),
		'--activam-footer-text' => activam_mod( 'activam_footer_text' ),
	);
	$css = ':root{';
	foreach ( $vars as $name => $value ) {
		$value = sanitize_hex_color( $value );
		if ( $value ) {
			$css .= $name . ':' . $value . ';';
		}
	}
	return $css . '}';
}
