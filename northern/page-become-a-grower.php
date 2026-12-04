<?php
/**
 * Become a grower: what happens next, and a short interest form that reaches the office.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

$nf_state  = nf_grower_state();
$nf_errors = $nf_state['errors'];
$nf_data   = $nf_state['data'];
$nf_crops  = (array) ( $nf_data['crops'] ?? array() );
$nf_return = get_permalink() ? get_permalink() : home_url( '/' );
$nf_val    = fn( string $key ): string => is_string( $nf_data[ $key ] ?? null ) ? $nf_data[ $key ] : '';
$nf_err    = fn( string $key ): string => (string) ( $nf_errors[ $key ] ?? '' );
$nf_aria   = fn( string $key, string $id ): string => $nf_err( $key ) ? ' aria-invalid="true" aria-describedby="' . $id . '"' : '';

nf_hero(
	array(
		'crumb' => 'Become a grower',
		'title' => nf_get( 'bg_title' ),
		'lead'  => nf_get( 'bg_lead' ),
		'img'   => nf_img( 'bg_hero_img' ),
		'alt'   => nf_img_alt( 'bg_hero_img', 'Cherry blossom in an orchard' ),
	)
);
?>
<section class="sec">
	<div class="wrap split" style="align-items:start">
		<div class="prose">
			<h2 class="h3">What happens next</h2>
			<ol class="next-steps">
				<?php for ( $nf_i = 1; $nf_i <= 3; $nf_i++ ) : ?>
					<li><b><?php nf_t( "bg_step{$nf_i}_title" ); ?></b><span><?php nf_t( "bg_step{$nf_i}_text" ); ?></span></li>
				<?php endfor; ?>
			</ol>
			<p class="muted">Rather talk now? Call the main office at <?php nf_phone_link( 'phone_main' ); ?>.</p>
			<div class="actions"><a class="btn btn-line" href="<?php echo esc_url( nf_page_url( 'growers' ) ); ?>">How grower pay works <?php echo nf_arrow(); // phpcs:ignore ?></a></div>
		</div>

		<div class="cf-card" id="grower-form">
			<?php if ( $nf_state['sent'] ) : ?>
				<div class="cf-ready" tabindex="-1" id="gfSent">
					<h3>Thanks, we have your details.</h3>
					<p>They went straight to the Northern office, and someone will call you. If it is urgent, call the main office at <?php nf_phone_link( 'phone_main' ); ?>.</p>
				</div>
			<?php else : ?>
				<form class="cf" id="gfForm" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
					<input type="hidden" name="action" value="nf_grower">
					<input type="hidden" name="nf_return" value="<?php echo esc_url( $nf_return ); ?>">
					<input type="hidden" name="nf_ts" value="<?php echo esc_attr( (string) time() ); ?>">
					<?php wp_nonce_field( 'nf_grower', 'nf_grower_nonce' ); ?>
					<div class="cf-hp" aria-hidden="true"><label for="gfWebsite">Leave this empty</label><input id="gfWebsite" type="text" name="nf_website" tabindex="-1" autocomplete="off"></div>
					<?php if ( $nf_err( 'form' ) ) : ?>
						<p class="cf-alert" role="alert"><?php echo esc_html( $nf_err( 'form' ) ); ?></p>
					<?php endif; ?>
					<div class="cf-row">
						<div class="cf-field"><label for="gfName">Your name</label><input id="gfName" name="nf_g_name" type="text" autocomplete="name" maxlength="100" required value="<?php echo esc_attr( $nf_val( 'name' ) ); ?>"<?php echo $nf_aria( 'name', 'gfNameErr' ); // phpcs:ignore ?>><p class="cf-err" id="gfNameErr"><?php echo esc_html( $nf_err( 'name' ) ); ?></p></div>
						<div class="cf-field"><label for="gfPhone">Phone</label><input id="gfPhone" name="nf_g_phone" type="tel" autocomplete="tel" inputmode="tel" maxlength="40" required value="<?php echo esc_attr( $nf_val( 'phone' ) ); ?>"<?php echo $nf_aria( 'phone', 'gfPhoneErr' ); // phpcs:ignore ?>><p class="cf-err" id="gfPhoneErr"><?php echo esc_html( $nf_err( 'phone' ) ); ?></p></div>
					</div>
					<div class="cf-row">
						<div class="cf-field"><label for="gfEmail">Email <span>optional</span></label><input id="gfEmail" name="nf_g_email" type="email" autocomplete="email" inputmode="email" maxlength="190" value="<?php echo esc_attr( $nf_val( 'email' ) ); ?>"<?php echo $nf_aria( 'email', 'gfEmailErr' ); // phpcs:ignore ?>><p class="cf-err" id="gfEmailErr"><?php echo esc_html( $nf_err( 'email' ) ); ?></p></div>
						<div class="cf-field"><label for="gfWhere">Where is your orchard?</label><input id="gfWhere" name="nf_g_where" type="text" placeholder="Town or area" maxlength="160" required value="<?php echo esc_attr( $nf_val( 'where' ) ); ?>"<?php echo $nf_aria( 'where', 'gfWhereErr' ); // phpcs:ignore ?>><p class="cf-err" id="gfWhereErr"><?php echo esc_html( $nf_err( 'where' ) ); ?></p></div>
					</div>
					<fieldset class="cf-topics" id="gfCrops">
						<legend>What do you grow?</legend>
						<?php foreach ( nf_grower_crops() as $nf_crop ) : ?>
							<label><input type="checkbox" name="nf_g_crops[]" value="<?php echo esc_attr( $nf_crop ); ?>" <?php checked( in_array( $nf_crop, $nf_crops, true ) ); ?>><span><?php echo esc_html( 'Other fruit' === $nf_crop ? 'Other' : $nf_crop ); ?></span></label>
						<?php endforeach; ?>
					</fieldset>
					<p class="cf-err" id="gfCropsErr"><?php echo esc_html( $nf_err( 'crops' ) ); ?></p>
					<div class="cf-row">
						<div class="cf-field"><label for="gfAcres">About how many acres? <span>optional</span></label><input id="gfAcres" name="nf_g_acres" type="text" inputmode="decimal" maxlength="40" value="<?php echo esc_attr( $nf_val( 'acres' ) ); ?>"></div>
						<div class="cf-field"><label for="gfNow">Who packs your fruit now? <span>optional</span></label><input id="gfNow" name="nf_g_now" type="text" maxlength="120" value="<?php echo esc_attr( $nf_val( 'now' ) ); ?>"></div>
					</div>
					<div class="cf-field"><label for="gfMsg">Anything else? <span>optional</span></label><textarea id="gfMsg" name="nf_g_message" rows="3" maxlength="3000"><?php echo esc_textarea( $nf_val( 'message' ) ); ?></textarea></div>
					<button class="btn btn-dark cf-send" type="submit">Send my details <?php echo nf_arrow(); // phpcs:ignore ?></button>
					<p class="cf-note">Your details go to the Northern office. We only use them to contact you about your fruit.</p>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
