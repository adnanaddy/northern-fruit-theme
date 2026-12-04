<?php
/**
 * The animated optical sizer, plus the video link.
 * Expects $args: mode (apples|cherries), video (URL).
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

$nf_mode  = ( $args['mode'] ?? 'apples' ) === 'cherries' ? 'cherries' : 'apples';
$nf_video = (string) ( $args['video'] ?? '' );
$nf_copy  = 'apples' === $nf_mode
	? array(
		'text'  => 'Apples are sized by count, the number that fill a 40-pound box. A 72 is a big apple and a 125 is a small one. The camera reads each apple and a flap sets it down at its outlet.',
		'label' => 'Animated sizer sorting apples into count sizes 72 to 125, with blemished fruit going to culls',
		'watch' => 'Watch the apple line',
	)
	: array(
		'text'  => 'Cherries are sized by row, how many fit across the top of a packed box. A 9 row cherry is bigger than an 11 row. The camera reads every cherry for size and color before it reaches the packers.',
		'label' => 'Animated sizer sorting cherries into row sizes 9 to 11, with blemished fruit going to culls',
		'watch' => 'Watch the cherry line',
	);
?>
<section class="sec" style="padding-top:0">
	<div class="wrap" style="display:grid;gap:16px">
		<div class="sizer" data-mode="<?php echo esc_attr( $nf_mode ); ?>">
			<div class="sizer-top">
				<div><h3>Watch the sizer work</h3><p><?php echo esc_html( $nf_copy['text'] ); ?></p></div>
				<button class="chip sizer-pause" type="button" aria-pressed="false">Pause</button>
			</div>
			<canvas role="img" aria-label="<?php echo esc_attr( $nf_copy['label'] ); ?>"></canvas>
			<div class="sizer-foot"><span>Sized while you watched: <b class="s-total">0</b></span><span>Most common size: <b class="s-top">-</b></span></div>
		</div>
		<?php if ( $nf_video ) : ?>
			<a class="video" href="<?php echo esc_url( $nf_video ); ?>" target="_blank" rel="noopener">
				<span class="play"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 4l14 8-14 8z"/></svg></span>
				<span><b><?php echo esc_html( $nf_copy['watch'] ); ?></b><span>Opens on YouTube</span></span>
			</a>
		<?php endif; ?>
	</div>
</section>
