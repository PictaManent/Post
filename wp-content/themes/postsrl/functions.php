<?php
/**
 * Funzioni del tema PostSrl.
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;

define( 'POSTSRL_VERSION', wp_get_theme()->get( 'Version' ) );

/**
 * Supporti del tema e menu.
 */
function postsrl_setup() {
	load_theme_textdomain( 'postsrl', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Menu principale', 'postsrl' ),
			'footer'  => __( 'Menu footer', 'postsrl' ),
		)
	);
}
add_action( 'after_setup_theme', 'postsrl_setup' );

/**
 * Stili e script.
 */
function postsrl_assets() {
	wp_enqueue_style( 'postsrl', get_stylesheet_uri(), array(), POSTSRL_VERSION );
}
add_action( 'wp_enqueue_scripts', 'postsrl_assets' );
