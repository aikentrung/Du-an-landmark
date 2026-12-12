<?php
/**
 * Khởi tạo theme Landmark.
 *
 * Theme chỉ lo hiển thị; logic dữ liệu nằm trong plugin landmark-core.
 *
 * @package Landmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LANDMARK_THEME_VERSION', '0.1.0' );
define( 'LANDMARK_THEME_DIR', get_template_directory() );
define( 'LANDMARK_THEME_URI', get_template_directory_uri() );

require_once LANDMARK_THEME_DIR . '/inc/setup.php';
require_once LANDMARK_THEME_DIR . '/inc/enqueue.php';
