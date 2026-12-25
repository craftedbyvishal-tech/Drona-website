<?php
/**
 * Coach and camp cards: the same markup as the static site's gen.coach_card()
 * and partials/camp-cards.html, filled from the DRONA Core plugin.
 */

defined( 'ABSPATH' ) || exit;

/* If the DRONA Core plugin is off, keep pages drawing (empty) instead of failing. */
if ( ! function_exists( 'drona_get' ) ) {
	function drona_get() { return ''; }
	function drona_get_list() { return array(); }
	function drona_camp_status() { return 'open'; }
}

/** Internal link, e.g. drona_url('/camps/'). */
function drona_url( $path = '/' ) {
	return esc_url( home_url( $path ) );
}

/** A plain <img> from an attachment, with srcset (no width/height: the CSS sizes it). */
function drona_img( $id, $alt = null, $attrs = '', $size = 'full' ) {
	$src = $id ? wp_get_attachment_image_url( $id, $size ) : '';
	if ( ! $src ) {
		return '';
	}
	if ( null === $alt ) {
		$alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );
	}
	$srcset = wp_get_attachment_image_srcset( $id, $size );
	return sprintf(
		'<img src="%s"%s alt="%s"%s>',
		esc_url( $src ),
		$srcset ? ' srcset="' . esc_attr( $srcset ) . '" sizes="(min-width: 1200px) 50vw, 100vw"' : '',
		esc_attr( $alt ),
		$attrs ? ' ' . $attrs : ''
	);
}

/** An image slot. With no photo yet it shows the caption (the shot list). */
function drona_shot( $id, $cap, $cls = 'shot', $eager = false ) {
	$img = drona_img( $id, $cap, $eager ? '' : 'loading="lazy"' );
	return sprintf( '<figure class="%s">%s<figcaption class="shot__cap">%s</figcaption></figure>', esc_attr( $cls ), $img, esc_html( $cap ) );
}

/* ---------------------------------------------------------------- coaches */

function drona_coach_card( $c, $h = 'h3' ) {
	$sport   = drona_get( 'sport', $c );
	$country = drona_get( 'country', $c );
	$learn   = drona_get( 'learn', $c );
	$photo   = drona_get( 'card_photo', $c ) ?: get_post_thumbnail_id( $c );
	ob_start();
	?>
<a class="coach" href="<?php echo esc_url( get_permalink( $c ) ); ?>" data-sport="<?php echo esc_attr( strtolower( $sport ) ); ?>">
        <?php echo drona_shot( $photo, get_the_title( $c ) ); // phpcs:ignore ?>
        <span class="coach__sport"><?php echo esc_html( $sport . ( $country ? ' · ' . $country : '' ) ); ?></span>
        <<?php echo $h; ?> class="coach__name"><?php echo esc_html( get_the_title( $c ) ); ?></<?php echo $h; ?>>
        <span class="coach__line"><?php echo esc_html( drona_get( 'line', $c ) ); ?></span>
        <?php if ( $learn ) : ?><span class="coach__learn"><?php echo esc_html( $learn ); ?></span><?php endif; ?>
        <span class="coach__more">See profile</span>
      </a>
	<?php
	return ob_get_clean();
}

/** Published coaches, one card each ({{coach_cards}} in the static pages; Home passes a limit). */
function drona_coach_cards( $exclude = 0, $limit = 0 ) {
	if ( ! function_exists( 'drona_coaches' ) ) {
		return;
	}
	$coaches = drona_coaches( $exclude );
	foreach ( $limit ? array_slice( $coaches, 0, $limit ) : $coaches as $c ) {
		echo drona_coach_card( $c ) . "\n      "; // phpcs:ignore
	}
}

/* ---------------------------------------------------------------- sports in the Home hero */

/** Each sport opens its open camp; if none is open, its coach; otherwise WhatsApp ({{sport_tiles}}). */
function drona_sport_tiles() {
	$camps   = function_exists( 'drona_camps' ) ? drona_camps( 'open' ) : array();
	$coaches = function_exists( 'drona_coaches' ) ? drona_coaches() : array();
	$find    = function ( $posts, $key ) {
		foreach ( $posts as $p ) {
			if ( 0 === strcasecmp( trim( (string) drona_get( 'sport', $p ) ), $key ) ) {
				return $p;
			}
		}
		return null;
	};
	foreach ( include DRONA_DIR . '/parts/sports.php' as $s ) {
		$cls   = 'hero-sport';
		$go    = 'Ask on WhatsApp';
		$link  = 'href="https://wa.me/' . esc_attr( DRONA_WA ) . '" data-whatsapp="' . esc_attr( strtolower( $s['name'] ) . ' coaching' ) . '"';
		$camp  = $find( $camps, $s['key'] );
		$coach = $find( $coaches, $s['key'] );
		if ( $camp ) {
			$cls .= ' hero-sport--open';
			$go   = 'See the camp';
			$link = 'href="' . esc_url( get_permalink( $camp ) ) . '"';
		} elseif ( $coach ) {
			$cls .= ' hero-sport--coach'; // opens the coach popup
			$go   = 'Meet ' . ( drona_get( 'first', $coach ) ?: get_the_title( $coach ) );
			$link = 'href="' . esc_url( get_permalink( $coach ) ) . '"';
		}
		printf( '<li><a class="%s" %s><img src="%s" alt=""><span class="hero-sport__name">%s</span><span class="hero-sport__go">%s</span></a></li>', esc_attr( $cls ), $link, esc_url( DRONA_URI . $s['img'] ), esc_html( $s['name'] ), esc_html( $go ) ); // phpcs:ignore
	}
}

