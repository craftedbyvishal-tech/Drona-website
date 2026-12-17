<?php
/**
 * Leads: the contact form posts to /wp-json/drona/v1/contact.
 * Each message is saved as a Lead (wp-admin → Leads) and emailed to the
 * addresses in Settings → DRONA. Spam guards: a hidden "company" field that
 * people never fill, and at most 5 messages per visitor per 10 minutes.
 */

defined( 'ABSPATH' ) || exit;

function drona_lead_fields() {
	return array(
		'name'     => 'Name',
		'email'    => 'Email',
		'whatsapp' => 'WhatsApp',
		'topic'    => 'About',
		'sport'    => 'Sport',
		'level'    => 'Experience',
		'message'  => 'Message',
		'page'     => 'Sent from',
	);
}

function drona_topic_label( $key ) {
	$topics = array(
		'camp'      => 'A camp',
		'private'   => 'Private coaching',
		'sport'     => 'A sport they\'d like to learn',
		'coach'     => 'Coaching with DRONA',
		'school'    => 'School partnerships',
		'corporate' => 'Corporate partnerships',
		'press'     => 'Press and media',
		'other'     => 'Something else',
	);
	return $topics[ $key ] ?? $key;
}

function drona_level_label( $key ) {
	$levels = array( 'beginner' => 'Complete beginner', 'some' => 'Some experience' );
	return $levels[ $key ] ?? $key;
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'drona/v1', '/contact', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => 'drona_handle_contact',
	) );
} );

function drona_handle_contact( WP_REST_Request $req ) {
	// Honeypot: real people never see or fill this field. Pretend it worked.
	if ( '' !== trim( (string) $req->get_param( 'company' ) ) ) {
		return array( 'ok' => true );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'drona_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		return new WP_Error( 'drona_slow_down', 'Too many messages. Please try again in a few minutes, or WhatsApp us.', array( 'status' => 429 ) );
	}
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );

	$lead = array(
		'name'     => sanitize_text_field( (string) $req->get_param( 'name' ) ),
		'email'    => sanitize_email( (string) $req->get_param( 'email' ) ),
		'whatsapp' => sanitize_text_field( (string) $req->get_param( 'whatsapp' ) ),
		'topic'    => drona_topic_label( sanitize_key( (string) $req->get_param( 'topic' ) ) ),
		'sport'    => sanitize_text_field( (string) $req->get_param( 'sport' ) ),
		'level'    => drona_level_label( sanitize_key( (string) $req->get_param( 'level' ) ) ),
		'message'  => sanitize_textarea_field( (string) $req->get_param( 'message' ) ),
		'page'     => esc_url_raw( (string) $req->get_param( 'page' ) ),
	);

	$errors = array();
	if ( mb_strlen( $lead['name'] ) < 2 ) {
		$errors[] = 'name';
	}
	if ( ! is_email( $lead['email'] ) ) {
		$errors[] = 'email';
	}
	if ( ! preg_match( '/^\+?[0-9 ]{8,16}$/', $lead['whatsapp'] ) ) {
		$errors[] = 'whatsapp';
	}
	if ( mb_strlen( $lead['message'] ) < 10 ) {
		$errors[] = 'message';
	}
	if ( ! $req->get_param( 'consent' ) ) {
		$errors[] = 'consent';
	}
	if ( $errors ) {
		return new WP_Error( 'drona_invalid', 'Please check: ' . implode( ', ', $errors ), array( 'status' => 400, 'fields' => $errors ) );
	}

	$id = wp_insert_post( array(
		'post_type'   => 'drona_lead',
		'post_status' => 'private',
		'post_title'  => $lead['name'] . ' · ' . $lead['topic'],
	), true );
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'drona_save', 'Could not save the message.', array( 'status' => 500 ) );
	}
	foreach ( $lead as $k => $v ) {
		update_post_meta( $id, 'drona_lead_' . $k, $v );
	}

	$sent = drona_email_lead( $id, $lead );
	update_post_meta( $id, 'drona_lead_emailed', $sent ? 'yes' : 'no' );

	return array( 'ok' => true );
}

function drona_email_lead( $id, $lead ) {
	$subject = sprintf( 'New enquiry: %s (%s)', $lead['name'], $lead['topic'] );
	$lines   = array();
	foreach ( drona_lead_fields() as $k => $label ) {
		if ( '' === $lead[ $k ] ) {
			continue;
		}
		$lines[] = 'message' === $k ? "\n" . $label . ":\n" . $lead[ $k ] . "\n" : $label . ': ' . $lead[ $k ];
	}
	$wa = preg_replace( '/\D/', '', $lead['whatsapp'] );
	if ( $wa ) {
		$lines[] = 'Reply on WhatsApp: https://wa.me/' . $wa;
	}
	$lines[] = 'In WordPress: ' . admin_url( 'post.php?post=' . $id . '&action=edit' );

	$headers = array( 'Reply-To: ' . $lead['name'] . ' <' . $lead['email'] . '>' );
	return wp_mail( drona_lead_recipients(), $subject, implode( "\n", $lines ), $headers );
}

/* ---------------------------------------------------------------- admin */

