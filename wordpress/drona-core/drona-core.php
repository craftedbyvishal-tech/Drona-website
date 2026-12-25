<?php
/**
 * Plugin Name: DRONA Core
 * Description: Coaches, Camps and Leads for the DRONA site. Keeps the content when the theme changes: coaches and camps you add here appear on the homepage, the Coaches and Camps pages and each profile. Contact-form messages are saved under Leads and emailed to the addresses in Settings → DRONA.
 * Version: 1.0.6
 * Author: DRONA
 * Requires PHP: 7.4
 * Requires at least: 6.0
 * Text Domain: drona
 */

defined( 'ABSPATH' ) || exit;

define( 'DRONA_CORE_VERSION', '1.0.6' );
define( 'DRONA_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'DRONA_CORE_URL', plugin_dir_url( __FILE__ ) );

require DRONA_CORE_DIR . 'inc/fields.php';
require DRONA_CORE_DIR . 'inc/post-types.php';
require DRONA_CORE_DIR . 'inc/settings.php';
require DRONA_CORE_DIR . 'inc/analytics.php';
require DRONA_CORE_DIR . 'inc/leads.php';
require DRONA_CORE_DIR . 'inc/import.php';
require DRONA_CORE_DIR . 'inc/tidy.php';

register_activation_hook( __FILE__, function () {
	drona_register_post_types();
	flush_rewrite_rules();
} );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
