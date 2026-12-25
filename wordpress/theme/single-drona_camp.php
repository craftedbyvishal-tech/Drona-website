<?php
/**
 * A DRONA Camp page, built from the camp's fields. Same markup as the static
 * Gudauri page (_src/pages/camps/ski-camp-gudauri-georgia.html). A section
 * whose fields are empty is left out, and so is its link in the side index.
 */

the_post();
$camp  = get_post();
$title = get_the_title( $camp );
$wa    = drona_get( 'wa_name', $camp ) ?: 'the ' . $title;
$price = drona_get( 'price_from', $camp );
$where = drona_get( 'where', $camp );
$when  = drona_get( 'when', $camp );
$link  = get_permalink( $camp );

$ld = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
				array( '@type' => 'ListItem', 'position' => 2, 'name' => 'DRONA Camps', 'item' => home_url( '/camps/' ) ),
				array( '@type' => 'ListItem', 'position' => 3, 'name' => $title, 'item' => $link ),
			),
		),
		array_filter( array(
			'@type'               => 'Event',
			'name'                => $title,
			'startDate'           => drona_get( 'start_date', $camp ),
			'endDate'             => drona_get( 'end_date', $camp ),
			'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
			'location'            => array( '@type' => 'Place', 'name' => $where ),
			'organizer'           => array( '@type' => 'Organization', 'name' => 'DRONA' ),
		) ),
	),
);

