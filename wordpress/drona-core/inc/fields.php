<?php
/**
 * A small meta-box framework: each post type declares boxes of fields
 * (see post-types.php) and this file draws, saves and reads them.
 *
 * Field types
 *   text, textarea, date, select (options), image (one attachment ID),
 *   gallery (attachment IDs), lines (one item per line, stored as an array),
 *   post (pick one post of `post_type`), repeater (rows of sub-fields).
 *
 * Values are stored as post meta "drona_{key}". Read them with drona_get().
 */

defined( 'ABSPATH' ) || exit;

/** Every box for a post type, from the `drona_boxes` filter. */
function drona_boxes( $post_type ) {
	return apply_filters( 'drona_boxes', array(), $post_type );
}

/** A field's stored value, with a sensible empty value per type. */
function drona_get( $key, $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$v = get_post_meta( $post->ID, 'drona_' . $key, true );
	return $v;
}

/** Lines/repeater/gallery values are arrays; make sure we always get one. */
function drona_get_list( $key, $post = null ) {
	$v = drona_get( $key, $post );
	return is_array( $v ) ? $v : array();
}

add_action( 'add_meta_boxes', function ( $post_type ) {
	foreach ( drona_boxes( $post_type ) as $box ) {
		add_meta_box(
			'drona_' . $box['id'],
			$box['title'],
			'drona_render_box',
			$post_type,
			$box['context'] ?? 'normal',
			$box['priority'] ?? 'high',
			array( 'box' => $box )
		);
	}
} );

function drona_render_box( $post, $args ) {
	$box = $args['args']['box'];
	wp_nonce_field( 'drona_save', 'drona_nonce' );
	if ( ! empty( $box['intro'] ) ) {
		echo '<p class="drona-intro">' . wp_kses_post( $box['intro'] ) . '</p>';
	}
	echo '<div class="drona-fields">';
	foreach ( $box['fields'] as $f ) {
		$value = get_post_meta( $post->ID, 'drona_' . $f['key'], true );
		drona_render_field( $f, $value, 'drona[' . $f['key'] . ']', 'drona-' . $f['key'] );
	}
	echo '</div>';
}

