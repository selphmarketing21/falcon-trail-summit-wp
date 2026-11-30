<?php
/**
 * Theme Customizer: header CTA button (enable/disable, label, URL, style)
 * and front-page hero fields.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Registration
 * ---------------------------------------------------------------------- */

/**
 * Add Customizer sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function falcon_trail_customize_register( $wp_customize ) {

	$wp_customize->add_panel( 'falcon_trail_panel', array(
		'title'    => __( 'Falcon Trail Theme', 'falcon-trail' ),
		'priority' => 30,
	) );

	/* ------------------------- Header CTA section ------------------------- */

	$wp_customize->add_section( 'falcon_trail_cta', array(
		'title'    => __( 'Header CTA Button', 'falcon-trail' ),
		'panel'    => 'falcon_trail_panel',
		'priority' => 10,
	) );

	$cta_settings = array(
		'cta_enabled'      => array(
			'default'    => 1,
			'sanitize'   => 'checkbox',
			'transport'  => 'refresh',
			'label'      => __( 'Show header CTA button', 'falcon-trail' ),
			'type'       => 'checkbox',
		),
		'cta_text'         => array(
			'default'    => __( 'Schedule a Showing', 'falcon-trail' ),
			'sanitize'   => 'text',
			'transport'  => 'postMessage',
			'label'      => __( 'Button label', 'falcon-trail' ),
			'type'       => 'text',
		),
		'cta_link_type'    => array(
			'default'    => 'page',
			'sanitize'   => 'link_type',
			'transport'  => 'refresh',
			'label'      => __( 'Link type', 'falcon-trail' ),
			'type'       => 'radio',
			'choices'    => array(
				'page'   => __( 'Select a page', 'falcon-trail' ),
				'custom' => __( 'Custom URL', 'falcon-trail' ),
			),
		),
		'cta_page'         => array(
			'default'    => 0,
			'sanitize'   => 'absint',
			'transport'  => 'refresh',
			'label'      => __( 'Page to link to', 'falcon-trail' ),
			'type'       => 'dropdown-pages',
		),
		'cta_custom_url'   => array(
			'default'    => '',
			'sanitize'   => 'url',
			'transport'  => 'refresh',
			'label'      => __( 'Custom URL', 'falcon-trail' ),
			'type'       => 'url',
			'input_attrs' => array(
				'placeholder' => 'https://example.com/contact/',
			),
		),
		'cta_bg_color'     => array(
			'default'    => '#2F4A3A',
			'sanitize'   => 'color',
			'transport'  => 'postMessage',
			'label'      => __( 'Background color', 'falcon-trail' ),
			'control'    => 'color',
		),
		'cta_text_color'   => array(
			'default'    => '#FFFFFF',
			'sanitize'   => 'color',
			'transport'  => 'postMessage',
			'label'      => __( 'Text color', 'falcon-trail' ),
			'control'    => 'color',
		),
		'cta_font_size'    => array(
			'default'    => 13,
			'sanitize'   => 'absint',
			'transport'  => 'postMessage',
			'label'      => __( 'Font size (px)', 'falcon-trail' ),
			'type'       => 'number',
			'input_attrs' => array( 'min' => 10, 'max' => 24, 'step' => 1 ),
		),
		'cta_font_weight'  => array(
			'default'    => 600,
			'sanitize'   => 'weight',
			'transport'  => 'postMessage',
			'label'      => __( 'Font weight', 'falcon-trail' ),
			'type'       => 'select',
			'choices'    => array(
				'400' => __( 'Regular (400)', 'falcon-trail' ),
				'500' => __( 'Medium (500)', 'falcon-trail' ),
				'600' => __( 'Semi-bold (600)', 'falcon-trail' ),
				'700' => __( 'Bold (700)', 'falcon-trail' ),
			),
		),
		'cta_border_color' => array(
			'default'    => '#2F4A3A',
			'sanitize'   => 'color',
			'transport'  => 'postMessage',
			'label'      => __( 'Border color', 'falcon-trail' ),
			'control'    => 'color',
		),
		'cta_border_width' => array(
			'default'    => 0,
			'sanitize'   => 'absint',
			'transport'  => 'postMessage',
			'label'      => __( 'Border width (px)', 'falcon-trail' ),
			'type'       => 'number',
			'input_attrs' => array( 'min' => 0, 'max' => 8, 'step' => 1 ),
		),
		'cta_border_radius' => array(
			'default'    => 2,
			'sanitize'   => 'absint',
			'transport'  => 'postMessage',
			'label'      => __( 'Border radius (px)', 'falcon-trail' ),
			'type'       => 'number',
			'input_attrs' => array( 'min' => 0, 'max' => 24, 'step' => 1 ),
		),
	);

	foreach ( $cta_settings as $key => $args ) {

		$wp_customize->add_setting( $key, array(
			'default'           => $args['default'],
			'sanitize_callback' => falcon_trail_sanitizer( $args['sanitize'] ),
			'transport'         => $args['transport'],
		) );

		$control_args = array(
			'label'    => $args['label'],
			'section'  => 'falcon_trail_cta',
			'settings' => $key,
			'type'     => isset( $args['type'] ) ? $args['type'] : 'text',
		);
		if ( isset( $args['choices'] ) ) {
			$control_args['choices'] = $args['choices'];
		}
		if ( isset( $args['input_attrs'] ) ) {
			$control_args['input_attrs'] = $args['input_attrs'];
		}

		if ( ! empty( $args['control'] ) && 'color' === $args['control'] ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, $control_args ) );
		} else {
			$wp_customize->add_control( $key, $control_args );
		}
	}

	/* ---------------------------- Hero section ---------------------------- */

	$wp_customize->add_section( 'falcon_trail_hero', array(
		'title'    => __( 'Front Page Hero', 'falcon-trail' ),
		'panel'    => 'falcon_trail_panel',
		'priority' => 20,
	) );

	$hero_settings = array(
		'hero_eyebrow' => array(
			'default'   => __( 'Clayton Mountain · Gordon, Texas', 'falcon-trail' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Eyebrow line above the title', 'falcon-trail' ),
			'type'      => 'text',
		),
		'hero_title'  => array(
			'default'   => __( 'An Hour West. A World Away.', 'falcon-trail' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Hero title', 'falcon-trail' ),
			'type'      => 'text',
		),
		'hero_caption' => array(
			'default'   => '',
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Media note (optional, small badge top-right; leave empty to hide)', 'falcon-trail' ),
			'type'      => 'text',
		),
		'hero_bg_image' => array(
			'default'   => '',
			'sanitize'  => 'absint',
			'transport' => 'refresh',
			'label'     => __( 'Hero background image', 'falcon-trail' ),
			'control'   => 'image',
		),
	);

	foreach ( $hero_settings as $key => $args ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $args['default'],
			'sanitize_callback' => falcon_trail_sanitizer( $args['sanitize'] ),
			'transport'         => $args['transport'],
		) );

		if ( ! empty( $args['control'] ) && 'image' === $args['control'] ) {
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, array(
				'label'    => $args['label'],
				'section'  => 'falcon_trail_hero',
				'settings' => $key,
			) ) );
		} else {
			$wp_customize->add_control( $key, array(
				'label'    => $args['label'],
				'section'  => 'falcon_trail_hero',
				'settings' => $key,
				'type'     => $args['type'],
			) );
		}
	}
}
add_action( 'customize_register', 'falcon_trail_customize_register' );

