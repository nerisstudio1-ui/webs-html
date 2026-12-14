<?php
/**
 * Páginas y entradas. Si la página está hecha con Elementor, se muestra a ancho completo.
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();

	$is_elementor = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor();

	if ( $is_elementor ) :
		the_content();
	else :
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'activam-container activam-page' ); ?>>
			<h1 class="activam-page__title"><?php the_title(); ?></h1>
			<?php if ( is_singular( 'post' ) && has_post_thumbnail() ) : ?>
				<div class="activam-page__thumb"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="activam-page__content entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="activam-container">';
			comments_template();
			echo '</div>';
		}
	endif;
endwhile;

get_footer();