function drona_render_field( $f, $value, $name, $id ) {
	$type  = $f['type'] ?? 'text';
	$wide  = in_array( $type, array( 'textarea', 'lines', 'repeater', 'gallery' ), true ) || ! empty( $f['wide'] );
	printf( '<div class="drona-field drona-field--%s%s">', esc_attr( $type ), $wide ? ' drona-field--wide' : '' );
	printf( '<label class="drona-label" for="%s">%s</label>', esc_attr( $id ), esc_html( $f['label'] ) );

	switch ( $type ) {
		case 'textarea':
			printf( '<textarea id="%s" name="%s" rows="%d" class="widefat" placeholder="%s">%s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) ( $f['rows'] ?? 3 ), esc_attr( $f['placeholder'] ?? '' ), esc_textarea( (string) $value ) );
			break;

		case 'lines':
			$text = is_array( $value ) ? implode( "\n", $value ) : (string) $value;
			printf( '<textarea id="%s" name="%s" rows="%d" class="widefat" placeholder="%s">%s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) ( $f['rows'] ?? 5 ), esc_attr( $f['placeholder'] ?? '' ), esc_textarea( $text ) );
			break;

		case 'select':
			printf( '<select id="%s" name="%s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $f['options'] as $k => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( (string) $value, (string) $k, false ), esc_html( $label ) );
			}
			echo '</select>';
			break;

		case 'date':
			printf( '<input type="date" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
			break;

		case 'post':
			$posts = get_posts( array( 'post_type' => $f['post_type'], 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC', 'post_status' => array( 'publish', 'draft', 'private' ) ) );
			printf( '<select id="%s" name="%s"><option value="">Choose…</option>', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $posts as $p ) {
				printf( '<option value="%d"%s>%s</option>', $p->ID, selected( (int) $value, $p->ID, false ), esc_html( $p->post_title ) );
			}
			echo '</select>';
			break;

		case 'image':
		case 'gallery':
			$ids   = array_filter( array_map( 'absint', is_array( $value ) ? $value : explode( ',', (string) $value ) ) );
			$multi = 'gallery' === $type;
			printf( '<div class="drona-media" data-multiple="%d">', $multi ? 1 : 0 );
			printf( '<input type="hidden" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $name ), esc_attr( implode( ',', $ids ) ) );
			echo '<ul class="drona-media__list">';
			foreach ( $ids as $aid ) {
				$thumb = wp_get_attachment_image( $aid, 'thumbnail' );
				printf( '<li data-id="%d">%s<button type="button" class="drona-media__remove" aria-label="Remove">×</button></li>', $aid, $thumb ? $thumb : '#' . $aid );
			}
			echo '</ul>';
			printf( '<button type="button" class="button drona-media__add">%s</button>', $multi ? 'Add photos' : 'Choose photo' );
			echo '</div>';
			break;

		case 'repeater':
			$rows = is_array( $value ) ? $value : array();
			printf( '<div class="drona-repeater" data-name="%s">', esc_attr( $name ) );
			echo '<div class="drona-repeater__rows">';
			foreach ( array_values( $rows ) as $i => $row ) {
				drona_render_row( $f, $row, $name, $i );
			}
			echo '</div>';
			echo '<template class="drona-repeater__tpl">';
			drona_render_row( $f, array(), $name, '__i__' );
			echo '</template>';
			printf( '<button type="button" class="button drona-repeater__add">+ %s</button>', esc_html( $f['add'] ?? 'Add row' ) );
			echo '</div>';
			break;

		default:
			printf( '<input type="text" id="%s" name="%s" value="%s" class="widefat" placeholder="%s">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ), esc_attr( $f['placeholder'] ?? '' ) );
	}

	if ( ! empty( $f['help'] ) ) {
		echo '<p class="description">' . wp_kses_post( $f['help'] ) . '</p>';
	}
	echo '</div>';
}

function drona_render_row( $f, $row, $name, $i ) {
	echo '<div class="drona-row">';
	echo '<div class="drona-row__tools"><span class="drona-row__handle" title="Drag to reorder">⋮⋮</span><button type="button" class="button-link drona-row__up" aria-label="Move up">↑</button><button type="button" class="button-link drona-row__down" aria-label="Move down">↓</button><button type="button" class="button-link button-link-delete drona-row__remove">Remove</button></div>';
	echo '<div class="drona-row__fields">';
	foreach ( $f['fields'] as $sub ) {
		$v = $row[ $sub['key'] ] ?? '';
		drona_render_field( $sub, $v, $name . '[' . $i . '][' . $sub['key'] . ']', 'drona-' . $f['key'] . '-' . $i . '-' . $sub['key'] );
	}
	echo '</div></div>';
}

/* ---------------------------------------------------------------- saving */

function drona_clean_value( $f, $raw ) {
	$type = $f['type'] ?? 'text';
	switch ( $type ) {
		case 'textarea':
			return sanitize_textarea_field( wp_unslash( (string) $raw ) );
		case 'lines':
			$lines = preg_split( '/\r\n|\r|\n/', wp_unslash( (string) $raw ) );
			return array_values( array_filter( array_map( 'sanitize_text_field', $lines ), 'strlen' ) );
		case 'select':
			$raw = sanitize_text_field( wp_unslash( (string) $raw ) );
			return array_key_exists( $raw, $f['options'] ) ? $raw : (string) array_key_first( $f['options'] );
		case 'date':
			$raw = sanitize_text_field( wp_unslash( (string) $raw ) );
			return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
		case 'post':
		case 'image':
			return absint( $raw ) ?: '';
		case 'gallery':
			return array_values( array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
		case 'repeater':
			$rows = array();
			foreach ( (array) $raw as $k => $row ) {
				if ( '__i__' === $k || ! is_array( $row ) ) {
					continue;
				}
				$clean = array();
				$empty = true;
				foreach ( $f['fields'] as $sub ) {
					$clean[ $sub['key'] ] = drona_clean_value( $sub, $row[ $sub['key'] ] ?? '' );
					if ( ! empty( $clean[ $sub['key'] ] ) ) {
						$empty = false;
					}
				}
				if ( ! $empty ) {
					$rows[] = $clean;
				}
			}
			return $rows;
		default:
			return sanitize_text_field( wp_unslash( (string) $raw ) );
	}
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( ! isset( $_POST['drona_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['drona_nonce'] ), 'drona_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$input = isset( $_POST['drona'] ) && is_array( $_POST['drona'] ) ? $_POST['drona'] : array(); // phpcs:ignore -- cleaned per field below
	foreach ( drona_boxes( $post->post_type ) as $box ) {
		foreach ( $box['fields'] as $f ) {
			$value = drona_clean_value( $f, $input[ $f['key'] ] ?? '' );
			if ( '' === $value || array() === $value ) {
				delete_post_meta( $post_id, 'drona_' . $f['key'] );
			} else {
				update_post_meta( $post_id, 'drona_' . $f['key'], $value );
			}
		}
	}
}, 10, 2 );

/* ---------------------------------------------------------------- admin assets */

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! drona_boxes( $screen->post_type ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'jquery-ui-sortable' );
	wp_enqueue_style( 'drona-admin', DRONA_CORE_URL . 'assets/admin.css', array(), DRONA_CORE_VERSION );
	wp_enqueue_script( 'drona-admin', DRONA_CORE_URL . 'assets/admin.js', array( 'jquery', 'jquery-ui-sortable' ), DRONA_CORE_VERSION, true );
} );
