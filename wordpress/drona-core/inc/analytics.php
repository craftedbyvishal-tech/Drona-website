<?php
/**
 * Google Analytics 4. Add the Measurement ID in Settings → DRONA; left empty, nothing loads.
 * Signed-in editors and admins are not counted. Events (js/analytics.js) never carry
 * names, phone numbers, emails or message text.
 */

defined( 'ABSPATH' ) || exit;

/** "G-XXXXXXXXXX", or '' when it's missing or malformed. */
function drona_ga_id( $v = null ) {
	$id = strtoupper( trim( (string) ( null === $v ? get_option( 'drona_ga_id', '' ) : $v ) ) );
	return preg_match( '/^G-[A-Z0-9]{6,14}$/', $id ) ? $id : '';
}

add_action( 'admin_init', function () {
	register_setting( 'drona', 'drona_ga_id', array(
		'type'              => 'string',
		'sanitize_callback' => function ( $v ) {
			$id = drona_ga_id( (string) $v );
			if ( ! $id && '' !== trim( (string) $v ) ) {
				add_settings_error( 'drona_ga_id', 'drona_ga_id', 'That is not a Google Analytics Measurement ID. It starts with "G-", for example G-AB12CD34EF.' );
				return get_option( 'drona_ga_id', '' );
			}
			return $id;
		},
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$id = drona_ga_id();
	if ( ! $id || current_user_can( 'edit_posts' ) || is_preview() ) {
		return;
	}
	wp_enqueue_script( 'drona-gtag', 'https://www.googletagmanager.com/gtag/js?id=' . $id, array(), null, array( 'strategy' => 'async' ) );
	wp_add_inline_script( 'drona-gtag', sprintf(
		"window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%s',{allow_google_signals:false,allow_ad_personalization_signals:false});",
		esc_js( $id )
	), 'before' );
	wp_enqueue_script( 'drona-analytics', DRONA_CORE_URL . 'js/analytics.js', array(), DRONA_CORE_VERSION, true );
}, 30 );
