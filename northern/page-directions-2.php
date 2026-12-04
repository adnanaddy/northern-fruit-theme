<?php
/**
 * Directions page (keeps the old /directions-2/ address), with the company's Google map.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

nf_hero(
	array(
		'crumb' => 'Directions',
		'title' => nf_get( 'directions_title' ),
		'lead'  => nf_get( 'directions_lead' ),
		'plain' => true,
	)
);
$nf_map = nf_get( 'map_embed' );
?>
<section class="sec">
	<div class="wrap" style="display:grid;gap:clamp(40px,5vw,72px)">
		<?php get_template_part( 'template-parts/places' ); ?>
		<?php if ( $nf_map && str_starts_with( $nf_map, 'https://www.google.com/maps/' ) ) : ?>
			<div class="nf-map"><iframe src="<?php echo esc_url( $nf_map ); ?>" title="Map of Northern and Ice Lakes warehouses" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
		<?php endif; ?>
		<dl class="phones">
			<div><dt>Office, both warehouses</dt><dd><?php nf_phone_link( 'phone_main', 'num' ); ?></dd></div>
			<div><dt>Shipping, both warehouses</dt><dd><?php nf_phone_link( 'phone_sales', 'num' ); ?></dd></div>
		</dl>
	</div>
</section>
<?php
get_footer();
