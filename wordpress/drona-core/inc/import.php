<?php
/**
 * Tools → DRONA import: a one-click start. Creates the coaches, camps and
 * pages of the designed site (seed/seed.json), with their photos added to the
 * Media Library from the DRONA theme's assets folder. Safe to run again:
 * anything that already exists (same slug) is left as it is.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_management_page( 'DRONA import', 'DRONA import', 'manage_options', 'drona-import', 'drona_import_page' );
} );

function drona_import_page() {
	$log = null;
	if ( isset( $_POST['drona_import'] ) && check_admin_referer( 'drona_import' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore -- importing ~60 photos
		$log = drona_run_import();
	}
	?>
	<div class="wrap">
		<h1>DRONA import</h1>
		<p>Adds the coaches, camps and pages from the designed site, with their photos. Anything that already exists is skipped, so it's safe to run again.</p>
		<p>Needs the <b>DRONA</b> theme installed (the photos come from its folder).</p>
		<?php if ( $log ) : ?>
			<div class="notice notice-success"><ul style="margin:.6em 0;list-style:disc;padding-left:1.4em">
				<?php foreach ( $log as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?>
			</ul></div>
		<?php endif; ?>
		<form method="post">
			<?php wp_nonce_field( 'drona_import' ); ?>
			<p><button class="button button-primary" name="drona_import" value="1">Import DRONA content</button></p>
		</form>
	</div>
	<?php
}

/** Add a theme image to the Media Library once; returns its attachment ID. */
function drona_import_image( $rel, $alt = '' ) {
	if ( ! $rel ) {
		return 0;
	}
	$rel  = ltrim( $rel, '/' );
	$done = get_option( 'drona_import_media', array() );
	if ( ! empty( $done[ $rel ] ) && get_post( $done[ $rel ] ) ) {
		return (int) $done[ $rel ];
	}
	$file = get_theme_root() . '/drona/' . $rel;
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $file ), 'tmp_name' => $tmp ), 0 );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore
		return 0;
	}
	if ( $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	$done[ $rel ] = $id;
	update_option( 'drona_import_media', $done, false );
	return (int) $id;
}

function drona_import_gallery( $items ) {
	$ids = array();
	foreach ( (array) $items as $it ) {
		$id = drona_import_image( $it['src'] ?? '', $it['alt'] ?? '' );
		if ( $id ) {
			$ids[] = $id;
		}
	}
	return $ids;
}

function drona_existing( $type, $slug ) {
	$p = get_page_by_path( $slug, OBJECT, $type );
	return $p ? $p->ID : 0;
}

/** Bring an imported coach up to date, but only the parts nobody has edited since the import. */
function drona_import_refresh( $id, $c ) {
	$changed = false;
	foreach ( array( 'stats', 'quals' ) as $k ) {
		$was = $c['was'][ $k ] ?? null;
		if ( $was && $was !== $c['meta'][ $k ] && get_post_meta( $id, 'drona_' . $k, true ) === $was ) {
			update_post_meta( $id, 'drona_' . $k, $c['meta'][ $k ] );
			$changed = true;
		}
	}
	$order = $c['was']['order'] ?? null;
	if ( null !== $order && $order !== $c['order'] && (int) get_post_field( 'menu_order', $id ) === $order ) {
		wp_update_post( array( 'ID' => $id, 'menu_order' => $c['order'] ) );
		$changed = true;
	}
	$done = get_option( 'drona_import_media', array() );
	$old  = $done[ $c['was']['photo'] ?? '' ] ?? 0;
	if ( $old && (int) get_post_thumbnail_id( $id ) === (int) $old ) {
		$new = drona_import_image( $c['photo'], $c['photo_alt'] );
		if ( $new ) {
			set_post_thumbnail( $id, $new );
			$changed = true;
		}
	}
	// Photos that arrived after the first import: fill empty slots only.
	if ( ! $old && ! get_post_thumbnail_id( $id ) && ! empty( $c['photo'] ) ) {
		$new = drona_import_image( $c['photo'], $c['photo_alt'] ?? '' );
		if ( $new ) {
			set_post_thumbnail( $id, $new );
			$changed = true;
		}
	}
	if ( ! empty( $c['meta']['photos'] ) && ! get_post_meta( $id, 'drona_photos', true ) ) {
		$ids = drona_import_gallery( $c['meta']['photos'] );
		if ( $ids ) {
			update_post_meta( $id, 'drona_photos', $ids );
			$changed = true;
		}
	}
	return $changed;
}

/**
 * Same for a camp that already exists: a new card photo if the old imported one is still
 * there, and extra hotel photos if nobody has changed that hotel's set.
 */
