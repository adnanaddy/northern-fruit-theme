<?php
/**
 * Contact page: both warehouses, every phone number, and the contact form.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

nf_hero(
	array(
		'crumb' => 'Contact',
		'title' => nf_get( 'contact_title' ),
		'lead'  => nf_get( 'contact_lead' ),
		'img'   => nf_img( 'contact_hero_img' ),
		'alt'   => nf_img_alt( 'contact_hero_img', 'A Northern Fruit bin stenciled 509.884.6651' ),
		'pos'   => '62% 50%',
	)
);
$nf_phones = array(
	'Main office'        => 'phone_main',
	'Sales and shipping' => 'phone_sales',
	'Ice Lakes shipping' => 'phone_icelakes',
);
?>
<section class="sec">
	<div class="wrap" style="display:grid;gap:clamp(64px,8vw,120px)">
		<?php get_template_part( 'template-parts/places' ); ?>
		<?php $nf_map = nf_get( 'map_embed' ); ?>
		<?php if ( $nf_map && str_starts_with( $nf_map, 'https://www.google.com/maps/' ) ) : ?>
			<div class="nf-map" id="map"><iframe src="<?php echo esc_url( $nf_map ); ?>" title="Map of the Northern and Ice Lakes warehouses" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
		<?php endif; ?>
		<div class="split" style="align-items:start">
			<div style="display:grid;gap:20px">
				<h2 class="h2">Phone numbers</h2>
				<p class="lead muted">Prefer to write? Use the form below, or <a href="<?php echo esc_url( nf_page_url( 'email-resume-2' ) ); ?>">send a resume</a>.</p>
			</div>
			<dl class="phones">
				<?php foreach ( $nf_phones as $nf_label => $nf_key ) : ?>
					<div><dt><?php echo esc_html( $nf_label ); ?></dt><dd><?php nf_phone_link( $nf_key, 'num' ); ?><?php nf_copy_button( nf_get( $nf_key ) ); ?></dd></div>
				<?php endforeach; ?>
				<div><dt>Fax</dt><dd><span class="num"><?php nf_t( 'phone_fax' ); ?></span><?php nf_copy_button( nf_get( 'phone_fax' ) ); ?></dd></div>
			</dl>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/contact-form' );
get_footer();
