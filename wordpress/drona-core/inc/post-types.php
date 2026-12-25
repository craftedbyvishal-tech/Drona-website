<?php
/**
 * Coaches, Camps and Leads, and the fields each one has.
 *
 *   Coaches  /coaches/  and  /coaches/{slug}/
 *            Title = full name. Featured image = portrait. Main text = the story.
 *            Order: "Order" box (lower first) — the same order on Home and Coaches.
 *   Camps    /camps/    and  /camps/{slug}/
 *            Title = camp name. Featured image = card photo.
 *            Open camps first, then by start date. Hidden the day after the end date.
 *   Leads    wp-admin only: every contact-form message.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'drona_register_post_types' );

function drona_register_post_types() {
	register_post_type( 'drona_coach', array(
		'labels'        => array(
			'name'               => 'Coaches',
			'singular_name'      => 'Coach',
			'add_new'            => 'Add coach',
			'add_new_item'       => 'Add a coach',
			'edit_item'          => 'Edit coach',
			'new_item'           => 'New coach',
			'view_item'          => 'View profile',
			'all_items'          => 'All coaches',
			'search_items'       => 'Search coaches',
			'not_found'          => 'No coaches yet.',
			'featured_image'     => 'Portrait',
			'set_featured_image' => 'Set portrait',
			'remove_featured_image' => 'Remove portrait',
		),
		'public'        => true,
		'has_archive'   => 'coaches',
		'rewrite'       => array( 'slug' => 'coaches', 'with_front' => false ),
		'menu_icon'     => 'dashicons-groups',
		'menu_position' => 20,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'revisions' ),
		'show_in_rest'  => true,
	) );

	register_post_type( 'drona_camp', array(
		'labels'        => array(
			'name'               => 'Camps',
			'singular_name'      => 'Camp',
			'add_new'            => 'Add camp',
			'add_new_item'       => 'Add a camp',
			'edit_item'          => 'Edit camp',
			'new_item'           => 'New camp',
			'view_item'          => 'View camp',
			'all_items'          => 'All camps',
			'search_items'       => 'Search camps',
			'not_found'          => 'No camps yet.',
			'featured_image'     => 'Card photo',
			'set_featured_image' => 'Set card photo',
			'remove_featured_image' => 'Remove card photo',
		),
		'public'        => true,
		'has_archive'   => 'camps',
		'rewrite'       => array( 'slug' => 'camps', 'with_front' => false ),
		'menu_icon'     => 'dashicons-palmtree',
		'menu_position' => 21,
		// No block editor: a camp page is built from the fields below.
		'supports'      => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
		'show_in_rest'  => false,
	) );

	register_post_type( 'drona_lead', array(
		'labels'          => array(
			'name'          => 'Leads',
			'singular_name' => 'Lead',
			'edit_item'     => 'Lead',
			'all_items'     => 'All leads',
			'search_items'  => 'Search leads',
			'not_found'     => 'No leads yet. Contact-form messages appear here.',
		),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 22,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}

/* Coaches use the classic editor for the story: one plain text box, no blocks. */
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) {
	return in_array( $type, array( 'drona_coach', 'drona_camp', 'drona_lead' ), true ) ? false : $use;
}, 10, 2 );

add_filter( 'enter_title_here', function ( $text, $post ) {
	if ( 'drona_coach' === $post->post_type ) {
		return 'Full name, e.g. Levan Eristavi';
	}
	if ( 'drona_camp' === $post->post_type ) {
		return 'Camp name, e.g. Gudauri Ski Camp';
	}
	return $text;
}, 10, 2 );

add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'drona_coach' === $post->post_type ) {
		echo '<h2 style="padding:16px 0 4px;font-size:15px;font-weight:600">Story <span style="font-weight:400;color:#646970">— the paragraphs under the story heading on the profile. Leave a blank line between paragraphs.</span></h2>';
	}
} );

/* ---------------------------------------------------------------- fields */

add_filter( 'drona_boxes', function ( $boxes, $type ) {
	if ( 'drona_coach' === $type ) {
		return drona_coach_boxes();
	}
	if ( 'drona_camp' === $type ) {
		return drona_camp_boxes();
	}
	return $boxes;
}, 10, 2 );

