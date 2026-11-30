<?php
/**
 * Footer template.
 *
 * Row 1: two editable widget columns (left = text/info; right = form-capable).
 * Row 2: left widget | footer menu links | right widget.
 * No hard-coded form markup — use a form widget/plugin in Row 1 Right if needed.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer" role="contentinfo">
	<div class="container">

		<?php if ( is_active_sidebar( 'footer_row1_left' ) || is_active_sidebar( 'footer_row1_right' ) ) : ?>
			<div class="footer-row footer-row--primary">
				<div class="footer-col footer-col--left">
					<?php dynamic_sidebar( 'footer_row1_left' ); ?>
				</div>
				<div class="footer-col footer-col--right">
					<?php dynamic_sidebar( 'footer_row1_right' ); ?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( is_active_sidebar( 'footer_row2_left' ) || has_nav_menu( 'footer' ) || is_active_sidebar( 'footer_row2_right' ) ) : ?>
			<div class="footer-row footer-row--secondary">
				<div class="footer-widget footer-widget--left">
					<?php dynamic_sidebar( 'footer_row2_left' ); ?>
				</div>

				<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer menu', 'falcon-trail' ); ?>">
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu( array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_id'        => 'footer-menu',
							'menu_class'     => 'footer-menu',
							'depth'          => 1,
							'fallback_cb'    => false,
						) );
					}
					?>
				</nav>

				<div class="footer-widget footer-widget--right">
					<?php dynamic_sidebar( 'footer_row2_right' ); ?>
				</div>
			</div>
		<?php endif; ?>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
