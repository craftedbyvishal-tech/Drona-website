<?php
/** /wp-sitemap-drona-1.xml: the Coaches and Camps lists. */

defined( 'ABSPATH' ) || exit;

class Drona_Sitemap_Lists extends WP_Sitemaps_Provider {
	public function __construct() {
		$this->name        = 'drona';
		$this->object_type = 'drona';
	}

	public function get_url_list( $page_num, $object_subtype = '' ) {
		return 1 === (int) $page_num ? array(
			array( 'loc' => home_url( '/coaches/' ) ),
			array( 'loc' => home_url( '/camps/' ) ),
		) : array();
	}

	public function get_max_num_pages( $object_subtype = '' ) {
		return 1;
	}
}
