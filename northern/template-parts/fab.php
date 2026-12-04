<?php
/**
 * The floating "Talk to us" button on every page.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="fab" id="fab">
	<div class="fab-panel" id="fabPanel" role="dialog" aria-label="Contact Northern" hidden>
		<p class="fab-title">Talk to us</p>
		<a class="fab-row" href="<?php echo esc_url( nf_tel( nf_get( 'phone_main' ) ), array( 'tel' ) ); ?>"><span class="fab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span><span><b>Call the office</b><small><?php nf_t( 'phone_main' ); ?></small></span></a>
		<a class="fab-row" href="<?php echo esc_url( nf_tel( nf_get( 'phone_sales' ) ), array( 'tel' ) ); ?>"><span class="fab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8l9-4 9 4-9 4z"/><path d="M3 8v8l9 4 9-4V8"/></svg></span><span><b>Sales and shipping</b><small><?php nf_t( 'phone_sales' ); ?></small></span></a>
		<a class="fab-row" href="<?php echo esc_url( nf_contact_url( 'Something else' ) ); ?>"><span class="fab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H8l-4 4z"/></svg></span><span><b>Send a message</b><small>We reply by email</small></span></a>
		<a class="fab-row" href="<?php echo esc_url( nf_page_url( 'contact' ) . '#map' ); ?>"><span class="fab-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><b>Get directions</b><small>Northern and Ice Lakes</small></span></a>
	</div>
	<button class="fab-btn" id="fabBtn" type="button" aria-expanded="false" aria-controls="fabPanel"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v11H8l-4 4z"/></svg><span>Talk to us</span></button>
</div>
