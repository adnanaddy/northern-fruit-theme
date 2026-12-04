<?php
/**
 * Apples page (keeps the old /apple-program/ address).
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

nf_hero(
	array(
		'crumb' => 'Our fruit',
		'title' => nf_get( 'apples_title' ),
		'lead'  => nf_get( 'apples_lead' ),
		'img'   => nf_img( 'apples_hero_img' ),
		'alt'   => nf_img_alt( 'apples_hero_img', 'Red apples hanging in the canopy' ),
	)
);
?>
<section class="sec">
	<div class="wrap split">
		<div class="frame zoom" style="aspect-ratio:3/2;max-width:540px;width:100%;justify-self:center"><img src="<?php echo esc_url( nf_img( 'apples_s1_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'apples_s1_img', 'Green apples moving through the Greefa sizer' ) ); ?>" width="500" height="333" loading="lazy"></div>
		<div class="prose rise">
			<h2 class="h3"><?php nf_t( 'apples_s1_title' ); ?></h2>
			<?php nf_paras( 'apples_s1_text' ); ?>
			<dl class="kv"><div><dt>Optical sorting</dt><dd>Greefa IQS4</dd></div><div><dt>Sorts for</dt><dd>Size, color, defects</dd></div><div><dt>Handling</dt><dd>Flap release</dd></div></dl>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:0">
	<div class="wrap split flip">
		<div class="frame zoom" style="aspect-ratio:4/5"><img src="<?php echo esc_url( nf_img( 'apples_s2_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'apples_s2_img', 'A bin of Granny Smith apples' ) ); ?>" width="1000" height="1333" loading="lazy"></div>
		<div class="prose rise">
			<h2 class="h3"><?php nf_t( 'apples_s2_title' ); ?></h2>
			<?php nf_paras( 'apples_s2_text' ); ?>
			<div class="actions" style="margin-top:8px"><a class="btn btn-line" href="<?php echo esc_url( nf_page_url( 'growers' ) ); ?>">How grower pay works <?php echo nf_arrow(); // phpcs:ignore ?></a></div>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/sizer', null, array( 'mode' => 'apples', 'video' => nf_get( 'apples_video' ) ) );
nf_next( 'Cherries', 'cherry-program' );
get_footer();