function drona_import_refresh_camp( $id, $c ) {
	$changed = false;
	$done    = get_option( 'drona_import_media', array() );
	$old     = $done[ $c['was']['image'] ?? '' ] ?? 0;
	if ( $old && (int) get_post_thumbnail_id( $id ) === (int) $old ) {
		$new = drona_import_image( $c['image'], $c['image_alt'] ?? '' );
		if ( $new && (int) $new !== (int) $old ) {
			set_post_thumbnail( $id, $new );
			$changed = true;
		}
	}
	$was_out = $c['was']['excluded'] ?? null;
	if ( $was_out && $was_out !== $c['meta']['excluded'] && get_post_meta( $id, 'drona_excluded', true ) === $was_out ) {
		update_post_meta( $id, 'drona_excluded', $c['meta']['excluded'] );
		$changed = true;
	}
	$was_gallery = array();
	foreach ( $c['was']['gallery'] ?? array() as $src ) {
		$was_gallery[] = (int) ( $done[ $src ] ?? 0 );
	}
	if ( $was_gallery && array_map( 'intval', (array) get_post_meta( $id, 'drona_gallery', true ) ) === $was_gallery ) {
		$ids = drona_import_gallery( $c['meta']['gallery'] ?? array() );
		if ( $ids ) {
			update_post_meta( $id, 'drona_gallery', $ids );
			$changed = true;
		}
	}
	$hotels = get_post_meta( $id, 'drona_hotels', true );
	$fresh  = false;
	foreach ( is_array( $hotels ) ? $hotels : array() as $i => $h ) {
		foreach ( $c['meta']['hotels'] ?? array() as $seed_h ) {
			$have = array_map( 'intval', (array) ( $h['photos'] ?? array() ) );
			if ( ( $seed_h['name'] ?? '' ) !== ( $h['name'] ?? null ) || count( $have ) >= count( $seed_h['photos'] ?? array() ) ) {
				continue;
			}
			$known = array();
			foreach ( $seed_h['photos'] as $ph ) {
				$known[] = (int) ( $done[ $ph['src'] ] ?? 0 );
			}
			if ( array_diff( $have, $known ) ) {
				continue; // the client picked their own photos
			}
			$hotels[ $i ]['photos'] = drona_import_gallery( $seed_h['photos'] );
			$fresh = true;
		}
	}
	if ( $fresh ) {
		update_post_meta( $id, 'drona_hotels', $hotels );
	}
	return $changed || $fresh;
}

function drona_run_import() {
	$seed = json_decode( (string) file_get_contents( DRONA_CORE_DIR . 'seed/seed.json' ), true );
	if ( ! $seed ) {
		return array( 'Could not read seed/seed.json.' );
	}
	$log = array();

	// Pretty links: /coaches/levan/ rather than ?drona_coach=levan
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$log[] = 'Permalinks set to "Post name".';
	}

	foreach ( $seed['pages'] as $pg ) {
		if ( drona_existing( 'page', $pg['slug'] ) ) {
			$log[] = 'Page exists: ' . $pg['title'];
			continue;
		}
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $pg['slug'], 'post_title' => $pg['title'], 'post_content' => '' ) );
		$log[] = 'Page added: ' . $pg['title'];
	}

	$coach_ids = array();
	foreach ( $seed['coaches'] as $c ) {
		$id = drona_existing( 'drona_coach', $c['slug'] );
		if ( $id ) {
			$coach_ids[ $c['slug'] ] = $id;
			$log[] = ( drona_import_refresh( $id, $c ) ? 'Coach updated: ' : 'Coach exists: ' ) . $c['title'];
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => 'drona_coach',
			'post_status'  => 'publish',
			'post_name'    => $c['slug'],
			'post_title'   => $c['title'],
			'post_content' => $c['content'],
			'menu_order'   => $c['order'],
		) );
		if ( is_wp_error( $id ) || ! $id ) {
			$log[] = 'Could not add coach: ' . $c['title'];
			continue;
		}
		$coach_ids[ $c['slug'] ] = $id;
		$meta = $c['meta'];
		$meta['photos'] = drona_import_gallery( $meta['photos'] ?? array() );
		foreach ( $meta as $k => $v ) {
			if ( '' !== $v && array() !== $v ) {
				update_post_meta( $id, 'drona_' . $k, $v );
			}
		}
		$thumb = drona_import_image( $c['photo'] ?? '', $c['photo_alt'] ?? '' );
		if ( $thumb ) {
			set_post_thumbnail( $id, $thumb );
		}
		$log[] = 'Coach added: ' . $c['title'];
	}

	foreach ( $seed['camps'] as $c ) {
		$id = drona_existing( 'drona_camp', $c['slug'] );
		if ( $id ) {
			$log[] = ( drona_import_refresh_camp( $id, $c ) ? 'Camp updated: ' : 'Camp exists: ' ) . $c['title'];
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'   => 'drona_camp',
			'post_status' => 'publish',
			'post_name'   => $c['slug'],
			'post_title'  => $c['title'],
			'menu_order'  => $c['order'],
		) );
		if ( is_wp_error( $id ) || ! $id ) {
			$log[] = 'Could not add camp: ' . $c['title'];
			continue;
		}
		$meta = $c['meta'];
		if ( isset( $meta['gallery'] ) ) {
			$meta['gallery'] = drona_import_gallery( $meta['gallery'] );
		}
		if ( isset( $meta['hotels'] ) ) {
			foreach ( $meta['hotels'] as $i => $h ) {
				$meta['hotels'][ $i ]['photos'] = drona_import_gallery( $h['photos'] ?? array() );
			}
		}
		if ( isset( $meta['crew'] ) ) {
			foreach ( $meta['crew'] as $i => $row ) {
				$meta['crew'][ $i ]['coach'] = $coach_ids[ $row['coach'] ] ?? '';
			}
		}
		foreach ( $meta as $k => $v ) {
			if ( '' !== $v && array() !== $v ) {
				update_post_meta( $id, 'drona_' . $k, $v );
			}
		}
		$thumb = drona_import_image( $c['image'] ?? '', $c['image_alt'] ?? '' );
		if ( $thumb ) {
			set_post_thumbnail( $id, $thumb );
		}
		$log[] = 'Camp added: ' . $c['title'];
	}

	flush_rewrite_rules();
	$log[] = 'Done.';
	return $log;
}
