<?php
/**
 * The contact band: intro and phones on the left, the form on the right.
 * Works without JavaScript (server validation and redirect); JavaScript adds instant checks.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

$nf_state     = nf_contact_state();
$nf_errors    = $nf_state['errors'];
$nf_data      = $nf_state['data'];
$nf_shortcode = nf_get( 'contact_form_shortcode' );
$nf_get_topic = isset( $_GET['topic'] ) && is_string( $_GET['topic'] ) ? sanitize_text_field( wp_unslash( $_GET['topic'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- only preselects a radio.
$nf_topic     = $nf_data['topic'] ?? ( array_key_exists( $nf_get_topic, nf_contact_topics() ) ? $nf_get_topic : 'Buying fruit' );
$nf_return    = get_permalink() ? get_permalink() : home_url( '/' );

/** Field value after a failed send. */
$nf_val = function ( string $key ) use ( $nf_data ): string {
	return (string) ( $nf_data[ $key ] ?? '' );
};
/** Error text and attributes for a field. */
$nf_err = function ( string $key ) use ( $nf_errors ): string {
	return (string) ( $nf_errors[ $key ] ?? '' );
};
?>
<section class="band contact-band" id="contact-form" aria-labelledby="cf-h">
	<img src="<?php echo esc_url( nf_img( 'band_img' ) ); ?>" alt="" width="1536" height="952" loading="lazy">
	<div class="wrap cf-grid">
		<div class="cf-intro">
			<h2 id="cf-h"><?php nf_t( 'cf_title' ); ?></h2>
			<p><?php nf_t( 'cf_lead' ); ?></p>
			<dl class="cf-phones">
				<div><dt>Main office</dt><dd><?php nf_phone_link( 'phone_main' ); ?></dd></div>
				<div><dt>Sales and shipping</dt><dd><?php nf_phone_link( 'phone_sales' ); ?></dd></div>
			</dl>
		</div>

		<div class="cf-card">
			<?php if ( $nf_shortcode ) : ?>
				<div class="entry"><?php echo do_shortcode( $nf_shortcode ); // phpcs:ignore -- plugin output. ?></div>
			<?php elseif ( $nf_state['sent'] ) : ?>
				<div class="cf-ready" tabindex="-1" id="cfSent">
					<h3>Thanks, your message is on its way.</h3>
					<p>It went straight to the Northern office. Someone will reply to the email address you gave us. If it is urgent, call the main office at <?php nf_phone_link( 'phone_main' ); ?>.</p>
					<div class="actions"><a class="btn btn-line" href="<?php echo esc_url( $nf_return ); ?>#contact-form">Send another message</a></div>
				</div>
			<?php else : ?>
				<form class="cf" id="cfForm" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
					<input type="hidden" name="action" value="nf_contact">
					<input type="hidden" name="nf_return" value="<?php echo esc_url( $nf_return ); ?>">
					<input type="hidden" name="nf_page" value="<?php echo esc_attr( get_the_title() ); ?>">
					<input type="hidden" name="nf_ts" value="<?php echo esc_attr( (string) time() ); ?>">
					<?php wp_nonce_field( 'nf_contact', 'nf_contact_nonce' ); ?>
					<div class="cf-hp" aria-hidden="true"><label for="nfWebsite">Leave this empty</label><input id="nfWebsite" type="text" name="nf_website" tabindex="-1" autocomplete="off"></div>

					<?php if ( $nf_err( 'form' ) ) : ?>
						<p class="cf-alert" role="alert"><?php echo esc_html( $nf_err( 'form' ) ); ?></p>
					<?php endif; ?>

					<fieldset class="cf-topics">
						<legend>What is this about?</legend>
						<?php foreach ( nf_contact_topics() as $nf_value => $nf_label ) : ?>
							<label><input type="radio" name="nf_topic" value="<?php echo esc_attr( $nf_value ); ?>" <?php checked( $nf_topic, $nf_value ); ?>><span><?php echo esc_html( $nf_label ); ?></span></label>
						<?php endforeach; ?>
					</fieldset>
					<p class="cf-jobs" id="cfJobs" hidden>Applying for a job? You can also <a href="<?php echo esc_url( nf_page_url( 'email-resume-2' ) ); ?>">send your resume</a> as a file.</p>

					<div class="cf-row">
						<div class="cf-field">
							<label for="cfName">Your name</label>
							<input id="cfName" name="nf_name" type="text" autocomplete="name" maxlength="100" required value="<?php echo esc_attr( $nf_val( 'name' ) ); ?>"<?php echo $nf_err( 'name' ) ? ' aria-invalid="true" aria-describedby="cfNameErr"' : ''; ?>>
							<p class="cf-err" id="cfNameErr"><?php echo esc_html( $nf_err( 'name' ) ); ?></p>
						</div>
						<div class="cf-field">
							<label for="cfCompany">Company <span>optional</span></label>
							<input id="cfCompany" name="nf_company" type="text" autocomplete="organization" maxlength="120" value="<?php echo esc_attr( $nf_val( 'company' ) ); ?>">
						</div>
					</div>
					<div class="cf-row">
						<div class="cf-field">
							<label for="cfEmail">Email</label>
							<input id="cfEmail" name="nf_email" type="email" autocomplete="email" inputmode="email" maxlength="190" required value="<?php echo esc_attr( $nf_val( 'email' ) ); ?>"<?php echo $nf_err( 'email' ) ? ' aria-invalid="true" aria-describedby="cfEmailErr"' : ''; ?>>
							<p class="cf-err" id="cfEmailErr"><?php echo esc_html( $nf_err( 'email' ) ); ?></p>
						</div>
						<div class="cf-field">
							<label for="cfPhone">Phone <span>optional</span></label>
							<input id="cfPhone" name="nf_phone" type="tel" autocomplete="tel" inputmode="tel" maxlength="40" value="<?php echo esc_attr( $nf_val( 'phone' ) ); ?>">
						</div>
					</div>
					<div class="cf-field">
						<label for="cfMsg">Message</label>
						<textarea id="cfMsg" name="nf_message" rows="5" maxlength="5000" required<?php echo $nf_err( 'message' ) ? ' aria-invalid="true" aria-describedby="cfMsgErr"' : ''; ?>><?php echo esc_textarea( $nf_val( 'message' ) ); ?></textarea>
						<p class="cf-err" id="cfMsgErr"><?php echo esc_html( $nf_err( 'message' ) ); ?></p>
					</div>
					<button class="btn btn-dark cf-send" type="submit">Send message <?php echo nf_arrow(); // phpcs:ignore ?></button>
					<p class="cf-note">Your message goes to the Northern office. We only use your details to reply.</p>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>