/* ---------------------------------------------------------------- camps */

function drona_camp_card( $camp, $i = 0 ) {
	$title = get_the_title( $camp );
	$img   = drona_img( get_post_thumbnail_id( $camp ), null, 'loading="lazy"' );
	$where = drona_get( 'where', $camp );
	ob_start();
	if ( 'soon' === drona_camp_status( $camp ) ) {
		$place = trim( explode( ',', $where )[0] );
		?>
      <article class="camp camp--soon theme-light" data-status="soon" data-reveal style="--i:<?php echo (int) $i; ?>">
        <div class="camp__media">
          <?php echo $img; // phpcs:ignore ?>
          <span class="tag camp__badge">Coming soon</span>
        </div>
        <div class="camp__body">
          <span class="camp__where"><?php echo esc_html( $where ); ?></span>
          <h3 class="camp__title"><?php echo esc_html( $title ); ?></h3>
          <div class="camp__foot">
            <a class="link-arrow" href="https://wa.me/<?php echo esc_attr( DRONA_WA ); ?>" data-whatsapp="<?php echo esc_attr( $title . ( $place ? ' (' . $place . ')' : '' ) ); ?>" data-wa-intent="notify">Notify me when it opens <?php echo DRONA_ARROW; // phpcs:ignore ?></a>
          </div>
        </div>
      </article>
		<?php
		return ob_get_clean();
	}
	$link  = get_permalink( $camp );
	$facts = array(
		'Where'  => $where,
		'When'   => drona_get( 'when', $camp ),
		'Length' => drona_get( 'length', $camp ),
		'Coach'  => drona_get( 'coach_line', $camp ),
	);
	$price = drona_get( 'price_from', $camp );
	$level = drona_get( 'level', $camp );
	?>
      <article class="camp theme-light" data-status="open" data-reveal style="--i:<?php echo (int) $i; ?>">
        <div class="camp__media">
          <?php echo $img; // phpcs:ignore ?>
          <span class="tag tag--yellow camp__badge"><span class="tag__dot" aria-hidden="true"></span>Waitlist open</span>
        </div>
        <div class="camp__body">
          <span class="camp__kicker">DRONA Camp · <?php echo esc_html( drona_get( 'sport', $camp ) ); ?></span>
          <h3 class="camp__title"><a href="<?php echo esc_url( $link ); ?>" data-cursor-free><?php echo esc_html( $title ); ?></a></h3>
          <dl class="camp__facts"><?php foreach ( array_filter( $facts ) as $k => $v ) : ?><div><dt><?php echo esc_html( $k ); ?></dt><dd><?php echo esc_html( $v ); ?></dd></div><?php endforeach; ?></dl>
          <?php if ( $level ) : ?><p class="camp__req"><?php echo esc_html( $level ); ?></p><?php endif; ?>
          <div class="camp__foot">
            <?php if ( $price ) : ?><span class="camp__price"><small>From, per person</small><?php echo esc_html( str_replace( '₹ ', '₹', $price ) ); ?></span><?php endif; ?>
            <a class="btn btn--sm" href="<?php echo esc_url( $link ); ?>">See the camp</a>
          </div>
        </div>
      </article>
	<?php
	return ob_get_clean();
}

/** Every camp still on, open first ({{camp_cards}} in the static pages). */
function drona_camp_cards() {
	if ( ! function_exists( 'drona_camps' ) ) {
		return;
	}
	foreach ( drona_camps() as $i => $camp ) {
		echo drona_camp_card( $camp, $i ); // phpcs:ignore
	}
}

/** "1 open now · 4 coming soon" on the Camps page. */
function drona_camp_count_note() {
	if ( ! function_exists( 'drona_camps' ) ) {
		return;
	}
	$open = count( drona_camps( 'open' ) );
	$soon = count( drona_camps( 'soon' ) );
	$bits = array();
	if ( $open ) {
		$bits[] = $open . ' open now';
	}
	if ( $soon ) {
		$bits[] = $soon . ' coming soon';
	}
	if ( $bits ) {
		echo '<span class="rule-head__note">' . esc_html( implode( ' · ', $bits ) ) . '</span>';
	}
}

/** A camp as one row (on coach profiles): what, when, who for, from what price. */
function drona_camp_row( $camp ) {
	$link = get_permalink( $camp );
	$meta = array_filter( array( drona_get( 'where', $camp ), drona_get( 'when', $camp ), trim( explode( '·', drona_get( 'length', $camp ) )[0] ), drona_get( 'level', $camp ) ) );
	ob_start();
	?>
<article class="camp-row">
          <?php echo drona_shot( get_post_thumbnail_id( $camp ), (string) get_post_meta( get_post_thumbnail_id( $camp ), '_wp_attachment_image_alt', true ) ); // phpcs:ignore ?>
          <div class="stack camp-row__body">
            <span class="camp-row__kicker">DRONA Camp · <?php echo esc_html( drona_get( 'sport', $camp ) ); ?> · Waitlist open</span>
            <h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( get_the_title( $camp ) ); ?></a></h3>
            <p class="camp-row__meta"><?php echo esc_html( implode( ' · ', $meta ) ); ?></p>
            <div class="camp-row__foot">
              <span class="price-from">From<b><?php echo esc_html( drona_get( 'price_from', $camp ) ); ?></b></span>
              <a class="btn btn--sm" href="<?php echo esc_url( $link ); ?>">See the camp</a>
            </div>
          </div>
        </article>
	<?php
	return ob_get_clean();
}
