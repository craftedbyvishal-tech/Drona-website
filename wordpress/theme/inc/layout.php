<?php
/**
 * Page shell: the same header, footer, mobile bar and WhatsApp button as
 * the static site (_src/build.py), around a body.
 *
 * Page settings ($meta) are the static site's: title, desc, head, noindex,
 * chrome ("light"), bar ("default" | "listing" | "book" | "none"), book_wa, price.
 */

defined( 'ABSPATH' ) || exit;

/** Draw a whole page: header, the body callback, footer. */
function drona_render( $route, $meta, $body ) {
	$GLOBALS['drona_route'] = $route;
	$GLOBALS['drona_meta']  = $meta;
	get_header();
	is_callable( $body ) ? call_user_func( $body ) : print( $body ); // phpcs:ignore
	get_footer();
}

function drona_meta( $key, $default = '' ) {
	return $GLOBALS['drona_meta'][ $key ] ?? $default;
}

/** Settings of a page fragment exported from _src/pages (parts/meta.php). */
function drona_part_meta( $name ) {
	static $all = null;
	if ( null === $all ) {
		$f   = DRONA_DIR . '/parts/meta.php';
		$all = file_exists( $f ) ? include $f : array();
	}
	return $all[ $name ] ?? array( 'title' => wp_get_document_title() );
}

/** Include an exported fragment (parts/{name}.php). */
function drona_part( $name ) {
	$f = DRONA_DIR . '/parts/' . $name . '.php';
	if ( file_exists( $f ) ) {
		include $f;
		return true;
	}
	return false;
}

/** Render an exported page fragment with its own settings. */
function drona_render_part( $route, $name ) {
	drona_render( $route, drona_part_meta( $name ), function () use ( $name ) {
		drona_part( $name );
	} );
}

add_filter( 'pre_get_document_title', function ( $title ) {
	$t = drona_meta( 'title' );
	return $t ? wp_strip_all_tags( html_entity_decode( $t ) ) : $title;
} );

add_action( 'wp_head', function () {
	if ( ! isset( $GLOBALS['drona_meta'] ) ) {
		return;
	}
	$desc = drona_meta( 'desc' );
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( html_entity_decode( $desc ) ) ) );
	}
	echo '<meta name="theme-color" content="#151515">' . "\n";
	if ( drona_meta( 'noindex' ) ) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
	// Exported page settings carry static-site paths ("/assets/…" preloads, "/" in JSON-LD).
	$head = preg_replace( '#(?<=["\'])/(assets|vendor)/#', DRONA_URI . '/$1/', (string) drona_meta( 'head' ) );
	echo $head; // phpcs:ignore -- trusted: preloads and JSON-LD from the theme's own templates
}, 2 );

/** The top bar and menu, with the current section marked. */
function drona_top() {
	ob_start();
	drona_part( 'partial-top' );
	$top   = ob_get_clean();
	$route = $GLOBALS['drona_route'] ?? '';
	$home  = esc_url( home_url( '/' ) );
	if ( '/' === $route ) {
		$top = preg_replace( '#<a class="nav__link" href="' . preg_quote( $home, '#' ) . '">#', '<a class="nav__link" href="' . $home . '" aria-current="page">', $top, 1 );
	} else {
		foreach ( array( '/coaches/', '/camps/', '/edu/', '/about/', '/contact/' ) as $sec ) {
			if ( 0 === strpos( $route, $sec ) ) {
				$href = esc_url( home_url( $sec ) );
				$top  = preg_replace( '#<a class="nav__link" href="' . preg_quote( $href, '#' ) . '">#', '<a class="nav__link" href="' . $href . '" aria-current="page">', $top, 1 );
				break;
			}
		}
	}
	echo $top; // phpcs:ignore -- theme markup
}

/** Mobile sticky bar after the hero (same three kinds as the static site). */
function drona_bar() {
	$kind = drona_meta( 'bar', 'default' );
	if ( 'none' === $kind ) {
		return;
	}
	if ( 'book' === $kind ) {
		?>
<!-- Mobile: booking bar after the hero -->
<div class="sticky-cta" data-sticky-cta aria-hidden="true">
  <div class="book-bar">
    <span class="book-bar__price"><small data-pick-label="Selected">From</small><span data-pick-price><?php echo esc_html( drona_meta( 'price' ) ); ?></span></span>
    <a class="btn btn--sm" href="https://wa.me/<?php echo esc_attr( DRONA_WA ); ?>" data-whatsapp="<?php echo esc_attr( drona_meta( 'book_wa' ) ); ?>" data-wa-intent="book" tabindex="-1">Join the waitlist</a>
  </div>
</div>
		<?php
		return;
	}
	$a = array( '#on-the-calendar', "See what's on" );
	$b = array( home_url( '/coaches/' ), 'Find a coach' );
	if ( 'default' === $kind ) {
		$a = array( home_url( '/coaches/' ), 'Find a coach' );
		$b = array( home_url( '/camps/' ), 'Explore camps' );
	}
	?>
<!-- Mobile: 50/50 sticky bar after the hero -->
<div class="sticky-cta" data-sticky-cta aria-hidden="true">
  <div class="cta-duo">
    <a class="btn btn--sm" href="<?php echo esc_url( $a[0] ); ?>" tabindex="-1"><?php echo esc_html( $a[1] ); ?></a>
    <a class="btn btn--sm btn--outline" href="<?php echo esc_url( $b[0] ); ?>" tabindex="-1"><?php echo esc_html( $b[1] ); ?></a>
  </div>
</div>
	<?php
}

/** WhatsApp, phone and email, as in the static site. */
define( 'DRONA_WA', '919870046288' );
define( 'DRONA_TEL', '+919870046288' );
define( 'DRONA_EMAIL', 'findyourdrona@gmail.com' );

const DRONA_ARROW = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
const DRONA_ARROW_BACK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>';

/** Breadcrumbs: array of [label, url]; the last one is the current page. */
function drona_crumbs( $items ) {
	$out = array();
	$n   = count( $items );
	foreach ( array_values( $items ) as $i => $it ) {
		$out[] = $i === $n - 1
			? '<span aria-current="page">' . esc_html( $it[0] ) . '</span>'
			: '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a>';
	}
	return '<nav class="breadcrumbs" aria-label="Breadcrumb">' . implode( '<i class="breadcrumbs__sep" aria-hidden="true"></i>', $out ) . '</nav>';
}
