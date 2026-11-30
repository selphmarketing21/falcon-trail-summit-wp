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
 * Resolve a media setting value to a usable URL.
 *
 * WP_Customize_Media_Control saves the attachment ID; the legacy
 * WP_Customize_Image_Control / WP_Customize_Upload_Control save the URL.
 * Accept both so values saved under either control keep working.
 *
 * @param mixed $value Setting value: numeric attachment ID or URL string.
 * @param bool  $image True to prefer a generated image size for image attachments.
 * @return string URL, or empty string when nothing usable was supplied.
 */
function falcon_trail_attachment_url( $value, $image = false ) {
	$value = is_array( $value ) ? '' : trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	// Legacy URL: full URL, protocol-relative URL, or a root-relative path.
	if ( preg_match( '#^(https?:)?//#i', $value ) || 0 === strpos( $value, '/' ) ) {
		return $value;
	}

	$id = (int) $value;
	if ( $id <= 0 ) {
		return '';
	}

	if ( $image ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return (string) $url;
		}
	}

	$url = wp_get_attachment_url( $id );
	return $url ? (string) $url : '';
}

/**
 * Hero background image URL (Customizer media control: attachment ID or URL).
 *
 * @return string
 */
function falcon_trail_hero_image_url() {
	return falcon_trail_attachment_url( get_theme_mod( 'hero_bg_image', 0 ), true );
}

/**
 * Parse a YouTube URL into the 11-character video ID.
 *
 * Accepts watch URLs, youtu.be short links, /embed/, /shorts/, /live/,
 * bare IDs, and youtube-nocookie hosts.
 *
 * @param string $url YouTube URL or bare ID.
 * @return string Empty string when no ID could be parsed.
 */
function falcon_trail_youtube_id( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}

	/* Delimiter is ~ (not #): the query-string character class below contains
	   a literal '#', which would otherwise close a #-delimited pattern and
	   produce "Unknown modifier" warnings. */
	$pattern = '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:[^&#]*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~i';
	if ( preg_match( $pattern, $url, $matches ) ) {
		return $matches[1];
	}

	if ( preg_match( '~^[A-Za-z0-9_-]{11}$~', $url ) ) {
		return $url;
	}

	return '';
}

/**
 * Convert a hex color plus a 0–1 opacity value to an rgba() CSS string.
 *
 * @param string $hex     Hex color, e.g. #1C1F1E.
 * @param float  $opacity 0..1 alpha value.
 * @return string rgba() value safe for inline CSS.
 */
function falcon_trail_hex_to_rgba( $hex, $opacity ) {
	$hex = sanitize_hex_color( $hex );
	if ( ! $hex ) {
		$hex = '#1C1F1E';
	}
	$hex = ltrim( $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	$opacity = max( 0, min( 1, (float) $opacity ) );

	return sprintf( 'rgba(%d,%d,%d,%.3f)', $r, $g, $b, $opacity );
}

/**
 * Resolve the active hero background source from Customizer settings.
 *
 * Falls back gracefully: a requested image/video with no file set drops to
 * the next available source (video → image → color).
 *
 * @return array {
 *     @type string $type          Resolved type: color|image|video.
 *     @type string $color         Solid background color.
 *     @type string $image_url     Background image URL.
 *     @type string $video_file    Self-hosted video file URL.
 *     @type string $video_source  Active video source: file|youtube|''.
 *     @type string $youtube_id    YouTube video ID.
 *     @type string $poster_url    Video poster image URL.
 * }
 */
function falcon_trail_hero_setup() {
	$type = get_theme_mod( 'hero_bg_type', 'color' );
	if ( ! in_array( $type, array( 'color', 'image', 'video' ), true ) ) {
		$type = 'color';
	}

	$color        = get_theme_mod( 'hero_bg_color', '#3C4A42' );
	$image_url    = falcon_trail_hero_image_url();
	$video_file   = falcon_trail_attachment_url( get_theme_mod( 'hero_video_file', '' ), false );
	$youtube_id   = falcon_trail_youtube_id( (string) get_theme_mod( 'hero_youtube_url', '' ) );
	$video_pref   = 'youtube' === get_theme_mod( 'hero_video_source', 'file' ) ? 'youtube' : 'file';
	$video_source = '';

	if ( 'video' === $type ) {
		if ( 'youtube' === $video_pref && $youtube_id ) {
			$video_source = 'youtube';
		} elseif ( 'file' === $video_pref && $video_file ) {
			$video_source = 'file';
		} elseif ( $video_file ) {
			$video_source = 'file';
		} elseif ( $youtube_id ) {
			$video_source = 'youtube';
		} else {
			$type = $image_url ? 'image' : 'color';
		}
	}

	if ( 'image' === $type && '' === $image_url ) {
		$type = 'color';
	}

	$poster_url = falcon_trail_attachment_url( get_theme_mod( 'hero_video_poster', 0 ), true );

	return array(
		'type'         => $type,
		'color'        => $color,
		'image_url'    => $image_url,
		'video_file'   => $video_file,
		'video_source' => $video_source,
		'youtube_id'   => $youtube_id,
		'poster_url'   => $poster_url,
	);
}
