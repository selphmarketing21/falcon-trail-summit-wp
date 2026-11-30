<?php
/**
 * Theme Customizer: header CTA button (enable/disable, label, URL, style),
 * front-page hero (text, color/image/video background, readability overlay),
 * footer content, and the Private Showings band.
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

		/* ---- Background: color / image / video (file or YouTube) ---- */
		'hero_bg_type' => array(
			'default'   => 'color',
			'sanitize'  => 'hero_bg_type',
			'transport' => 'postMessage',
			'label'     => __( 'Background type', 'falcon-trail' ),
			'type'      => 'select',
			'choices'   => array(
				'color' => __( 'Solid color', 'falcon-trail' ),
				'image' => __( 'Image', 'falcon-trail' ),
				'video' => __( 'Video', 'falcon-trail' ),
			),
		),
		'hero_bg_color' => array(
			'default'         => '#3C4A42',
			'sanitize'        => 'color',
			'transport'       => 'postMessage',
			'label'           => __( 'Background color (solid color mode)', 'falcon-trail' ),
			'control'         => 'color',
			'active_callback' => function () {
				return 'color' === get_theme_mod( 'hero_bg_type', 'color' );
			},
		),
		'hero_bg_image' => array(
			'default'         => 0,
			'sanitize'        => 'media_id_or_url',
			'transport'       => 'refresh',
			'label'           => __( 'Background image (image mode; cropped to cover)', 'falcon-trail' ),
			'control'         => 'media',
			'mime'            => 'image',
			'active_callback' => function () {
				return 'image' === get_theme_mod( 'hero_bg_type', 'color' );
			},
		),
		'hero_video_source' => array(
			'default'         => 'file',
			'sanitize'        => 'video_source',
			'transport'       => 'postMessage',
			'label'           => __( 'Video source (video mode)', 'falcon-trail' ),
			'type'            => 'radio',
			'choices'         => array(
				'file'    => __( 'Upload a video file (MP4 / WebM)', 'falcon-trail' ),
				'youtube' => __( 'Paste a YouTube link', 'falcon-trail' ),
			),
			'active_callback' => function () {
				return 'video' === get_theme_mod( 'hero_bg_type', 'color' );
			},
		),
		'hero_video_file' => array(
			'default'         => '',
			'sanitize'        => 'media_id_or_url',
			'transport'       => 'postMessage',
			'label'           => __( 'Upload video file', 'falcon-trail' ),
			'description'     => __( 'Plays muted, looping, and automatically. MP4 works in all browsers; keep the file short and compressed.', 'falcon-trail' ),
			'control'         => 'video',
			'active_callback' => function () {
				return 'video' === get_theme_mod( 'hero_bg_type', 'color' )
					&& 'file' === get_theme_mod( 'hero_video_source', 'file' );
			},
		),
		'hero_youtube_url' => array(
			'default'         => '',
			'sanitize'        => 'url',
			'transport'       => 'postMessage',
			'label'           => __( 'YouTube video URL', 'falcon-trail' ),
			'description'     => __( 'Paste a watch URL (https://www.youtube.com/watch?v=…), a youtu.be link, or a Shorts link. It plays muted and looping; allow embedding in the video’s YouTube settings.', 'falcon-trail' ),
			'type'            => 'url',
			'active_callback' => function () {
				return 'video' === get_theme_mod( 'hero_bg_type', 'color' )
					&& 'youtube' === get_theme_mod( 'hero_video_source', 'file' );
			},
		),
		'hero_video_poster' => array(
			'default'         => 0,
			'sanitize'        => 'media_id_or_url',
			'transport'       => 'refresh',
			'label'           => __( 'Video poster image (optional; shown before playback)', 'falcon-trail' ),
			'control'         => 'media',
			'mime'            => 'image',
			'active_callback' => function () {
				return 'video' === get_theme_mod( 'hero_bg_type', 'color' );
			},
		),

		/* ---- Readability overlay ---- */
		'hero_overlay_enabled' => array(
			'default'   => 1,
			'sanitize'  => 'checkbox',
			'transport' => 'postMessage',
			'label'     => __( 'Readability overlay over the background', 'falcon-trail' ),
			'type'      => 'checkbox',
		),
		'hero_overlay_color' => array(
			'default'         => '#1C1F1E',
			'sanitize'        => 'color',
			'transport'       => 'postMessage',
			'label'           => __( 'Overlay color', 'falcon-trail' ),
			'control'         => 'color',
			'active_callback' => function () {
				return (bool) get_theme_mod( 'hero_overlay_enabled', 1 );
			},
		),
		'hero_overlay_opacity' => array(
			'default'         => 50,
			'sanitize'        => 'opacity',
			'transport'       => 'postMessage',
			'label'           => __( 'Overlay opacity (%)', 'falcon-trail' ),
			'type'            => 'range',
			'input_attrs'     => array( 'min' => 0, 'max' => 100, 'step' => 5 ),
			'active_callback' => function () {
				return (bool) get_theme_mod( 'hero_overlay_enabled', 1 );
			},
		),
	);

	foreach ( $hero_settings as $key => $args ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $args['default'],
			'sanitize_callback' => falcon_trail_sanitizer( $args['sanitize'] ),
			'transport'         => $args['transport'],
		) );

		$control_args = array(
			'label'       => $args['label'],
			'description' => isset( $args['description'] ) ? $args['description'] : '',
			'section'     => 'falcon_trail_hero',
			'settings'    => $key,
		);
		if ( ! empty( $args['active_callback'] ) ) {
			$control_args['active_callback'] = $args['active_callback'];
		}

		if ( ! empty( $args['control'] ) && 'image' === $args['control'] ) {
			$control_args['mime_type'] = 'image';
			$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, $control_args ) );
		} elseif ( ! empty( $args['control'] ) && 'media' === $args['control'] ) {
			/* Media control stores the attachment ID; template-functions.php resolves it. */
			$control_args['mime_type'] = isset( $args['mime'] ) ? $args['mime'] : 'image';
			$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $key, $control_args ) );
		} elseif ( ! empty( $args['control'] ) && 'video' === $args['control'] ) {
			$control_args['mime_type'] = 'video';
			$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $key, $control_args ) );
		} elseif ( ! empty( $args['control'] ) && 'color' === $args['control'] ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, $control_args ) );
		} else {
			$control_args['type'] = isset( $args['type'] ) ? $args['type'] : 'text';
			if ( isset( $args['choices'] ) ) {
				$control_args['choices'] = $args['choices'];
			}
			if ( isset( $args['input_attrs'] ) ) {
				$control_args['input_attrs'] = $args['input_attrs'];
			}
			$wp_customize->add_control( $key, $control_args );
		}
	}

	/* ------------------------- Footer content section ------------------------- */

	$wp_customize->add_section( 'falcon_trail_footer', array(
		'title'    => __( 'Footer Content', 'falcon-trail' ),
		'panel'    => 'falcon_trail_panel',
		'priority' => 30,
	) );

	$footer_settings = array(
		'footer_col1_text'   => array(
			'default'   => falcon_trail_footer_default( 'col1' ),
			'sanitize'  => 'textarea',
			'transport' => 'postMessage',
			'label'     => __( 'Footer — Left line (brokerage / address)', 'falcon-trail' ),
			'type'      => 'textarea',
		),
		'footer_link1_label' => array(
			'default'   => falcon_trail_footer_default( 'link1_label' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Row 2 — Link 1 label', 'falcon-trail' ),
			'type'      => 'text',
		),
		'footer_link1_url'   => array(
			'default'   => falcon_trail_footer_default( 'link1_url' ),
			'sanitize'  => 'url',
			'transport' => 'refresh',
			'label'     => __( 'Row 2 — Link 1 URL', 'falcon-trail' ),
			'type'      => 'url',
		),
		'footer_link2_label' => array(
			'default'   => falcon_trail_footer_default( 'link2_label' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Row 2 — Link 2 label', 'falcon-trail' ),
			'type'      => 'text',
		),
		'footer_link2_url'   => array(
			'default'   => falcon_trail_footer_default( 'link2_url' ),
			'sanitize'  => 'url',
			'transport' => 'refresh',
			'label'     => __( 'Row 2 — Link 2 URL', 'falcon-trail' ),
			'type'      => 'url',
		),
		'footer_link3_label' => array(
			'default'   => falcon_trail_footer_default( 'link3_label' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Row 2 — Link 3 label', 'falcon-trail' ),
			'type'      => 'text',
		),
		'footer_link3_url'   => array(
			'default'   => falcon_trail_footer_default( 'link3_url' ),
			'sanitize'  => 'url',
			'transport' => 'refresh',
			'label'     => __( 'Row 2 — Link 3 URL', 'falcon-trail' ),
			'type'      => 'url',
		),
		'footer_disclaimer'  => array(
			'default'   => falcon_trail_footer_default( 'disclaimer' ),
			'sanitize'  => 'textarea',
			'transport' => 'postMessage',
			'label'     => __( 'Disclaimer line (below Row 2)', 'falcon-trail' ),
			'type'      => 'textarea',
		),
	);

	foreach ( $footer_settings as $key => $args ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $args['default'],
			'sanitize_callback' => falcon_trail_sanitizer( $args['sanitize'] ),
			'transport'         => $args['transport'],
		) );
		$wp_customize->add_control( $key, array(
			'label'    => $args['label'],
			'section'  => 'falcon_trail_footer',
			'settings' => $key,
			'type'     => $args['type'],
		) );
	}

	/* --------------------- Private Showings band (footer) --------------------- */

	$wp_customize->add_section( 'falcon_trail_showing', array(
		'title'    => __( 'Private Showings Band', 'falcon-trail' ),
		'panel'    => 'falcon_trail_panel',
		'priority' => 40,
	) );

	$showing_settings = array(
		'showing_enabled'    => array(
			'default'   => 1,
			'sanitize'  => 'checkbox',
			'transport' => 'refresh',
			'label'     => __( 'Show the Private Showings band above the footer', 'falcon-trail' ),
			'type'      => 'checkbox',
		),
		'showing_eyebrow'   => array(
			'default'   => falcon_trail_showing_default( 'eyebrow' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Eyebrow label', 'falcon-trail' ),
			'type'      => 'text',
		),
		'showing_title'     => array(
			'default'   => falcon_trail_showing_default( 'title' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Heading', 'falcon-trail' ),
			'type'      => 'text',
		),
		'showing_text'      => array(
			'default'   => falcon_trail_showing_default( 'text' ),
			'sanitize'  => 'textarea',
			'transport' => 'postMessage',
			'label'     => __( 'Intro paragraph', 'falcon-trail' ),
			'type'      => 'textarea',
		),
		'showing_form_content' => array(
			'default'     => '',
			'sanitize'    => 'editor',
			'transport'   => 'refresh',
			'label'       => __( 'Form content — WYSIWYG (shortcode or HTML)', 'falcon-trail' ),
			'description' => __( 'Paste a form shortcode (e.g. [wpforms id="123"], [gravityform id="1"], [contact-form-7 id="1"]) or custom HTML; shortcodes render automatically. Leave empty to show the built-in request-a-showing form.', 'falcon-trail' ),
			'type'        => 'editor',
		),
		'showing_agent_name' => array(
			'default'   => falcon_trail_showing_default( 'agent_name' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Agent name', 'falcon-trail' ),
			'type'      => 'text',
		),
		'showing_agent_role' => array(
			'default'   => falcon_trail_showing_default( 'agent_role' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Agent role / company', 'falcon-trail' ),
			'type'      => 'text',
		),
		'showing_phone_label' => array(
			'default'   => falcon_trail_showing_default( 'phone_label' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Phone number (visible text)', 'falcon-trail' ),
			'type'      => 'text',
		),
		'showing_phone_url'  => array(
			'default'   => falcon_trail_showing_default( 'phone_url' ),
			'sanitize'  => 'text',
			'transport' => 'refresh',
			'label'     => __( 'Phone link (e.g. tel:+18175970328)', 'falcon-trail' ),
			'type'      => 'text',
		),
		'showing_button_text' => array(
			'default'   => falcon_trail_showing_default( 'button_text' ),
			'sanitize'  => 'text',
			'transport' => 'postMessage',
			'label'     => __( 'Submit button label (built-in form only)', 'falcon-trail' ),
			'type'      => 'text',
		),
		'showing_footnote'  => array(
			'default'   => falcon_trail_showing_default( 'footnote' ),
			'sanitize'  => 'textarea',
			'transport' => 'postMessage',
			'label'     => __( 'Footnote beside the button (built-in form only)', 'falcon-trail' ),
			'type'      => 'textarea',
		),
	);

	foreach ( $showing_settings as $key => $args ) {
		$wp_customize->add_setting( $key, array(
			'default'           => $args['default'],
			'sanitize_callback' => falcon_trail_sanitizer( $args['sanitize'] ),
			'transport'         => $args['transport'],
		) );

		$control_args = array(
			'label'       => $args['label'],
			'description' => isset( $args['description'] ) ? $args['description'] : '',
			'section'     => 'falcon_trail_showing',
			'settings'    => $key,
		);

		if ( 'editor' === $args['type'] ) {
			if ( class_exists( 'WP_Customize_Editor_Control', false ) ) {
				$control_args['editor_settings'] = array(
					'tinymce' => array( 'height' => 240 ),
				);
				$wp_customize->add_control( new WP_Customize_Editor_Control( $wp_customize, $key, $control_args ) );
			} else {
				$control_args['type'] = 'textarea';
				$wp_customize->add_control( $key, $control_args );
			}
		} else {
			$control_args['type'] = $args['type'];
			$wp_customize->add_control( $key, $control_args );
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
		'textarea' => 'sanitize_textarea_field',
		'editor'   => 'wp_kses_post',
		'url'      => 'esc_url_raw',
		'color'    => 'sanitize_hex_color',
		'absint'   => 'absint',
		'media_id_or_url' => function( $value ) {
			$value = is_array( $value ) ? '' : trim( (string) $value );
			// Legacy URL values (full or root-relative) are kept; otherwise store the attachment ID.
			if ( preg_match( '#^(https?:)?//#i', $value ) || 0 === strpos( $value, '/' ) ) {
				return esc_url_raw( $value );
			}
			return absint( $value );
		},
		'link_type' => function( $value ) {
			return in_array( $value, array( 'page', 'custom' ), true ) ? $value : 'page';
		},
		'weight'   => function( $value ) {
			return in_array( (int) $value, array( 400, 500, 600, 700 ), true ) ? (int) $value : 600;
		},
		'hero_bg_type' => function( $value ) {
			return in_array( $value, array( 'color', 'image', 'video' ), true ) ? $value : 'color';
		},
		'video_source' => function( $value ) {
			return 'youtube' === $value ? 'youtube' : 'file';
		},
		'opacity'  => function( $value ) {
			$value = (int) $value;
			return $value < 0 ? 0 : ( $value > 100 ? 100 : $value );
		},
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : 'sanitize_text_field';
}

/* -------------------------------------------------------------------------
 * Footer helpers used by footer.php
 * ---------------------------------------------------------------------- */

/**
 * Default footer content (also used as Customizer defaults).
 *
 * @param string $key Specific key, or empty for all defaults.
 * @return string|array
 */
function falcon_trail_footer_default( $key = '' ) {
	$defaults = array(
		'col1'        => __( 'Lot 4, Block B, 7-R Ranch Estates Phase 1 · Falcon Trail, Gordon, Texas · Listed by Clark Real Estate Group · Equal Housing Opportunity', 'falcon-trail' ),
		'link1_label' => __( 'Information About Brokerage Services', 'falcon-trail' ),
		'link1_url'   => '#',
		'link2_label' => __( 'Consumer Protection Notice', 'falcon-trail' ),
		'link2_url'   => '#',
		'link3_label' => __( 'Privacy', 'falcon-trail' ),
		'link3_url'   => '#',
		'disclaimer' => __( 'Land only. Home shown is a conceptual rendering. Information deemed reliable but not guaranteed; verify all details, including deed restrictions, with the listing agent.', 'falcon-trail' ),
	);

	return '' === $key ? $defaults : ( isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Resolve the three Row 2 footer links from Customizer values.
 *
 * @return array[] Each item: array( 'label' => string, 'url' => string ).
 */
function falcon_trail_footer_links() {
	$links = array();

	for ( $i = 1; $i <= 3; $i++ ) {
		$label = trim( (string) get_theme_mod( "footer_link{$i}_label", falcon_trail_footer_default( "link{$i}_label" ) ) );
		$url   = trim( (string) get_theme_mod( "footer_link{$i}_url", falcon_trail_footer_default( "link{$i}_url" ) ) );

		if ( '' !== $label ) {
			$links[] = array(
				'label' => $label,
				'url'   => '' !== $url ? $url : '#',
			);
		}
	}

	return $links;
}

/**
 * Default Private Showings band content (also used as Customizer defaults).
 *
 * @param string $key Specific key, or empty for all defaults.
 * @return string|array
 */
function falcon_trail_showing_default( $key = '' ) {
	$defaults = array(
		'eyebrow'    => __( 'Private Showings', 'falcon-trail' ),
		'title'      => __( 'See it at sunset.', 'falcon-trail' ),
		'text'       => __( 'Showings are by appointment through the listing agent. Tell us when works for you and Joel will confirm the time and gate access.', 'falcon-trail' ),
		'agent_name' => __( 'Joel Taylor', 'falcon-trail' ),
		'agent_role' => __( 'Listing Agent, Clark Real Estate Group', 'falcon-trail' ),
		'phone_label' => __( '(817) 597-0328', 'falcon-trail' ),
		'phone_url'  => 'tel:+18175970328',
		'button_text' => __( 'Request a Showing', 'falcon-trail' ),
		'footnote'   => __( 'Sent to the listing agent, Joel Taylor, Clark Real Estate Group.', 'falcon-trail' ),
	);

	return '' === $key ? $defaults : ( isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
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

/**
 * Customizer pane (sidebar) script: live show/hide of the Front Page Hero
 * controls when the background type or video source changes.
 */
function falcon_trail_customizer_controls_js() {
	wp_enqueue_script(
		'falcon-trail-customizer-controls',
		FALCON_TRAIL_URI . '/assets/js/customizer-controls.js',
		array( 'customize-controls' ),
		falcon_trail_asset_version( 'assets/js/customizer-controls.js' ),
		true
	);
}
add_action( 'customize_controls_enqueue_scripts', 'falcon_trail_customizer_controls_js' );