function drona_coach_boxes() {
	return array(
		array(
			'id'     => 'coach_card',
			'title'  => 'Card — on the homepage, the Coaches page and other profiles',
			'intro'  => 'Set the <b>Portrait</b> in the right-hand column. Its "Alternative text" (in the Media Library) is used as the photo description. The <b>Order</b> box on the right sets the order coaches appear in (lower numbers first).',
			'fields' => array(
				array( 'key' => 'first', 'label' => 'First name', 'help' => 'Used in "Train with …". E.g. Levan.' ),
				array( 'key' => 'sport', 'label' => 'Sport', 'placeholder' => 'Ski', 'help' => 'The sport tile on Home opens this coach when no camp is open. Use: Ski, Surf, Freediving, Sailing, Kitesurf, Snowboard, Bouldering or Equestrian.' ),
				array( 'key' => 'country', 'label' => 'Country', 'placeholder' => 'Georgia' ),
				array( 'key' => 'line', 'label' => 'Card line', 'type' => 'textarea', 'rows' => 2, 'help' => 'One or two sentences under the name on the card.' ),
				array( 'key' => 'learn', 'label' => 'What you can learn with them (optional)', 'type' => 'textarea', 'rows' => 2 ),
				array( 'key' => 'card_photo', 'label' => 'Card photo (optional)', 'type' => 'image', 'help' => 'Only if the card should use a different photo from the portrait.' ),
			),
		),
		array(
			'id'     => 'coach_profile',
			'title'  => 'Profile page',
			'fields' => array(
				array( 'key' => 'badge', 'label' => 'Role line', 'placeholder' => 'Co-founder, Project Caucasus', 'wide' => true ),
				array( 'key' => 'hero', 'label' => 'Intro line', 'type' => 'textarea', 'rows' => 2, 'help' => 'The sentence beside the portrait at the top of the profile.' ),
				array( 'key' => 'stats', 'label' => 'Facts', 'type' => 'repeater', 'add' => 'Add a fact', 'help' => 'Shown in one list with the Qualifications. Use the same labels for every coach: Experience, Achievements, Has coached.', 'fields' => array(
					array( 'key' => 'value', 'label' => 'Fact', 'placeholder' => '10+ years in Japan, Switzerland and Georgia' ),
					array( 'key' => 'label', 'label' => 'Label', 'placeholder' => 'Experience' ),
				) ),
				array( 'key' => 'quals', 'label' => 'Qualifications', 'type' => 'lines', 'rows' => 4, 'help' => 'One per line.' ),
				array( 'key' => 'story_label', 'label' => 'Story label', 'type' => 'select', 'options' => array( 'His story' => 'His story', 'Her story' => 'Her story', 'Their story' => 'Their story', 'The story' => 'The story' ) ),
				array( 'key' => 'story_heading', 'label' => 'Story heading', 'placeholder' => 'Ten years of coaching, three countries.' ),
				array( 'key' => 'photos', 'label' => 'Story photos', 'type' => 'gallery', 'help' => 'Action photos beside the story. Drag to reorder.' ),
			),
		),
		drona_seo_box(),
	);
}

