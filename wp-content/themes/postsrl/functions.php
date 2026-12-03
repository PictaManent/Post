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

require_once __DIR__ . '/inc/legal.php';
require_once __DIR__ . '/inc/contact-form.php';

/**
 * Font, stili e script. Le pagine legali hanno i loro stili e nessuno script, come nel design.
 */
function postsrl_assets() {
	$uri = get_template_directory_uri();

	wp_enqueue_style( 'postsrl-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap', array(), null );

	if ( is_page_template( 'page-templates/legal.php' ) ) {
		wp_enqueue_style( 'postsrl-legal', $uri . '/assets/css/legal.css', array( 'postsrl-fonts' ), POSTSRL_VERSION );
		return;
	}

	wp_enqueue_style( 'postsrl', $uri . '/assets/css/main.css', array( 'postsrl-fonts' ), POSTSRL_VERSION );
	wp_enqueue_script( 'postsrl', $uri . '/assets/js/main.js', array(), POSTSRL_VERSION, true );
	wp_localize_script(
		'postsrl',
		'postsrlForm',
		array(
			'endpoint' => rest_url( 'postsrl/v1/contatti' ),
			'email'    => postsrl_form_email(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'postsrl_assets' );

/**
 * Preconnect a Google Fonts.
 *
 * @param array  $urls          URL per il resource hint.
 * @param string $relation_type Tipo di hint.
 * @return array
 */
function postsrl_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'postsrl_resource_hints', 10, 2 );

/**
 * Favicon dal logo (la "P." in assets/img/favicon/). Se in Aspetto → Personalizza
 * viene impostata un'Icona del sito, vale quella e queste non vengono stampate.
 */
function postsrl_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$dir = get_template_directory_uri() . '/assets/img/favicon/';
	$ver = '?ver=' . POSTSRL_VERSION;
	printf( '<link rel="icon" href="%s" sizes="48x48">' . "\n", esc_url( $dir . 'favicon.ico' . $ver ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="192x192">' . "\n", esc_url( $dir . 'icon-192.png' . $ver ) );
	printf( '<link rel="icon" href="%s" type="image/png" sizes="512x512">' . "\n", esc_url( $dir . 'icon-512.png' . $ver ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $dir . 'apple-touch-icon.png' . $ver ) );
}
add_action( 'wp_head', 'postsrl_favicon', 5 );
add_action( 'login_head', 'postsrl_favicon' );
add_action( 'admin_head', 'postsrl_favicon' );

/**
 * /favicon.ico: WordPress di suo serve il logo "W"; senza Icona del sito rimanda alla nostra.
 */
function postsrl_faviconico() {
	if ( has_site_icon() ) {
		return;
	}
	wp_safe_redirect( get_template_directory_uri() . '/assets/img/favicon/favicon.ico', 301 );
	exit;
}
add_action( 'do_faviconico', 'postsrl_faviconico', 5 );
