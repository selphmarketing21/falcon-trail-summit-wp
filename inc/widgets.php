<?php
/**
 * Footer widget areas.
 *
 * Row 1 (first footer row): two editable columns. The right column can hold
 * any widget, including a form plugin embed — no hard-coded form markup here.
 * Row 2: left widget | footer menu links | right widget.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register footer sidebars.
 */
function falcon_trail_widgets_init() {

	$sidebars = array(
		'footer_row1_left'  => array(
			'name'        => __( 'Footer — Row 1, Left', 'falcon-trail' ),
			'description' => __( 'Left column of the first footer row (address, brokerage info, text).', 'falcon-trail' ),
		),
		'footer_row1_right' => array(
			'name'        => __( 'Footer — Row 1, Right', 'falcon-trail' ),
			'description' => __( 'Right column of the first footer row. Intended for a form widget or plugin embed; nothing is hard-coded here.', 'falcon-trail' ),
		),
		'footer_row2_left'  => array(
			'name'        => __( 'Footer — Row 2, Left', 'falcon-trail' ),
			'description' => __( 'Widget placed to the left of the footer menu links.', 'falcon-trail' ),
		),
		'footer_row2_right' => array(
			'name'        => __( 'Footer — Row 2, Right', 'falcon-trail' ),
			'description' => __( 'Widget placed to the right of the footer menu links.', 'falcon-trail' ),
		),
	);

	foreach ( $sidebars as $id => $args ) {
		register_sidebar( array(
			'name'          => $args['name'],
			'id'            => $id,
			'description'   => $args['description'],
			'before_widget' => '<div class="widget %2$s" id="%1$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		) );
	}
}
add_action( 'widgets_init', 'falcon_trail_widgets_init' );