drona_render( '/camps/' . $camp->post_name . '/', array(
	'title'   => drona_get( 'seo_title', $camp ) ?: $title . ' | DRONA Camps',
	'desc'    => drona_get( 'seo_desc', $camp ) ?: drona_get( 'intro', $camp ),
	'bar'     => 'book',
	'book_wa' => $wa,
	'price'   => $price,
	'chrome'  => 'light',
	'head'    => '<script type="application/ld+json">' . wp_json_encode( $ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>',
), function () use ( $camp, $title, $wa, $price, $where, $when ) {
	$g        = function ( $k ) use ( $camp ) { return drona_get( $k, $camp ); };
	$l        = function ( $k ) use ( $camp ) { return drona_get_list( $k, $camp ); };
	$book     = sprintf( 'href="https://wa.me/%s" data-whatsapp="%s" data-wa-intent="book"', esc_attr( DRONA_WA ), esc_attr( $wa ) );
	$mail     = 'href="mailto:' . esc_attr( DRONA_EMAIL ) . '?subject=' . rawurlencode( $title ) . '"';
	$facts    = $l( 'facts' );
	$gallery  = $l( 'gallery' );
	$hotels   = $l( 'hotels' );
	$crew     = array_filter( $l( 'crew' ), function ( $r ) { return ! empty( $r['coach'] ) && get_post_status( $r['coach'] ) === 'publish'; } );
	$sections = array(); // id => label, for the side index

	// The first package option, if any, is the pre-selected pick.
	$first_pick = null;
	foreach ( $hotels as $h ) {
		foreach ( (array) ( $h['options'] ?? array() ) as $opt ) {
			$first_pick = array( $h, $opt );
			break 2;
		}
	}
	$opt_parts = function ( $h, $opt ) {
		$bits     = array_map( 'trim', explode( '|', $opt, 2 ) );
		$label    = $bits[0];
		$price    = $bits[1] ?? '';
		$coaching = in_array( strtolower( $label ), array( 'shared', 'private' ), true ) ? $label . ' coaching' : $label;
		$tier     = trim( preg_replace( '/\s*package$/i', '', $h['tier'] ?? '' ) );
		return array( $label, $price, $coaching, $tier, $h['name'] ?? '' );
	};
	$pick_name = '';
	if ( $first_pick ) {
		list( , , $coaching, $tier, $hotel ) = $opt_parts( $first_pick[0], $first_pick[1] );
		$pick_name = implode( ' · ', array_filter( array( $tier, $hotel, $coaching ) ) );
	}
	$head = function ( $eyebrow, $h, $lead = '' ) {
		echo '<div class="stack block-head"><span class="eyebrow eyebrow--accent" data-reveal>' . esc_html( $eyebrow ) . '</span>';
		if ( $h ) {
			echo '<h2 data-split>' . esc_html( $h ) . '</h2>';
		}
		if ( $lead ) {
			echo '<p class="lead" data-reveal style="--i:2">' . esc_html( $lead ) . '</p>';
		}
		echo '</div>';
	};
	$paras = function ( $text ) {
		foreach ( preg_split( '/\n\s*\n/', trim( $text ) ) as $p ) {
			echo '<p>' . nl2br( esc_html( trim( $p ) ) ) . '</p>';
		}
	};
	?>
<!-- PART: camp/head -->
<section class="theme-light page-head camp-head">
  <div class="container">
    <?php echo drona_crumbs( array( array( 'Home', home_url( '/' ) ), array( 'DRONA Camps', home_url( '/camps/' ) ), array( $title, '' ) ) ); // phpcs:ignore ?>
    <div class="page-head__grid">
      <div class="stack page-head__title">
        <h1 data-split><?php echo esc_html( $g( 'headline' ) ?: $title ); ?></h1>
      </div>
      <div class="stack page-head__aside">
        <?php if ( $g( 'intro' ) ) : ?><p class="lead" data-reveal style="--i:2"><?php echo esc_html( $g( 'intro' ) ); ?></p><?php endif; ?>
        <div class="cta-duo cta-duo--lg" data-camp-cta data-reveal style="--i:3">
          <a class="btn btn--lg" <?php echo $book; // phpcs:ignore ?>>Join the waitlist</a>
          <a class="btn btn--lg btn--outline" <?php echo $mail; // phpcs:ignore ?>>Email us</a>
        </div>
      </div>
    </div>
    <?php if ( $facts ) : ?>
    <dl class="facts camp-head__facts">
      <?php foreach ( $facts as $f ) : ?><div><dt><?php echo esc_html( $f['label'] ?? '' ); ?></dt><dd><?php echo esc_html( $f['value'] ?? '' ); ?></dd></div>
      <?php endforeach; ?>
    </dl>
    <?php endif; ?>
    <?php if ( $gallery ) : $sid = $camp->post_name . '-slides'; ?>
    <!-- photo slideshow: drag, swipe or use the arrows -->
    <div class="slides" data-slides>
      <div class="slides__track" id="<?php echo esc_attr( $sid ); ?>" tabindex="0" role="region" aria-label="Camp photos">
        <?php foreach ( $gallery as $i => $pid ) :
			$meta = wp_get_attachment_metadata( $pid );
			$ar   = ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ? ' style="--ar:' . (int) $meta['width'] . '/' . (int) $meta['height'] . '"' : '';
			?>
        <figure class="shot slides__item"<?php echo $ar; // phpcs:ignore ?>><?php echo drona_img( $pid, null, 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"' ); // phpcs:ignore ?></figure>
        <?php endforeach; ?>
      </div>
      <div class="slides__controls">
        <div class="rail-progress"><i></i></div>
        <div class="rail-nav" data-slides-nav="#<?php echo esc_attr( $sid ); ?>"><button class="btn btn--icon btn--outline" type="button" aria-label="Previous photo"><?php echo DRONA_ARROW_BACK; // phpcs:ignore ?></button><button class="btn btn--icon btn--outline" type="button" aria-label="Next photo"><?php echo DRONA_ARROW; // phpcs:ignore ?></button></div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<div class="theme-light">
<div class="container camp-layout">
<div class="camp-main">

  <?php if ( $l( 'highlights' ) ) : $sections['highlights'] = 'Highlights'; ?>
  <!-- PART: camp/highlights -->
  <section id="highlights">
    <?php $head( 'Camp highlights', $g( 'highlights_h' ) ); ?>
    <ul class="highlights" role="list" data-stagger>
      <?php foreach ( $l( 'highlights' ) as $h ) : ?><li><b><?php echo esc_html( $h['value'] ?? '' ); ?></b><span><?php echo esc_html( $h['label'] ?? '' ); ?></span></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <?php endif; ?>

  <?php if ( $g( 'programme' ) || $l( 'learn' ) ) : $sections['programme'] = 'The programme'; ?>
  <!-- PART: camp/programme -->
  <section id="programme">
    <?php $head( 'The programme', $g( 'programme_h' ) ); ?>
    <?php if ( $g( 'programme' ) ) : ?><div class="idea" data-reveal><?php $paras( $g( 'programme' ) ); ?></div><?php endif; ?>
    <?php if ( $l( 'learn' ) ) : ?>
    <h3 class="learn-head">What you'll learn</h3>
    <ul class="learn-list" role="list">
      <?php foreach ( $l( 'learn' ) as $x ) : ?><li><?php echo esc_html( $x ); ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </section>
  <?php endif; ?>

  <?php if ( $l( 'days' ) ) : $sections['days'] = 'Training plan'; ?>
  <!-- PART: camp/days -->
  <section id="days">
    <?php $head( 'Your training plan', $g( 'days_h' ) ); ?>
    <div class="accordion days" data-accordion>
      <?php foreach ( array_chunk( $l( 'days' ), (int) ceil( count( $l( 'days' ) ) / 2 ) ) as $col ) : // two independent columns ?>
      <div class="days__col">
        <?php foreach ( $col as $d ) : ?><details class="accordion__item"><summary class="accordion__summary"><span><small><?php echo esc_html( $d['label'] ?? '' ); ?></small><?php echo esc_html( $d['title'] ?? '' ); ?></span><span class="accordion__icon" aria-hidden="true"></span></summary><div class="accordion__content"><div><?php $paras( $d['text'] ?? '' ); ?></div></div></details>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $l( 'schedule' ) ) : $sections['session'] = 'Daily schedule'; $n = count( $l( 'schedule' ) ); ?>
  <!-- PART: camp/training-day -->
  <section id="session">
    <?php $head( 'Daily training schedule', $g( 'schedule_h' ) ); ?>
    <ol class="session<?php echo 3 === $n ? ' session--three' : ''; ?>" role="list" data-stagger>
      <?php foreach ( $l( 'schedule' ) as $s ) : ?><li><b><?php echo esc_html( $s['time'] ?? '' ); ?></b><span><?php echo esc_html( $s['label'] ?? '' ); ?></span></li>
      <?php endforeach; ?>
    </ol>
  </section>
  <?php endif; ?>

  <?php if ( $crew ) : $sections['coaches'] = 'Coaches'; $words = array( 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four' ); ?>
  <!-- PART: camp/coaches -->
  <section id="coaches">
    <?php $head( 'Meet your coaches', $g( 'coaches_h' ), $g( 'coaches_lead' ) ); ?>
    <div class="crew<?php echo isset( $words[ count( $crew ) ] ) ? ' crew--' . $words[ count( $crew ) ] : ''; ?>" data-stagger>
      <?php foreach ( $crew as $r ) :
			$co    = get_post( $r['coach'] );
			$quals = drona_get_list( 'quals', $co );
			$role  = $r['role'] ?: ( $quals[0] ?? drona_get( 'sport', $co ) . ' coach' );
			$text  = $r['text'] ?: drona_get( 'line', $co );
			?>
      <a class="crew__card" href="<?php echo esc_url( get_permalink( $co ) ); ?>">
        <span class="crew__photo"><?php echo drona_img( get_post_thumbnail_id( $co ), get_the_title( $co ), 'loading="lazy"' ); // phpcs:ignore ?></span>
        <span class="crew__role"><?php echo esc_html( $role ); ?></span>
        <h3 class="crew__name"><?php echo esc_html( get_the_title( $co ) ); ?></h3>
        <p><?php echo esc_html( $text ); ?></p>
        <?php if ( ! empty( $r['quals'] ) ) : ?><p class="crew__quals"><?php echo esc_html( $r['quals'] ); ?></p><?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
    <?php if ( $g( 'coaches_note' ) ) : // a short "Label:" at the start is shown in bold
		$note = esc_html( $g( 'coaches_note' ) );
		echo '<p class="note-small">' . preg_replace( '/^([^:.]{1,40}:)\s/', '<b>$1</b> ', $note ) . '</p>'; // phpcs:ignore -- escaped above
	endif; ?>
  </section>
  <?php endif; ?>

  <?php if ( $g( 'location' ) ) : $sections['location'] = 'Location'; ?>
  <!-- PART: camp/location -->
  <section id="location">
    <?php $head( 'The location', $g( 'location_h' ) ); ?>
    <div class="idea" data-reveal><?php $paras( $g( 'location' ) ); ?></div>
  </section>
  <?php endif; ?>

  <?php if ( $hotels ) : $sections['stay'] = 'Accommodation'; $group = sanitize_key( $camp->post_name ) . '-package'; ?>
  <!-- PART: camp/stay  (hotel x coaching picker: js/pages.js [data-stay-pick]) -->
  <section id="stay">
    <?php $head( 'Choose your accommodation', $g( 'stay_h' ) ); ?>
    <?php if ( $first_pick ) : ?>
    <fieldset class="stay-pick" data-stay-pick data-camp="<?php echo esc_attr( $wa ); ?>">
      <legend class="sr-only">Choose your hotel and coaching</legend>
    <?php endif; ?>
      <div class="base-grid">
        <?php $checked = false; foreach ( $hotels as $hi => $h ) : ?>
        <div class="base stay-card">
          <?php if ( ! empty( $h['photos'] ) ) : ?><div class="stay-media"><?php foreach ( $h['photos'] as $pid ) { echo drona_img( $pid, null, 'loading="lazy" decoding="async"', 'large' ); } // phpcs:ignore ?></div><?php endif; ?>
          <div class="base__body">
            <?php if ( ! empty( $h['tier'] ) ) : ?><span class="price__room"><?php echo esc_html( $h['tier'] ); ?></span><?php endif; ?>
            <h3><?php echo esc_html( $h['name'] ?? '' ); ?></h3>
            <?php if ( ! empty( $h['text'] ) ) : ?><p><?php echo esc_html( $h['text'] ); ?></p><?php endif; ?>
            <?php if ( ! empty( $h['options'] ) ) : ?>
            <div class="stay-opts"><?php foreach ( $h['options'] as $oi => $opt ) :
				list( $label, $oprice, $coaching, $tier, $hotel ) = $opt_parts( $h, $opt );
				?><label class="stay-opt"><input type="radio" name="<?php echo esc_attr( $group ); ?>" value="<?php echo esc_attr( $hi . '-' . $oi ); ?>" data-tier="<?php echo esc_attr( $tier ); ?>" data-hotel="<?php echo esc_attr( $hotel ); ?>" data-coaching="<?php echo esc_attr( $coaching ); ?>" data-price="<?php echo esc_attr( $oprice ); ?>"<?php echo $checked ? '' : ' checked'; $checked = true; ?>><span class="stay-opt__label"><?php echo esc_html( $label ); ?></span><span class="stay-opt__price"><?php echo esc_html( $oprice ); ?></span></label><?php endforeach; ?></div>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php if ( $first_pick ) : list( , $pick_price ) = $opt_parts( $first_pick[0], $first_pick[1] ); ?>
    </fieldset>
    <div class="stay-summary" aria-live="polite">
      <div class="stay-summary__pick"><small>Your selection</small><b data-pick-name><?php echo esc_html( $pick_name ); ?></b></div>
      <span class="stay-summary__price"><b data-pick-price><?php echo esc_html( $pick_price ); ?></b> <small>per person</small></span>
      <a class="btn btn--lg" <?php echo $book; // phpcs:ignore ?>>Join the waitlist</a>
    </div>
    <?php endif; ?>
    <?php if ( $g( 'stay_note' ) ) : ?><p class="refunds"><?php echo esc_html( $g( 'stay_note' ) ); ?></p><?php endif; ?>
  </section>
  <?php endif; ?>

  <?php if ( $l( 'included' ) || $l( 'excluded' ) ) : $sections['included'] = "What's included"; ?>
  <!-- PART: camp/included -->
  <section id="included">
    <?php $head( "What's included", $g( 'included_h' ) ); ?>
    <div class="inc">
      <?php if ( $l( 'included' ) ) : ?>
      <div class="inc__yes" data-reveal>
        <h3>Included</h3>
        <ul role="list"><?php foreach ( $l( 'included' ) as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
      </div>
      <?php endif; ?>
      <?php if ( $l( 'excluded' ) ) : ?>
      <div class="inc__no" data-reveal style="--i:1">
        <h3>Not included</h3>
        <ul role="list"><?php foreach ( $l( 'excluded' ) as $x ) : ?><li><?php echo esc_html( $x ); ?></li><?php endforeach; ?></ul>
      </div>
      <?php endif; ?>
    </div>
    <div class="cta-duo cta-duo--lg" style="margin-top:var(--space-8)">
      <a class="btn btn--lg" <?php echo $book; // phpcs:ignore ?>>Join the waitlist</a>
      <a class="btn btn--lg btn--outline" <?php echo $mail; // phpcs:ignore ?>>Email us</a>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $l( 'faq' ) ) : $sections['faq'] = 'Questions'; ?>
  <!-- PART: camp/questions -->
  <section id="faq">
    <?php $head( 'Frequently asked questions', $g( 'faq_h' ) ); ?>
    <div class="accordion" data-accordion>
      <?php foreach ( $l( 'faq' ) as $i => $q ) : ?><details class="accordion__item"<?php echo 0 === $i ? ' open' : ''; ?>><summary class="accordion__summary"><?php echo esc_html( $q['q'] ?? '' ); ?><span class="accordion__icon" aria-hidden="true"></span></summary><div class="accordion__content"><div><?php echo nl2br( esc_html( $q['a'] ?? '' ) ); ?></div></div></details>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

</div>

<!-- sticky booking card + section index (desktop) -->
<aside class="camp-aside" aria-label="Book this camp">
  <div class="book-card theme-dark">
    <span class="book-card__price"><small data-pick-label>From, per person</small><span data-pick-price><?php echo esc_html( $price ); ?></span></span>
    <div class="book-card__meta">
      <span><b><?php echo esc_html( $when ); ?></b><?php echo $g( 'length' ) ? ' · ' . esc_html( trim( explode( '·', $g( 'length' ) )[0] ) ) : ''; ?></span>
      <span><b><?php echo esc_html( $where ); ?></b></span>
      <?php if ( $pick_name ) : ?><span data-pick-name><?php echo esc_html( $pick_name ); ?></span><?php endif; ?>
    </div>
    <div class="cta-duo book-card__actions">
      <a class="btn" <?php echo $book; // phpcs:ignore ?>>Join the waitlist</a>
      <a class="btn btn--outline" <?php echo $mail; // phpcs:ignore ?>>Email us</a>
    </div>
  </div>
  <?php if ( $sections ) : ?>
  <nav class="rail" data-rail aria-label="On this page">
    <?php foreach ( $sections as $id => $label ) : ?><a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></a>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>
</aside>
</div>
</div>
	<?php
} );
