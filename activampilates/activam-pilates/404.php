<?php
/**
 * Página no encontrada.
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;
get_header();

if ( ! ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) ) :
	?>
	<div class="activam-container activam-page activam-404">
		<h1 class="activam-page__title"><?php esc_html_e( 'Página no encontrada', 'activam' ); ?></h1>
		<p><?php esc_html_e( 'La página que buscas no existe o se ha movido.', 'activam' ); ?></p>
		<p><a class="activam-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver al inicio', 'activam' ); ?></a></p>
	</div>
	<?php
endif;

get_footer();
