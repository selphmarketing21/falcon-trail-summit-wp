<?php
/**
 * Stylesheet and script enqueuing.
 *
 * Rules:
 *  - global.css   loads on every page (tokens, base elements, header/footer, components).
 *  - frontpage.css loads only on the front page (is_front_page()).
 *  - page.css     loads only on interior pages (pages and single posts, excluding the front page).
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end assets.
 */
function falcon_trail_enqueue_assets() {

	$ver = FALCON_TRAIL_VERSION;

	/* ---- Theme style.css (base safety net; WordPress always looks for it) ---- */
	wp_enqueue_style(
		'falcon-trail-style',
		get_stylesheet_uri(),
		array(),
		falcon_trail_asset_version( 'style.css' )
	);

	/* ---- Google Fonts: Cormorant Garamond (headings) + Inter (body) ---- */
	wp_enqueue_style(
		'falcon-trail-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&display=swap',
		array(),
		null
	);

	/* ---- Global stylesheet (every page) ---- */
	wp_enqueue_style(
		'falcon-trail-global',
		FALCON_TRAIL_URI . '/assets/css/global.css',
		array( 'falcon-trail-style', 'falcon-trail-fonts' ),
		falcon_trail_asset_version( 'assets/css/global.css' )
	);

	/* ---- Front page only ---- */
	if ( is_front_page() ) {
		wp_enqueue_style(
			'falcon-trail-frontpage',
			FALCON_TRAIL_URI . '/assets/css/frontpage.css',
			array( 'falcon-trail-global' ),
			falcon_trail_asset_version( 'assets/css/frontpage.css' )
		);
	}

	/* ---- Interior pages only (not the front page) ---- */
	if ( ( is_page() && ! is_front_page() ) || ( is_single() && ! is_front_page() ) ) {
		wp_enqueue_style(
			'falcon-trail-page',
			FALCON_TRAIL_URI . '/assets/css/page.css',
			array( 'falcon-trail-global' ),
			falcon_trail_asset_version( 'assets/css/page.css' )
		);
	}

	/* ---- Mobile navigation script (footer) ---- */
	wp_enqueue_script(
		'falcon-trail-navigation',
		FALCON_TRAIL_URI . '/assets/js/navigation.js',
		array(),
		falcon_trail_asset_version( 'assets/js/navigation.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'falcon_trail_enqueue_assets' );

/**
 * Cache-busting version based on file modification time.
 *
 * @param string $relative Path relative to the theme directory.
 * @return string
 */
function falcon_trail_asset_version( $relative ) {
	$path = FALCON_TRAIL_DIR . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : FALCON_TRAIL_VERSION;
}

/**
 * Preconnect to Google Fonts for faster font loading.
 */
function falcon_trail_preconnect() {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action( 'wp_head', 'falcon_trail_preconnect', 1 );

/**
 * Defer the navigation script so it never blocks rendering.
 *
 * @param string $tag    Script tag HTML.
 * @param string $handle Enqueued handle.
 * @return string
 */
function falcon_trail_defer_scripts( $tag, $handle ) {
	if ( 'falcon-trail-navigation' === $handle && false === strpos( $tag, 'defer' ) ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'falcon_trail_defer_scripts', 10, 2 );