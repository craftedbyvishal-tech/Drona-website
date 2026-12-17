<?php
/**
 * Pages. About, DRONA EDU and Contact are designed pages (parts/page-{slug}.php,
 * exported from the static site): their wording is edited in the theme, not
 * in the page editor. Any other page uses the page editor's content.
 */
$slug = get_post_field( 'post_name', get_queried_object_id() );
if ( in_array( $slug, array( 'about', 'edu', 'contact' ), true ) && file_exists( DRONA_DIR . '/parts/page-' . $slug . '.php' ) ) {
	drona_render_part( '/' . $slug . '/', 'page-' . $slug );
	return;
}
require DRONA_DIR . '/index.php';
