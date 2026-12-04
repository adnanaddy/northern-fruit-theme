<?php
/**
 * Food safety page.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

nf_hero(
	array(
		'crumb' => 'Food safety',
		'title' => nf_get( 'fs_title' ),
		'lead'  => 'Certified growers and warehouses, from the orchard to the box.',
		'plain' => true,
	)
);
?>
<section class="sec">
	<div class="wrap split" style="align-items:start">
		<div class="prose">
			<h2 class="h3">How we keep fruit safe</h2>
			<p><?php nf_t( 'fs_text' ); ?></p>
			<div class="actions" style="margin-top:8px"><a class="btn btn-dark" href="<?php echo esc_url( nf_page_url( 'contact' ) ); ?>">Ask our sales team <?php echo nf_arrow(); // phpcs:ignore ?></a></div>
		</div>
		<div class="certs">
			<?php foreach ( array_filter( array_map( 'trim', explode( ',', nf_get( 'fs_certs' ) ) ) ) as $nf_cert ) : ?>
				<span><?php echo esc_html( $nf_cert ); ?></span>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
nf_next( 'Growers', 'growers' );
get_footer();
