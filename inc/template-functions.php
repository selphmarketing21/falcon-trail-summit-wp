<?php
/**
 * Shared template helpers.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the current post is built with Elementor.
 *
 * @return bool
 */
function falcon_trail_is_elementor() {
	if ( ! did_action( 'wp' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return false;
	}
	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $document && $document->is_built_with_elementor();
}

/**
 * Add a body class when the content area is rendered by Elementor so the
 * theme can drop its fixed container width for a full-width canvas.
 *
 * @param array $classes Body classes.
 * @return array
 */
function falcon_trail_body_classes( $classes ) {
	if ( falcon_trail_is_elementor() ) {
		$classes[] = 'uses-elementor';
	}
	return $classes;
}
add_filter( 'body_class', 'falcon_trail_body_classes' );

/**
 * Hero background image URL (Customizer media attachment ID).
 *
 * @return string
 */
function falcon_trail_hero_image_url() {
	$image_id = (int) get_theme_mod( 'hero_bg_image', 0 );
	if ( ! $image_id ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $image_id, 'full' );
	return $url ? (string) $url : '';
}