add_action( 'add_meta_boxes_drona_lead', function () {
	remove_meta_box( 'submitdiv', 'drona_lead', 'side' );
	add_meta_box( 'drona_lead_view', 'Message', function ( $post ) {
		echo '<table class="widefat striped" style="border:0"><tbody>';
		foreach ( drona_lead_fields() as $k => $label ) {
			$v = get_post_meta( $post->ID, 'drona_lead_' . $k, true );
			if ( 'email' === $k && $v ) {
				$v = '<a href="mailto:' . esc_attr( $v ) . '">' . esc_html( $v ) . '</a>';
			} elseif ( 'whatsapp' === $k && $v ) {
				$v = '<a href="https://wa.me/' . esc_attr( preg_replace( '/\D/', '', $v ) ) . '" target="_blank" rel="noopener">' . esc_html( $v ) . '</a>';
			} else {
				$v = nl2br( esc_html( $v ) );
			}
			printf( '<tr><th style="width:140px">%s</th><td>%s</td></tr>', esc_html( $label ), $v ); // phpcs:ignore -- escaped above
		}
		printf( '<tr><th>Received</th><td>%s</td></tr>', esc_html( get_the_date( 'j M Y, g:i a', $post ) ) );
		$emailed = get_post_meta( $post->ID, 'drona_lead_emailed', true );
		printf( '<tr><th>Email sent</th><td>%s</td></tr>', 'no' === $emailed ? '<b style="color:#b32d2e">No — WordPress could not send it. Check Settings → DRONA.</b>' : 'Yes' );
		echo '</tbody></table>';
		printf( '<p><a class="button button-link-delete" href="%s">Move to Trash</a></p>', esc_url( get_delete_post_link( $post->ID ) ) );
	}, 'drona_lead', 'normal', 'high' );
} );

/* Leads are read-only: no title editing. */
add_action( 'admin_head-post.php', function () {
	if ( 'drona_lead' === get_post_type() ) {
		echo '<style>#titlediv,#post-body-content{display:none}</style>';
	}
} );

add_filter( 'manage_drona_lead_posts_columns', function ( $cols ) {
	return array(
		'cb'             => $cols['cb'],
		'title'          => 'Lead',
		'drona_email'    => 'Email',
		'drona_whatsapp' => 'WhatsApp',
		'drona_sport'    => 'Sport',
		'drona_date'     => 'Received',
	);
} );
add_action( 'manage_drona_lead_posts_custom_column', function ( $col, $id ) {
	if ( 'drona_date' === $col ) {
		echo esc_html( get_the_date( 'j M Y, g:i a', $id ) );
		return;
	}
	$k = str_replace( 'drona_', '', $col );
	echo esc_html( get_post_meta( $id, 'drona_lead_' . $k, true ) );
}, 10, 2 );

/* Leads are saved as private posts: show them under "All". */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'drona_lead' === $q->get( 'post_type' ) && ! $q->get( 'post_status' ) ) {
		$q->set( 'post_status', array( 'private', 'publish' ) );
	}
} );

/* Unread count on the Leads menu: leads from the last 7 days. */
add_action( 'admin_menu', function () {
	global $menu;
	$recent = get_posts( array(
		'post_type'   => 'drona_lead',
		'post_status' => 'private',
		'numberposts' => 99,
		'fields'      => 'ids',
		'date_query'  => array( array( 'after' => '7 days ago' ) ),
	) );
	if ( ! $recent ) {
		return;
	}
	foreach ( $menu as $i => $item ) {
		if ( 'edit.php?post_type=drona_lead' === $item[2] ) {
			$menu[ $i ][0] .= ' <span class="awaiting-mod">' . count( $recent ) . '</span>';
		}
	}
}, 99 );

/* Export all leads as a spreadsheet (CSV). */
add_action( 'restrict_manage_posts', function ( $type ) {
	if ( 'drona_lead' === $type ) {
		printf( '<a class="button" href="%s" style="margin-left:6px">Download all as CSV</a>', esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=drona_leads_csv' ), 'drona_leads_csv' ) ) );
	}
} );
add_action( 'admin_post_drona_leads_csv', function () {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'drona_leads_csv' ) ) {
		wp_die( 'Not allowed.' );
	}
	$leads = get_posts( array( 'post_type' => 'drona_lead', 'post_status' => array( 'private', 'publish' ), 'numberposts' => -1 ) );
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=drona-leads-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" ); // Excel: read as UTF-8 (₹, names)
	fputcsv( $out, array_merge( array( 'Received' ), array_values( drona_lead_fields() ) ) );
	foreach ( $leads as $l ) {
		$row = array( get_the_date( 'Y-m-d H:i', $l ) );
		foreach ( array_keys( drona_lead_fields() ) as $k ) {
			$v = (string) get_post_meta( $l->ID, 'drona_lead_' . $k, true );
			// A cell starting with = + - @ would run as a formula in Excel.
			$row[] = preg_match( '/^[=+\-@\t\r]/', $v ) ? "'" . $v : $v;
		}
		fputcsv( $out, $row );
	}
	exit;
} );

/* Leads are private by design: don't label every row "— Private". */
add_filter( 'display_post_states', function ( $states, $post ) {
	return 'drona_lead' === $post->post_type ? array() : $states;
}, 10, 2 );
