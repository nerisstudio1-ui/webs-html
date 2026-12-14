<?php
/**
 * Template Name: Ancho completo (sin título)
 * Template Post Type: page
 *
 * Plantilla para las páginas hechas con bloques: sin título ni márgenes, las
 * secciones ocupan todo el ancho. Se elige en el editor → Página → Plantilla.
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="activam-blocks entry-content">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</div>
<?php
get_footer();
