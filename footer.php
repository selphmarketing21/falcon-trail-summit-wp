<?php
/**
 * Footer template (matches the reference design).
 *
 * Row 1: left = brokerage/address line; right = legal links.
 * Below: full-width disclaimer line.
 * All text and links are editable in Appearance → Customize →
 * Falcon Trail Theme → Footer Content. No widget areas are rendered.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_about       = get_theme_mod( 'footer_col1_text', falcon_trail_footer_default( 'col1' ) );
$footer_disclaimer = get_theme_mod( 'footer_disclaimer', falcon_trail_footer_default( 'disclaimer' ) );
?>

<?php get_template_part( 'template-parts/showing-band' ); ?>

<footer class="site-footer" role="contentinfo">
	<div class="container footer-inner">

		<p class="footer-about"><?php echo wp_kses_post( $footer_about ); ?></p>

		<nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer menu', 'falcon-trail' ); ?>">
			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_id'        => 'footer-menu',
					'menu_class'     => 'footer-menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				) );
				?>
			<?php else : ?>
				<ul id="footer-menu" class="footer-menu">
					<?php foreach ( falcon_trail_footer_links() as $link ) : ?>
						<li>
							<a href="<?php echo esc_url( $link['url'] ); ?>">
								<?php echo esc_html( $link['label'] ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</nav>

		<?php if ( '' !== trim( (string) $footer_disclaimer ) ) : ?>
			<p class="footer-disclaimer"><?php echo wp_kses_post( $footer_disclaimer ); ?></p>
		<?php endif; ?>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
