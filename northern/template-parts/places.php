<?php
/**
 * The two warehouse cards (Contact and Directions pages).
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

$nf_places = array(
	array( 'Northern', 'addr_northern', 'place1_img', '50% 60%' ),
	array( 'Ice Lakes', 'addr_icelakes', 'place2_img', '50% 50%' ),
);
?>
<div class="places">
	<?php foreach ( $nf_places as $nf_place ) : ?>
		<article class="place">
			<div class="frame"><img src="<?php echo esc_url( nf_img( $nf_place[2] ) ); ?>" alt="" width="1200" height="675" style="object-position:<?php echo esc_attr( $nf_place[3] ); ?>" loading="lazy"></div>
			<div class="body">
				<h3><?php echo esc_html( $nf_place[0] ); ?></h3>
				<address><?php nf_address( $nf_place[1] ); ?></address>
				<div class="place-actions"><a class="btn btn-dark" href="<?php echo esc_url( nf_directions_url( $nf_place[1] ) ); ?>" target="_blank" rel="noopener">Get directions <?php echo nf_arrow(); // phpcs:ignore ?></a><button class="copybtn" type="button" data-copy="<?php echo esc_attr( preg_replace( '/\s*\n\s*/', ', ', nf_get( $nf_place[1] ) ) ); ?>">Copy address</button></div>
			</div>
		</article>
	<?php endforeach; ?>
</div>
