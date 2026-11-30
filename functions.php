<?php
/**
 * Falcon Trail Summit theme bootstrap.
 *
 * @package FalconTrail
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Direct access denied.
}

define( 'FALCON_TRAIL_VERSION', '1.0.0' );
define( 'FALCON_TRAIL_DIR', get_template_directory() );
define( 'FALCON_TRAIL_URI', get_template_directory_uri() );

require FALCON_TRAIL_DIR . '/inc/setup.php';
require FALCON_TRAIL_DIR . '/inc/enqueue.php';
require FALCON_TRAIL_DIR . '/inc/widgets.php';
require FALCON_TRAIL_DIR . '/inc/customizer.php';
require FALCON_TRAIL_DIR . '/inc/template-functions.php';
