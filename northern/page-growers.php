<?php
/**
 * Growers page.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

nf_hero(
	array(
		'crumb' => 'Growers',
		'title' => nf_get( 'growers_title' ),
		'lead'  => nf_get( 'growers_lead' ),
		'img'   => nf_img( 'growers_hero_img' ),
		'alt'   => nf_img_alt( 'growers_hero_img', 'Two red apples beside the trunk' ),
		'long'  => true,
	)
);
?>
<section class="sec">
	<div class="wrap">
		<div class="split" style="align-items:end">
			<h2 class="h2"><?php nf_t( 'how_title' ); ?></h2>
			<p class="lead muted"><?php nf_t( 'how_lead' ); ?></p>
		</div>
		<ol class="howto">
			<?php for ( $nf_i = 1; $nf_i <= 4; $nf_i++ ) : ?>
				<li><span class="num"><?php echo (int) $nf_i; ?></span><h3><?php nf_t( "how{$nf_i}_title" ); ?></h3><p><?php nf_t( "how{$nf_i}_text" ); ?></p></li>
			<?php endfor; ?>
		</ol>
	</div>
</section>

<section class="sec" style="padding-top:0">
	<div class="wrap split">
		<div class="prose rise">
			<h2 class="h3"><?php nf_t( 'return_title' ); ?></h2>
			<?php nf_paras( 'return_text' ); ?>
			<div class="actions" style="margin-top:8px"><a class="btn btn-dark" href="<?php echo esc_url( nf_page_url( 'become-a-grower' ) ); ?>">Become a grower <?php echo nf_arrow(); // phpcs:ignore ?></a><a class="btn btn-line" href="<?php echo esc_url( nf_contact_url( 'Growing with Northern' ) ); ?>">Ask a question</a></div>
		</div>
		<div class="pay">
			<div class="seg" role="group" aria-label="Compare pay models">
				<button type="button" id="payPool" aria-pressed="false">Pool average</button>
				<button type="button" id="payInd" aria-pressed="true">Individual account</button>
			</div>
			<div class="bars" aria-hidden="true"><i class="a"></i><i class="b" style="transform:scaleY(.74)"></i><i class="c" style="transform:scaleY(.5)"></i></div>
			<div class="bar-lab"><div><b>Grower A</b><span>Excellent fruit</span></div><div><b>Grower B</b><span>Good fruit</span></div><div><b>Grower C</b><span>Fair fruit</span></div></div>
			<p class="pay-note" id="payNote" aria-live="polite"><b>Individual account:</b> each grower earns what their own fruit sells for.</p>
			<p class="pay-note">An illustration of the idea, not real prices.</p>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/food-safety' ); ?>
<?php
nf_next( 'Our story', 'history' );
get_footer();
