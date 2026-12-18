<?php
/**
 * Tidy-ups for living alongside other plugins and the WordPress admin bar.
 */

defined( 'ABSPATH' ) || exit;

/*
 * Coach, camp and lead screens show only their own boxes. Other plugins
 * (page builders, sliders) add theirs to every post type; they do nothing here.
 */
add_action( 'add_meta_boxes', function ( $post_type ) {
	global $wp_meta_boxes;
	if ( ! in_array( $post_type, array( 'drona_coach', 'drona_camp', 'drona_lead' ), true ) || empty( $wp_meta_boxes[ $post_type ] ) ) {
		return;
	}
	$keep = array( 'submitdiv', 'postimagediv', 'pageparentdiv', 'revisionsdiv', 'slugdiv' );
	foreach ( $wp_meta_boxes[ $post_type ] as $context => $priorities ) {
		foreach ( (array) $priorities as $boxes ) {
			foreach ( array_keys( (array) $boxes ) as $id ) {
				if ( 0 !== strpos( $id, 'drona_' ) && ! in_array( $id, $keep, true ) ) {
					remove_meta_box( $id, $post_type, $context );
				}
			}
		}
	}
}, 9999 );

/*
 * Logged in, WordPress puts its admin bar across the top of the site. The DRONA
 * header is fixed to the top too, so move it (and what hangs off it) below the bar.
 * Visitors never see the admin bar, so this only applies to logged-in users.
 */
add_action( 'wp_head', function () {
	if ( ! is_admin_bar_showing() || 'drona' !== get_template() ) {
		return;
	}
	?>
<style id="drona-admin-bar">
	:root { --drona-adminbar: 32px; }
	@media (max-width: 782px) { :root { --drona-adminbar: 46px; } }
	.site-header, .scroll-progress { top: var(--drona-adminbar); }
	.menu { padding-top: calc(var(--header-h) + var(--space-6) + var(--drona-adminbar)); }
	.camp-aside { top: calc(var(--header-h) + var(--space-5) + var(--drona-adminbar)); }
</style>
	<?php
}, 100 );

/*
 * Favicon: the DRONA logomark, as on the static site, whatever Site Icon is set
 * in Settings → General (that one also answers /favicon.ico, so override it there too).
 */
function drona_favicon_url() {
	return get_template_directory_uri() . '/assets/logo/logomark-dark.png';
}
add_action( 'wp', function () {
	if ( 'drona' === get_template() && ! is_admin() ) {
		remove_action( 'wp_head', 'wp_site_icon', 99 );
		add_action( 'wp_head', function () {
			printf( '<link rel="icon" href="%1$s">' . "\n" . '<link rel="apple-touch-icon" href="%1$s">' . "\n", esc_url( drona_favicon_url() ) );
		}, 99 );
	}
} );
add_filter( 'get_site_icon_url', function ( $url ) {
	return ( 'drona' === get_template() && ! is_admin() ) ? drona_favicon_url() : $url;
}, 20 );
