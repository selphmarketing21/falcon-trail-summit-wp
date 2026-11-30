<?php
/**
 * Header template.
 *
 * Primary menu (Appearance → Menus → Primary) + Customizer-controlled CTA.
 * Mobile: hamburger button toggles the navigation panel.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'falcon-trail' ); ?></a>

<header class="site-header">
	<div class="container site-header__inner">

		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>
		</div>

		<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="<?php esc_attr_e( 'Open menu', 'falcon-trail' ); ?>">
			<span class="menu-toggle__bar"></span>
			<span class="menu-toggle__bar"></span>
			<span class="menu-toggle__bar"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'falcon-trail' ); ?></span>
		</button>

		<nav id="site-navigation" class="site-navigation primary-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'falcon-trail' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_id'        => 'primary-menu',
				'menu_class'     => 'primary-menu',
				'fallback_cb'    => 'falcon_trail_fallback_menu',
				'depth'          => 1,
			) );
			?>
			<div class="header-cta">
				<?php falcon_trail_cta_link(); ?>
			</div>
		</nav>

	</div>
</header>