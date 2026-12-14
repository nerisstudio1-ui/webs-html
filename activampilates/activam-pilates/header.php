<?php
/**
 * Cabecera del sitio.
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Saltar al contenido', 'activam' ); ?></a>
<?php if ( ! activam_elementor_location( 'header' ) ) : ?>
<header class="site-header" id="site-header">
	<div class="site-header__inner">
		<?php activam_logo(); ?>
		<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Menú principal', 'activam' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav__menu',
					'fallback_cb'    => 'activam_menu_fallback',
					'depth'          => 2,
				)
			);
			$cta_text = activam_mod( 'activam_header_cta_text' );
			$cta_url  = activam_mod( 'activam_header_cta_url' );
			if ( $cta_text && $cta_url ) :
				?>
				<a class="activam-btn site-nav__cta" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_text ); ?></a>
			<?php endif; ?>
		</nav>
		<button class="site-header__toggle" type="button" aria-controls="site-nav" aria-expanded="false">
			<span class="screen-reader-text"><?php esc_html_e( 'Abrir menú', 'activam' ); ?></span>
			<span class="site-header__bars" aria-hidden="true"></span>
		</button>
	</div>
</header>
<?php endif; ?>
<main id="content" class="site-main">
