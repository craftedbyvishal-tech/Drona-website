<?php
/* Fallback for anything without its own template (e.g. a page added in wp-admin). */
drona_render( '', array( 'title' => wp_get_document_title(), 'chrome' => 'light' ), function () {
	?>
<section class="theme-light page-head page-head--compact">
  <div class="container">
    <?php echo drona_crumbs( array( array( 'Home', home_url( '/' ) ), array( wp_get_document_title(), '' ) ) ); // phpcs:ignore ?>
  </div>
</section>
<section class="section theme-light section--flush-top">
  <div class="container container--narrow prose">
    <?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			echo '<h1>' . esc_html( get_the_title() ) . '</h1>';
			the_content();
		}
	}
	?>
  </div>
</section>
	<?php
} );
