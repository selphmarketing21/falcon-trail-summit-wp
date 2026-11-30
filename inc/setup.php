<?php
/**
 * Theme setup: supports, menus, content width, Elementor compatibility.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and nav menus.
 */
function falcon_trail_setup() {

	load_theme_textdomain( 'falcon-trail', FALCON_TRAIL_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );

	// Elementor compatibility: let Elementor render its own canvas; the theme
	// provides the surrounding header/footer and the global design tokens.
	add_theme_support( 'elementor' );
	add_theme_support( 'elementor-pro' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu (header)', 'falcon-trail' ),
		'footer'  => __( 'Footer Menu (row 2, center)', 'falcon-trail' ),
	) );
}
add_action( 'after_setup_theme', 'falcon_trail_setup' );

/**
 * Content width (px) — used by the editor and Embeds; matches the 1120px container.
 */
function falcon_trail_content_width() {
	$GLOBALS['content_width'] = 1120;
}
add_action( 'after_setup_theme', 'falcon_trail_content_width', 0 );

/**
 * Fallback menu when no Primary menu is assigned: list top-level pages.
 */
function falcon_trail_fallback_menu() {
	wp_page_menu( array(
		'container'  => 'ul',
		'menu_class' => 'primary-menu',
		'echo'       => true,
		'depth'      => 1,
	) );
}
