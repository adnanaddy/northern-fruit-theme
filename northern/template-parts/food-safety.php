<?php
/**
 * The food safety band (Growers page and the Food safety page).
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

$nf_certs = array_filter( array_map( 'trim', explode( ',', nf_get( 'fs_certs' ) ) ) );
?>
<section class="sec dark" id="food-safety">
	<div class="wrap split" style="align-items:start">
		<div style="display:grid;gap:20px">
			<h2 class="h2"><?php nf_t( 'fs_title' ); ?></h2>
			<p class="lead muted"><?php nf_t( 'fs_text' ); ?></p>
		</div>
		<div class="certs" style="align-self:end">
			<?php foreach ( $nf_certs as $nf_cert ) : ?>
				<span><?php echo esc_html( $nf_cert ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>
</section>
