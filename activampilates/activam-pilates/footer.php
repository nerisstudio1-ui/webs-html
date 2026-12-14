<?php
/**
 * Pie del sitio.
 *
 * @package Activam
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<?php if ( ! activam_elementor_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="site-footer__brand">
			<?php activam_logo( 'footer' ); ?>
			<?php if ( activam_mod( 'activam_footer_tagline' ) ) : ?>
				<p class="site-footer__tagline"><?php echo esc_html( activam_mod( 'activam_footer_tagline' ) ); ?></p>
			<?php endif; ?>
			<?php
			$footer_cta_url = activam_footer_cta_url();
			if ( activam_mod( 'activam_footer_cta_text' ) && $footer_cta_url ) :
				?>
				<a class="site-footer__cta" href="<?php echo esc_url( $footer_cta_url ); ?>"><?php echo esc_html( activam_mod( 'activam_footer_cta_text' ) ); ?> <span aria-hidden="true">→</span></a>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Menú del pie', 'activam' ); ?>">
				<h4 class="site-footer__title"><?php echo esc_html( activam_mod( 'activam_nav_title' ) ); ?></h4>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'site-footer__menu',
						'depth'          => 1,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div class="site-footer__contact">
			<?php if ( activam_mod( 'activam_contact_title' ) ) : ?>
				<h4 class="site-footer__title"><?php echo esc_html( activam_mod( 'activam_contact_title' ) ); ?></h4>
			<?php endif; ?>
			<ul class="site-footer__list">
				<?php if ( activam_mod( 'activam_address' ) ) : ?>
					<li><?php echo activam_icon( 'pin' ); // phpcs:ignore ?><span><?php echo nl2br( esc_html( activam_mod( 'activam_address' ) ) ); ?></span></li>
				<?php endif; ?>
				<?php if ( activam_mod( 'activam_phone' ) ) : ?>
					<li><?php echo activam_icon( 'phone' ); // phpcs:ignore ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', activam_mod( 'activam_phone' ) ) ); ?>"><?php echo esc_html( activam_mod( 'activam_phone' ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( activam_mod( 'activam_email' ) ) : ?>
					<li><?php echo activam_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( activam_mod( 'activam_email' ) ) ); ?>"><?php echo esc_html( antispambot( activam_mod( 'activam_email' ) ) ); ?></a></li>
				<?php endif; ?>
			</ul>
		</div>

		<div class="site-footer__social">
			<?php if ( activam_mod( 'activam_social_title' ) ) : ?>
				<h4 class="site-footer__title"><?php echo esc_html( activam_mod( 'activam_social_title' ) ); ?></h4>
			<?php endif; ?>
			<div class="social-links">
				<?php foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook' ) as $network => $label ) : ?>
					<?php if ( activam_mod( 'activam_' . $network ) ) : ?>
						<a href="<?php echo esc_url( activam_mod( 'activam_' . $network ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $label ); ?>"><?php echo activam_icon( $network ); // phpcs:ignore ?></a>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php
			$handle = activam_instagram_handle();
			if ( $handle ) :
				?>
				<a class="site-footer__handle" href="<?php echo esc_url( activam_mod( 'activam_instagram' ) ); ?>" target="_blank" rel="noopener">@<?php echo esc_html( $handle ); ?></a>
			<?php endif; ?>
		</div>
	</div>

	<div class="site-footer__bottom-wrap">
		<div class="site-footer__bottom">
			<p class="site-footer__copy"><?php echo wp_kses_post( str_replace( '{year}', gmdate( 'Y' ), activam_mod( 'activam_copyright' ) ) ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location'  => 'legal',
					'container'       => 'nav',
					'container_class' => 'site-footer__legal',
					'menu_class'      => 'legal-menu',
					'fallback_cb'     => false,
					'depth'           => 1,
				)
			);
			?>
		</div>
	</div>
</footer>
<?php endif; ?>

<?php
if ( activam_mod( 'activam_whatsapp_enabled' ) && activam_mod( 'activam_whatsapp_number' ) ) :
	$wa_url = 'https://wa.me/' . preg_replace( '/\D/', '', activam_mod( 'activam_whatsapp_number' ) );
	if ( activam_mod( 'activam_whatsapp_message' ) ) {
		$wa_url .= '?text=' . rawurlencode( activam_mod( 'activam_whatsapp_message' ) );
	}
	?>
	<a class="activam-whatsapp" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo activam_icon( 'whatsapp' ); // phpcs:ignore ?></a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
