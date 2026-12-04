<?php
/**
 * Cherries page (keeps the old /cherry-program/ address).
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

nf_hero(
	array(
		'crumb' => 'Our fruit',
		'title' => nf_get( 'cherries_title' ),
		'lead'  => nf_get( 'cherries_lead' ),
		'img'   => nf_img( 'cherries_hero_img' ),
		'alt'   => nf_img_alt( 'cherries_hero_img', 'Ripe dark cherries on the branch' ),
		'pos'   => '50% 38%',
	)
);
?>
<section class="sec">
	<div class="wrap split">
		<div class="frame zoom" style="aspect-ratio:4/5"><img src="<?php echo esc_url( nf_img( 'cherries_s1_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'cherries_s1_img', 'Cherry blossom against a spring sky' ) ); ?>" width="1100" height="1466" loading="lazy"></div>
		<div class="prose rise">
			<h2 class="h3"><?php nf_t( 'cherries_s1_title' ); ?></h2>
			<?php nf_paras( 'cherries_s1_text' ); ?>
			<dl class="kv"><div><dt>First U.S. line</dt><dd>2012</dd></div><div><dt>Second line</dt><dd>2013</dd></div><div><dt>Sizer</dt><dd>Cherry Vision 3.0</dd></div></dl>
		</div>
	</div>
</section>

<section class="sec" style="padding-top:0">
	<div class="wrap split flip">
		<div class="frame zoom" style="aspect-ratio:3/2"><img src="<?php echo esc_url( nf_img( 'cherries_s2_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'cherries_s2_img', 'A Northern Fruit bin stenciled with the office number' ) ); ?>" width="1080" height="720" loading="lazy"></div>
		<div class="prose rise">
			<h2 class="h3"><?php nf_t( 'cherries_s2_title' ); ?></h2>
			<?php nf_paras( 'cherries_s2_text' ); ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/sizer', null, array( 'mode' => 'cherries', 'video' => nf_get( 'cherries_video' ) ) );
nf_next( 'Growers', 'growers' );
get_footer();
