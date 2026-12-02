<?php
/**
 * Pagine legali: link, sottotitolo e contenuto di riserva.
 *
 * @package PostSrl
 */

defined( 'ABSPATH' ) || exit;

/**
 * Le pagine legali del footer: slug => etichetta.
 *
 * @return array
 */
function postsrl_legal_pages() {
	return array(
		'privacy-policy' => __( 'Privacy policy', 'postsrl' ),
		'cookie-policy'  => __( 'Cookie policy', 'postsrl' ),
	);
}

/**
 * URL di una pagina legale (anche se la pagina non esiste ancora).
 *
 * @param string $slug Slug della pagina.
 * @return string
 */
function postsrl_legal_url( $slug ) {
	if ( 'privacy-policy' === $slug && get_privacy_policy_url() ) {
		return get_privacy_policy_url();
	}
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Stampa i link alle pagine legali, con aria-current sulla pagina aperta.
 */
function postsrl_legal_links() {
	foreach ( postsrl_legal_pages() as $slug => $label ) {
		$current = is_page( $slug ) ? ' aria-current="page"' : '';
		printf( '<a href="%s"%s>%s</a>', esc_url( postsrl_legal_url( $slug ) ), $current, esc_html( $label ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Sottotitolo della pagina legale: il riassunto della pagina, altrimenti quello del design.
 *
 * @return string
 */
function postsrl_legal_subtitle() {
	if ( has_excerpt() ) {
		return get_the_excerpt();
	}
	$defaults = array(
		'privacy-policy' => 'Regolamento UE n. 2016/679 (GDPR)',
		'cookie-policy'  => 'Cookie Policy (UE)',
	);
	return $defaults[ get_post_field( 'post_name' ) ] ?? '';
}

/**
 * Stampa il contenuto della pagina legale, o quello del design se la pagina è vuota.
 */
function postsrl_legal_content() {
	if ( '' !== trim( get_the_content() ) ) {
		the_content();
		return;
	}
	$file = get_template_directory() . '/template-parts/legal/' . get_post_field( 'post_name' ) . '.html';
	if ( is_readable( $file ) ) {
		echo file_get_contents( $file ); // phpcs:ignore -- HTML del tema.
	}
}

// Riassunto (sottotitolo) modificabile nelle pagine.
add_action(
	'init',
	function () {
		add_post_type_support( 'page', 'excerpt' );
	}
);

// Pagine legali fuori dai motori di ricerca, come nel design.
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_page_template( 'page-templates/legal.php' ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);
