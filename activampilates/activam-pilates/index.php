<?php
/**
 * Plantilla general (blog, archivos, búsquedas).
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="activam-container activam-page">
	<?php if ( is_home() && ! is_front_page() ) : ?>
		<h1 class="activam-page__title"><?php single_post_title(); ?></h1>
	<?php elseif ( is_archive() ) : ?>
		<h1 class="activam-page__title"><?php the_archive_title(); ?></h1>
	<?php elseif ( is_search() ) : ?>
		<h1 class="activam-page__title"><?php printf( esc_html__( 'Resultados para: %s', 'activam' ), esc_html( get_search_query() ) ); ?></h1>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="activam-posts">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'activam-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>" class="activam-card__img"><?php the_post_thumbnail( 'medium_large' ); ?></a>
					<?php endif; ?>
					<div class="activam-card__body">
						<h2 class="activam-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No hay contenido todavía.', 'activam' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