function drona_camp_boxes() {
	return array(
		array(
			'id'     => 'camp_card',
			'title'  => 'Camp card and status',
			'intro'  => 'Set the <b>Card photo</b> in the right-hand column. A <b>Coming soon</b> camp shows only photo, place and name, with a "Notify me" WhatsApp link; it has no page of its own. Save as <b>Draft</b> to hide a camp completely.',
			'fields' => array(
				array( 'key' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => array( 'open' => 'Waitlist open', 'soon' => 'Coming soon' ) ),
				array( 'key' => 'sport', 'label' => 'Sport', 'placeholder' => 'Ski', 'help' => 'While this camp is open, the sport tile on Home opens it. Use: Ski, Surf, Freediving, Sailing, Kitesurf, Snowboard, Bouldering or Equestrian.' ),
				array( 'key' => 'where', 'label' => 'Where', 'placeholder' => 'Gudauri, Georgia' ),
				array( 'key' => 'when', 'label' => 'When (as shown)', 'placeholder' => 'February 2027' ),
				array( 'key' => 'start_date', 'label' => 'Start date (for sorting)', 'type' => 'date' ),
				array( 'key' => 'end_date', 'label' => 'End date (hidden the day after)', 'type' => 'date' ),
				array( 'key' => 'length', 'label' => 'Length', 'placeholder' => '12 days · 11 nights' ),
				array( 'key' => 'coach_line', 'label' => 'Coach (card)', 'placeholder' => 'Levan Eristavi & team' ),
				array( 'key' => 'level', 'label' => 'Level', 'placeholder' => 'Beginner & Beginner Advanced' ),
				array( 'key' => 'price_from', 'label' => 'Price from, per person', 'placeholder' => '₹ 3,85,000' ),
			),
		),
		array(
			'id'     => 'camp_head',
			'title'  => 'Camp page — top',
			'intro'  => 'Everything from here down is for <b>Waitlist open</b> camps. Any section left empty is left off the page.',
			'fields' => array(
				array( 'key' => 'headline', 'label' => 'Headline', 'placeholder' => 'From first turns to parallel skiing.', 'wide' => true ),
				array( 'key' => 'intro', 'label' => 'Intro', 'type' => 'textarea', 'rows' => 3 ),
				array( 'key' => 'wa_name', 'label' => 'Name in WhatsApp messages', 'placeholder' => 'the Gudauri Ski Camp', 'help' => 'Pre-fills "I\'d like to book …". Defaults to the camp name.' ),
				array( 'key' => 'facts', 'label' => 'Key facts', 'type' => 'repeater', 'add' => 'Add a fact', 'fields' => array(
					array( 'key' => 'label', 'label' => 'Label', 'placeholder' => 'Training' ),
					array( 'key' => 'value', 'label' => 'Value', 'placeholder' => '9 training days' ),
				) ),
				array( 'key' => 'gallery', 'label' => 'Photo slideshow', 'type' => 'gallery' ),
			),
		),
		array(
			'id'     => 'camp_body',
			'title'  => 'Camp page — sections',
			'fields' => array(
				array( 'key' => 'highlights_h', 'label' => 'Highlights heading', 'placeholder' => 'Nine days on snow, properly coached.', 'wide' => true ),
				array( 'key' => 'highlights', 'label' => 'Highlights', 'type' => 'repeater', 'add' => 'Add a highlight', 'fields' => array(
					array( 'key' => 'value', 'label' => 'Big value', 'placeholder' => '1:4' ),
					array( 'key' => 'label', 'label' => 'Text', 'placeholder' => 'maximum coach-to-participant ratio' ),
				) ),
				array( 'key' => 'programme_h', 'label' => 'Programme heading', 'wide' => true ),
				array( 'key' => 'programme', 'label' => 'Programme text', 'type' => 'textarea', 'rows' => 4 ),
				array( 'key' => 'learn', 'label' => 'What you\'ll learn', 'type' => 'lines', 'help' => 'One per line.' ),
				array( 'key' => 'days_h', 'label' => 'Training plan heading', 'placeholder' => 'Twelve days, step by step.', 'wide' => true ),
				array( 'key' => 'days', 'label' => 'Day by day', 'type' => 'repeater', 'add' => 'Add a day', 'fields' => array(
					array( 'key' => 'label', 'label' => 'Day', 'placeholder' => 'Day 1 · Monday' ),
					array( 'key' => 'title', 'label' => 'Title', 'placeholder' => 'Arrival' ),
					array( 'key' => 'text', 'label' => 'What happens', 'type' => 'textarea', 'rows' => 2 ),
				) ),
				array( 'key' => 'schedule_h', 'label' => 'Daily schedule heading', 'placeholder' => 'Two sessions on snow, every training day.', 'wide' => true ),
				array( 'key' => 'schedule', 'label' => 'Daily schedule', 'type' => 'repeater', 'add' => 'Add a time slot', 'fields' => array(
					array( 'key' => 'time', 'label' => 'Time', 'placeholder' => '10:30 – 1:00' ),
					array( 'key' => 'label', 'label' => 'What', 'placeholder' => 'Morning training' ),
				) ),
				array( 'key' => 'coaches_h', 'label' => 'Coaches heading', 'placeholder' => 'Four coaches. International experience.', 'wide' => true ),
				array( 'key' => 'coaches_lead', 'label' => 'Coaches intro', 'type' => 'textarea', 'rows' => 2 ),
				array( 'key' => 'crew', 'label' => 'Coaches on this camp', 'type' => 'repeater', 'add' => 'Add a coach', 'help' => 'Pick from Coaches. Role and text are optional: left empty, the coach\'s first qualification and card line are used. This camp then shows on each coach\'s profile.', 'fields' => array(
					array( 'key' => 'coach', 'label' => 'Coach', 'type' => 'post', 'post_type' => 'drona_coach' ),
					array( 'key' => 'role', 'label' => 'Role on this camp', 'placeholder' => 'BASI Level 4 – Teach & Technical' ),
					array( 'key' => 'text', 'label' => 'Short bio', 'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'quals', 'label' => 'Extra qualifications line', 'placeholder' => 'Additional qualification: UKSS Level 1.' ),
				) ),
				array( 'key' => 'coaches_note', 'label' => 'Note under the coaches', 'type' => 'textarea', 'rows' => 2 ),
				array( 'key' => 'location_h', 'label' => 'Location heading', 'placeholder' => 'Gudauri, Georgia.', 'wide' => true ),
				array( 'key' => 'location', 'label' => 'Location text', 'type' => 'textarea', 'rows' => 3 ),
				array( 'key' => 'stay_h', 'label' => 'Accommodation heading', 'placeholder' => 'Two hotels. Shared or private coaching.', 'wide' => true ),
				array( 'key' => 'hotels', 'label' => 'Hotels and packages', 'type' => 'repeater', 'add' => 'Add a hotel', 'help' => 'Visitors pick one option; the price and their pick go into the WhatsApp booking message.', 'fields' => array(
					array( 'key' => 'tier', 'label' => 'Package name', 'placeholder' => 'Standard package' ),
					array( 'key' => 'name', 'label' => 'Hotel', 'placeholder' => 'Skio Hotel' ),
					array( 'key' => 'text', 'label' => 'Description', 'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'options', 'label' => 'Options and prices', 'type' => 'lines', 'rows' => 2, 'help' => 'One per line: <code>Shared | ₹ 3,85,000</code>' ),
					array( 'key' => 'photos', 'label' => 'Hotel photos', 'type' => 'gallery' ),
				) ),
				array( 'key' => 'stay_note', 'label' => 'Note under accommodation', 'type' => 'textarea', 'rows' => 2 ),
				array( 'key' => 'included_h', 'label' => 'What\'s included heading', 'placeholder' => 'Everything on the mountain.', 'wide' => true ),
				array( 'key' => 'included', 'label' => 'Included', 'type' => 'lines', 'rows' => 6, 'help' => 'One per line.' ),
				array( 'key' => 'excluded', 'label' => 'Not included', 'type' => 'lines', 'rows' => 4, 'help' => 'One per line.' ),
				array( 'key' => 'faq_h', 'label' => 'Questions heading', 'placeholder' => 'Fair questions.', 'wide' => true ),
				array( 'key' => 'faq', 'label' => 'Questions', 'type' => 'repeater', 'add' => 'Add a question', 'fields' => array(
					array( 'key' => 'q', 'label' => 'Question', 'wide' => true ),
					array( 'key' => 'a', 'label' => 'Answer', 'type' => 'textarea', 'rows' => 2 ),
				) ),
			),
		),
		drona_seo_box(),
	);
}

function drona_seo_box() {
	return array(
		'id'       => 'seo',
		'title'    => 'Search engines',
		'context'  => 'normal',
		'priority' => 'low',
		'fields'   => array(
			array( 'key' => 'seo_title', 'label' => 'Page title', 'wide' => true, 'help' => 'The title in the browser tab and on Google. Left empty: the name followed by "| DRONA".' ),
			array( 'key' => 'seo_desc', 'label' => 'Description', 'type' => 'textarea', 'rows' => 2, 'help' => 'One or two sentences for Google.' ),
		),
	);
}

/* ---------------------------------------------------------------- queries */

/** Published coaches in their set order. */
function drona_coaches( $exclude = 0 ) {
	return get_posts( array(
		'post_type'   => 'drona_coach',
		'numberposts' => -1,
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'exclude'     => $exclude ? array( $exclude ) : array(),
	) );
}

/** Published camps still on: open first, then by start date. */
function drona_camps( $status = '' ) {
	$today = current_time( 'Y-m-d' );
	$camps = array_filter( get_posts( array(
		'post_type'   => 'drona_camp',
		'numberposts' => -1,
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
	) ), function ( $c ) use ( $today, $status ) {
		$end = drona_get( 'end_date', $c );
		if ( $end && $end < $today ) {
			return false;
		}
		return ! $status || drona_camp_status( $c ) === $status;
	} );
	usort( $camps, function ( $a, $b ) {
		$sa = 'open' === drona_camp_status( $a ) ? 0 : 1;
		$sb = 'open' === drona_camp_status( $b ) ? 0 : 1;
		if ( $sa !== $sb ) {
			return $sa - $sb;
		}
		$da = drona_get( 'start_date', $a ) ?: '9999';
		$db = drona_get( 'start_date', $b ) ?: '9999';
		return strcmp( $da, $db ) ?: ( $a->menu_order - $b->menu_order );
	} );
	return array_values( $camps );
}

function drona_camp_status( $camp ) {
	return drona_get( 'status', $camp ) === 'soon' ? 'soon' : 'open';
}

/** Open camps a coach is on (from each camp's "Coaches on this camp"). */
function drona_camps_for_coach( $coach_id ) {
	return array_values( array_filter( drona_camps( 'open' ), function ( $camp ) use ( $coach_id ) {
		foreach ( drona_get_list( 'crew', $camp ) as $row ) {
			if ( (int) ( $row['coach'] ?? 0 ) === (int) $coach_id ) {
				return true;
			}
		}
		return false;
	} ) );
}

/* A coming-soon camp has no page: send visitors to the camps list. */
add_action( 'template_redirect', function () {
	if ( is_singular( 'drona_camp' ) && 'soon' === drona_camp_status( get_queried_object() ) && ! current_user_can( 'edit_posts' ) ) {
		wp_safe_redirect( get_post_type_archive_link( 'drona_camp' ), 302 );
		exit;
	}
} );

/* ---------------------------------------------------------------- admin list columns */

add_filter( 'manage_drona_camp_posts_columns', function ( $cols ) {
	return array(
		'cb'           => $cols['cb'],
		'title'        => 'Camp',
		'drona_status' => 'Status',
		'drona_where'  => 'Where',
		'drona_when'   => 'When',
		'drona_price'  => 'From',
		'date'         => $cols['date'],
	);
} );
add_action( 'manage_drona_camp_posts_custom_column', function ( $col, $id ) {
	$map = array( 'drona_where' => 'where', 'drona_when' => 'when', 'drona_price' => 'price_from' );
	if ( 'drona_status' === $col ) {
		echo 'open' === drona_camp_status( $id ) ? '<b>Waitlist open</b>' : 'Coming soon';
		$end = drona_get( 'end_date', $id );
		if ( $end && $end < current_time( 'Y-m-d' ) ) {
			echo '<br><span style="color:#b32d2e">Ended: hidden</span>';
		}
	} elseif ( isset( $map[ $col ] ) ) {
		echo esc_html( drona_get( $map[ $col ], $id ) );
	}
}, 10, 2 );

add_filter( 'manage_drona_coach_posts_columns', function ( $cols ) {
	return array(
		'cb'           => $cols['cb'],
		'drona_photo'  => '',
		'title'        => 'Coach',
		'drona_sport'  => 'Sport',
		'drona_order'  => 'Order',
		'date'         => $cols['date'],
	);
} );
add_action( 'manage_drona_coach_posts_custom_column', function ( $col, $id ) {
	if ( 'drona_photo' === $col ) {
		echo get_the_post_thumbnail( $id, array( 48, 48 ), array( 'style' => 'border-radius:50%;object-fit:cover;width:48px;height:48px' ) );
	} elseif ( 'drona_sport' === $col ) {
		echo esc_html( trim( drona_get( 'sport', $id ) . ' · ' . drona_get( 'country', $id ), ' ·' ) );
	} elseif ( 'drona_order' === $col ) {
		echo (int) get_post_field( 'menu_order', $id );
	}
}, 10, 2 );
add_action( 'admin_head', function () {
	echo '<style>.column-drona_photo{width:56px}.column-drona_order{width:60px}</style>';
} );

/* Admin list of coaches in their real order. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'drona_coach' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
} );

/* "Camp published. View camp" rather than "Post published. View post". */
add_filter( 'post_updated_messages', function ( $messages ) {
	foreach ( array( 'drona_coach' => array( 'Coach', 'profile' ), 'drona_camp' => array( 'Camp', 'camp' ) ) as $type => $w ) {
		$post = get_post();
		$view = $post ? ' <a href="' . esc_url( get_permalink( $post ) ) . '">View ' . $w[1] . '</a>' : '';
		$messages[ $type ] = array(
			1  => $w[0] . ' updated.' . $view,
			4  => $w[0] . ' updated.',
			6  => $w[0] . ' published.' . $view,
			7  => $w[0] . ' saved.',
			8  => $w[0] . ' submitted.',
			10 => $w[0] . ' draft updated.',
		);
	}
	return $messages;
} );
