<?php
/**
 * Settings → DRONA: who gets lead emails, and the Google Analytics ID (inc/analytics.php).
 */

defined( 'ABSPATH' ) || exit;

/** Email addresses that receive new leads. Defaults to the site admin email. */
function drona_lead_recipients() {
	$raw  = (string) get_option( 'drona_lead_emails', '' );
	$list = array_filter( array_map( 'sanitize_email', preg_split( '/[\s,;]+/', $raw ) ), 'is_email' );
	return $list ? array_values( $list ) : array( get_option( 'admin_email' ) );
}

add_action( 'admin_menu', function () {
	add_options_page( 'DRONA', 'DRONA', 'manage_options', 'drona', 'drona_settings_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'drona', 'drona_lead_emails', array(
		'type'              => 'string',
		'sanitize_callback' => function ( $v ) {
			$list = array_filter( array_map( 'sanitize_email', preg_split( '/[\s,;]+/', (string) $v ) ), 'is_email' );
			return implode( ', ', $list );
		},
	) );
} );

function drona_settings_page() {
	$sent = null;
	if ( isset( $_POST['drona_test_email'] ) && check_admin_referer( 'drona_test_email' ) ) {
		$sent = wp_mail( drona_lead_recipients(), 'DRONA website: test email', "This is a test from the DRONA website.\n\nIf you're reading this, lead emails will reach you." );
	}
	?>
	<div class="wrap">
		<h1>DRONA</h1>
		<?php if ( null !== $sent ) : ?>
			<div class="notice notice-<?php echo $sent ? 'success' : 'error'; ?>"><p>
				<?php echo $sent
					? 'Test email sent to ' . esc_html( implode( ', ', drona_lead_recipients() ) ) . '. Check the inbox and the spam folder.'
					: 'WordPress could not send the email. Most hosts need an SMTP plugin (for example WP Mail SMTP) to send mail reliably.'; ?>
			</p></div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'drona' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="drona_lead_emails">Send new leads to</label></th>
					<td>
						<input name="drona_lead_emails" id="drona_lead_emails" type="text" class="regular-text" value="<?php echo esc_attr( get_option( 'drona_lead_emails', '' ) ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>">
						<p class="description">One or more email addresses, separated by commas. Left empty, leads go to the site admin email (<?php echo esc_html( get_option( 'admin_email' ) ); ?>). Every lead is also saved under <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=drona_lead' ) ); ?>">Leads</a>.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="drona_ga_id">Google Analytics ID</label></th>
					<td>
						<input name="drona_ga_id" id="drona_ga_id" type="text" class="regular-text" value="<?php echo esc_attr( get_option( 'drona_ga_id', '' ) ); ?>" placeholder="G-XXXXXXXXXX">
						<p class="description">The Measurement ID from Google Analytics (Admin → Data streams). Leave it empty to turn tracking off. Visits by signed-in editors and admins aren't counted.</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<hr>
		<h2>Check that email works</h2>
		<p>Sends a test message to <?php echo esc_html( implode( ', ', drona_lead_recipients() ) ); ?>.</p>
		<form method="post">
			<?php wp_nonce_field( 'drona_test_email' ); ?>
			<button class="button" name="drona_test_email" value="1">Send a test email</button>
		</form>
	</div>
	<?php
}