/**
 * Sanitizer map.
 *
 * @param string $key Sanitizer key.
 * @return callable
 */
function falcon_trail_sanitizer( $key ) {
	$map = array(
		'checkbox' => function( $value ) {
			return (bool) $value;
		},
		'text'     => 'sanitize_text_field',
		'url'      => 'esc_url_raw',
		'color'    => 'sanitize_hex_color',
		'absint'   => 'absint',
		'link_type' => function( $value ) {
			return in_array( $value, array( 'page', 'custom' ), true ) ? $value : 'page';
		},
		'weight'   => function( $value ) {
			return in_array( (int) $value, array( 400, 500, 600, 700 ), true ) ? (int) $value : 600;
		},
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : 'sanitize_text_field';
}

/* -------------------------------------------------------------------------
 * CTA helpers used by header.php
 * ---------------------------------------------------------------------- */

/**
 * Resolve the CTA destination URL: selected page or custom URL.
 *
 * @return string URL or empty string when nothing is configured.
 */
function falcon_trail_cta_url() {
	$type = get_theme_mod( 'cta_link_type', 'page' );

	if ( 'page' === $type ) {
		$page_id = (int) get_theme_mod( 'cta_page', 0 );
		if ( $page_id && get_post_status( $page_id ) ) {
			return (string) get_permalink( $page_id );
		}
	}

	$custom = trim( (string) get_theme_mod( 'cta_custom_url', '' ) );
	return $custom ? $custom : '';
}

/**
 * Render the header CTA anchor. Returns nothing when disabled.
 */
function falcon_trail_cta_link() {

	if ( ! get_theme_mod( 'cta_enabled', 1 ) ) {
		return;
	}

	$text = get_theme_mod( 'cta_text', __( 'Schedule a Showing', 'falcon-trail' ) );
	$url  = falcon_trail_cta_url();
	if ( '' === $url ) {
		$url = '#';
	}

	$rel = '';
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( $host && $host !== wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ) {
		$rel = ' rel="noopener" target="_blank"';
	}

	printf(
		'<a class="cta-button" href="%1$s"%2$s>%3$s</a>',
		esc_url( $url ),
		$rel, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped — built from trusted values.
		esc_html( $text )
	);
}

/**
 * Output CTA design tokens as CSS custom properties in wp_head.
 * Values mirror the defaults in global.css so the Customizer overrides cleanly.
 */
function falcon_trail_cta_inline_css() {

	$tokens = array(
		'--cta-bg'            => get_theme_mod( 'cta_bg_color', '#2F4A3A' ),
		'--cta-color'         => get_theme_mod( 'cta_text_color', '#FFFFFF' ),
		'--cta-font-size'     => (int) get_theme_mod( 'cta_font_size', 13 ) . 'px',
		'--cta-font-weight'    => (int) get_theme_mod( 'cta_font_weight', 600 ),
		'--cta-border-color'  => get_theme_mod( 'cta_border_color', '#2F4A3A' ),
		'--cta-border-width'  => (int) get_theme_mod( 'cta_border_width', 0 ) . 'px',
		'--cta-border-radius' => (int) get_theme_mod( 'cta_border_radius', 2 ) . 'px',
	);

	$rules = array();
	foreach ( $tokens as $name => $value ) {
		$rules[] = $name . ':' . $value;
	}

	echo '<style id="falcon-trail-cta-inline">:root{' . implode( ';', $rules ) . ';}</style>' . "\n";
}
add_action( 'wp_head', 'falcon_trail_cta_inline_css', 5 );

/**
 * Live-preview script for the Customizer.
 */
function falcon_trail_customizer_preview_js() {
	wp_enqueue_script(
		'falcon-trail-customizer-preview',
		FALCON_TRAIL_URI . '/assets/js/customizer-preview.js',
		array( 'customize-preview' ),
		falcon_trail_asset_version( 'assets/js/customizer-preview.js' ),
		true
	);
}
add_action( 'customize_preview_init', 'falcon_trail_customizer_preview_js' );
