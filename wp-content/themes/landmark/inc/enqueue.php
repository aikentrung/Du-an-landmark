<?php
/**
 * Nạp CSS/JS phía trình duyệt.
 *
 * @package Landmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nạp stylesheet chính của theme.
 */
function landmark_enqueue_assets() {
	wp_enqueue_style(
		'landmark-style',
		get_stylesheet_uri(),
		array(),
		LANDMARK_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'landmark_enqueue_assets' );
