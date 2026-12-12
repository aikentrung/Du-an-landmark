<?php
/**
 * Thiết lập tính năng theme.
 *
 * @package Landmark
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Khai báo tính năng theme hỗ trợ và vị trí menu.
 */
function landmark_setup() {
	load_theme_textdomain( 'landmark', LANDMARK_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Menu chính', 'landmark' ),
			'footer'  => esc_html__( 'Menu chân trang', 'landmark' ),
		)
	);
}
add_action( 'after_setup_theme', 'landmark_setup' );

/**
 * Độ rộng nội dung mặc định (dùng cho embed, ảnh).
 */
function landmark_content_width() {
	$GLOBALS['content_width'] = (int) apply_filters( 'landmark_content_width', 1200 );
}
add_action( 'after_setup_theme', 'landmark_content_width', 0 );
