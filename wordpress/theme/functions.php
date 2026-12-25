<?php
/**
 * DRONA theme.
 *
 * The design comes from the static site in the repo: _src/wp_export.py copies
 * its CSS, JS and images here, and turns each page fragment in _src/pages/
 * into parts/page-*.php. Coaches and camps are drawn by inc/cards.php and the
 * single-*.php templates from the DRONA Core plugin's data.
 */

defined( 'ABSPATH' ) || exit;

define( 'DRONA_URI', get_template_directory_uri() );
define( 'DRONA_DIR', get_template_directory() );

require DRONA_DIR . '/inc/layout.php';
require DRONA_DIR . '/inc/cards.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'script', 'style' ) );
} );

/* The design's CSS and JS, in the same order as the static site. */
add_action( 'wp_enqueue_scripts', function () {
	$v = function ( $rel ) {
		$f = DRONA_DIR . '/' . $rel;
		return file_exists( $f ) ? (string) filemtime( $f ) : null;
	};
	wp_enqueue_style( 'drona-sora', 'https://fonts.googleapis.com/css2?family=Sora:wght@300..800&display=swap', array(), null );
	foreach ( array( 'drona', 'home', 'camps', 'pages' ) as $css ) {
		wp_enqueue_style( 'drona-' . $css, DRONA_URI . "/css/{$css}.css", array(), $v( "css/{$css}.css" ) );
	}

	wp_enqueue_script( 'lenis', DRONA_URI . '/vendor/lenis/lenis.min.js', array(), $v( 'vendor/lenis/lenis.min.js' ), true );
	$prev = 'lenis';
	foreach ( array( 'drona', 'home', 'camps', 'pages' ) as $js ) {
		wp_enqueue_script( 'drona-' . $js, DRONA_URI . "/js/{$js}.js", array( $prev ), $v( "js/{$js}.js" ), true );
		$prev = 'drona-' . $js;
	}
	wp_add_inline_script( 'drona-drona', 'window.DRONA_WP = ' . wp_json_encode( array( 'contactUrl' => esc_url_raw( rest_url( 'drona/v1/contact' ) ) ) ) . ';', 'before' );

	// WordPress's own block styles are not used by this design.
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles' ) as $h ) {
		wp_dequeue_style( $h );
	}
}, 20 );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1 );

/* Lean <head>: no emoji script, no generator tag, no oEmbed discovery. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );


/* Coach pages are hidden for now: they only feed the coach popup (js/pages.js asks for
   ?popup=1). A visit goes to /coaches/ with that coach's popup open. To bring the pages
   back, delete this block. */
add_action( 'template_redirect', function () {
	if ( ! is_singular( 'drona_coach' ) || is_preview() ) {
		return;
	}
	if ( isset( $_GET['popup'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		header( 'X-Robots-Tag: noindex, nofollow' );
		return;
	}
	wp_safe_redirect( add_query_arg( 'coach', get_queried_object()->post_name, home_url( '/coaches/' ) ), 302 );
	exit;
}, 5 );
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	unset( $types['drona_coach'] );
	return $types;
} );

/* Without the plugin the site can't show coaches or camps: say so to admins. */
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'drona_coaches' ) ) {
		echo '<div class="notice notice-error"><p><b>DRONA theme:</b> activate the <b>DRONA Core</b> plugin for Coaches, Camps and the contact form.</p></div>';
	}
} );
