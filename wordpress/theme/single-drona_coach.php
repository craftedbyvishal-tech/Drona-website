<?php
/**
 * Coach profile: hero, credentials, story with photos, camps they're on,
 * the other coaches. Same markup as the static site's gen.coach_profile().
 */

the_post();
$c       = get_post();
$name    = get_the_title( $c );
$first   = drona_get( 'first', $c ) ?: strtok( $name, ' ' );
$sport   = drona_get( 'sport', $c );
$country = drona_get( 'country', $c );
$seo     = drona_get( 'seo_title', $c ) ?: $name . ' | DRONA';

drona_render( '/coaches/' . $c->post_name . '/', array(
	'title'  => $seo,
	'desc'   => drona_get( 'seo_desc', $c ) ?: drona_get( 'line', $c ),
	'bar'    => 'default',
	'chrome' => 'light',
), function () use ( $c, $name, $first, $sport, $country ) {
	$portrait = get_post_thumbnail_id( $c );
	$cap      = $portrait ? ( get_post_meta( $portrait, '_wp_attachment_image_alt', true ) ?: $name ) : 'Portrait: ' . $name;
	$stats    = drona_get_list( 'stats', $c );
	$quals    = drona_get_list( 'quals', $c );
	$photos   = drona_get_list( 'photos', $c );
	$camps    = drona_camps_for_coach( $c->ID );
	$sid      = $c->post_name . '-photos';
	?>
<!-- PART: coach/hero -->
<section class="theme-light pf2-hero">
  <div class="container">
    <?php echo drona_crumbs( array( array( 'Home', home_url( '/' ) ), array( 'Coaches', home_url( '/coaches/' ) ), array( $first, '' ) ) ); // phpcs:ignore ?>
    <div class="pf2-hero__grid">
      <?php echo drona_shot( $portrait, $cap, 'shot pf2-hero__photo', true ); // phpcs:ignore ?>
      <div class="stack pf2-hero__text">
        <span class="pf2-hero__kicker" data-reveal><?php echo esc_html( trim( $sport . ' · ' . $country, ' ·' ) ); ?></span>
        <h1 class="pf2-hero__name" data-split><?php echo esc_html( $name ); ?></h1>
        <?php if ( drona_get( 'badge', $c ) ) : ?><span class="pf2-hero__role" data-reveal style="--i:2"><?php echo esc_html( drona_get( 'badge', $c ) ); ?></span><?php endif; ?>
        <?php if ( drona_get( 'hero', $c ) ) : ?><p class="pf2-hero__line" data-reveal style="--i:3"><?php echo esc_html( drona_get( 'hero', $c ) ); ?></p><?php endif; ?>
        <a class="btn btn--lg pf2-hero__cta" href="#train" data-reveal style="--i:4">Train with <?php echo esc_html( $first ); ?></a>
      </div>
    </div>
  </div>
</section>

<?php if ( $stats || $quals ) : ?>
<!-- PART: coach/credentials -->
<section class="theme-light pf2-creds">
  <div class="container">
    <dl class="coach-facts" data-stagger><?php if ( $quals ) : ?><div><dt>Qualifications</dt><dd><?php echo esc_html( implode( ', ', $quals ) ); ?></dd></div><?php endif; ?><?php foreach ( $stats as $s ) : ?><div><dt><?php echo esc_html( $s['label'] ?? '' ); ?></dt><dd><?php echo esc_html( $s['value'] ?? '' ); ?></dd></div><?php endforeach; ?></dl>
  </div>
</section>
<?php endif; ?>

<?php if ( trim( $c->post_content ) || $photos ) : ?>
<!-- PART: coach/story -->
<section class="section theme-yellow pf2-story">
  <div class="container pf2-story__grid">
    <div class="stack pf2-story__text">
      <?php if ( false !== strpos( drona_get( 'story_heading', $c ) . $c->post_content, '[TBC' ) ) : // no story yet: never show the placeholder ?>
      <h2 data-split><?php echo esc_html( $first ); ?> in photos.</h2>
      <?php else : ?>
      <span class="eyebrow" data-reveal><?php echo esc_html( drona_get( 'story_label', $c ) ?: 'His story' ); ?></span>
      <?php if ( drona_get( 'story_heading', $c ) ) : ?><h2 data-split><?php echo esc_html( drona_get( 'story_heading', $c ) ); ?></h2><?php endif; ?>
      <div class="stack prose" data-reveal style="--i:2"><?php echo wp_kses_post( wpautop( $c->post_content ) ); ?></div>
      <?php endif; ?>
    </div>
    <div class="pf2-story__photos">
      <?php if ( $photos ) : ?>
      <div class="slides pf2-slides" data-slides><div class="slides__track" id="<?php echo esc_attr( $sid ); ?>" tabindex="0" role="region" aria-label="Photos of <?php echo esc_attr( $first ); ?>"><?php foreach ( $photos as $pid ) : ?><figure class="shot slides__item"><?php echo drona_img( $pid, null, 'loading="lazy"' ); // phpcs:ignore ?></figure><?php endforeach; ?></div>
      <?php if ( count( $photos ) > 1 ) : ?><div class="slides__controls"><div class="rail-progress"><i></i></div><div class="rail-nav" data-slides-nav="#<?php echo esc_attr( $sid ); ?>"><button class="btn btn--icon btn--outline" type="button" aria-label="Previous photo"><?php echo DRONA_ARROW_BACK; // phpcs:ignore ?></button><button class="btn btn--icon btn--outline" type="button" aria-label="Next photo"><?php echo DRONA_ARROW; // phpcs:ignore ?></button></div></div><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- PART: coach/train  (the open DRONA Camps this coach is on) -->
<section class="section theme-plum pf-train" id="train">
  <div class="container">
    <div class="stack pf-train__head">
      <span class="eyebrow eyebrow--accent" data-reveal>Train with <?php echo esc_html( $first ); ?></span>
      <h2 data-split>On the calendar.</h2>
    </div>
    <div class="pf-train__grid">
      <div class="pf-train__camps">
        <?php if ( $camps ) : foreach ( $camps as $camp ) { echo drona_camp_row( $camp ); } else : // phpcs:ignore ?>
        <div class="camp-row camp-row--empty"><span class="camp-row__kicker">Coming soon</span><p>Camps with <?php echo esc_html( $first ); ?> will be listed here.</p></div>
        <?php endif; ?>
      </div>
      <div class="stack alt-route" data-reveal>
        <span class="alt-route__label">DRONA Private</span>
        <h3>Prefer training built around you?</h3>
        <p>Get in touch, and we'll plan a private residential training programme with <?php echo esc_html( $first ); ?>.</p>
        <a class="btn btn--outline" href="<?php echo drona_url( '/contact/?topic=private#message' ); // phpcs:ignore ?>">Get in touch</a>
      </div>
    </div>
  </div>
</section>

<!-- PART: coach/others  (a swipeable rail on phones) -->
<section class="section theme-light pf2-others">
  <div class="container">
    <div class="rule-head"><h2>Meet the other coaches</h2><a class="link-arrow" href="<?php echo drona_url( '/coaches/' ); // phpcs:ignore ?>">All coaches <?php echo DRONA_ARROW; // phpcs:ignore ?></a></div>
    <div class="coach-grid pf2-others__rail" data-stagger><?php drona_coach_cards( $c->ID ); ?></div>
  </div>
</section>
	<?php
} );
