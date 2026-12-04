<?php
/**
 * Home page: the "What's in season" strip and "How can we help?" cards.
 * Expects $args['part']: season or paths.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

if ( 'season' === ( $args['part'] ?? '' ) ) :
	?>
	<section class="season" aria-label="What's in season">
		<div class="wrap">
			<div class="season-now">
				<span class="live" aria-hidden="true"></span>
				<div><b id="ssNow">Apples shipping from storage</b><span id="ssNext"></span></div>
			</div>
			<div class="season-chart" aria-hidden="true">
				<div class="season-row"><span>Apples</span><div class="season-track"><i class="seg store"></i><i class="seg apple" id="segApple"></i></div></div>
				<div class="season-row"><span>Cherries</span><div class="season-track"><i class="seg cherry" id="segCherry"></i></div></div>
				<div class="season-months"><span></span><div><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span></div></div>
				<i class="season-today" id="ssToday"></i>
			</div>
			<a class="btn btn-ghost season-cta" href="<?php echo esc_url( nf_contact_url( 'Buying fruit' ) ); ?>">Ask about availability</a>
		</div>
	</section>
	<?php
	return;
endif;

$nf_icons = array(
	'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8l9-4 9 4-9 4z"/><path d="M3 8v8l9 4 9-4V8"/><path d="M12 12v8"/></svg>',
	'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21v-7"/><path d="M12 14c-4 0-7-2.6-7-6a7 7 0 0 1 14 0c0 3.4-3 6-7 6z"/><circle cx="9" cy="8" r="1"/><circle cx="14" cy="6.5" r="1"/><circle cx="14.5" cy="10" r="1"/></svg>',
	'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 11V5.5a1.5 1.5 0 0 1 3 0V10"/><path d="M11 9.5V4a1.5 1.5 0 0 1 3 0v6"/><path d="M14 9.5V5.5a1.5 1.5 0 0 1 3 0V13c0 4.4-2.6 8-7 8-3 0-4.7-1.5-6.3-4.2L2 13.5a1.5 1.5 0 0 1 2.6-1.5L8 15"/></svg>',
);
$nf_paths = array(
	array( 'phone_sales', 'Sales and shipping', nf_contact_url( 'Buying fruit' ), 'Message sales' ),
	array( 'phone_main', 'Main office', nf_page_url( 'become-a-grower' ), 'Become a grower' ),
	array( 'phone_main', 'Main office', nf_page_url( 'careers' ), 'See how to apply' ),
);
?>
<section class="sec paths" aria-labelledby="paths-h">
	<div class="wrap">
		<div class="split" style="align-items:end;margin-bottom:clamp(36px,5vw,64px)">
			<h2 class="h2" id="paths-h"><?php nf_t( 'paths_title' ); ?></h2>
			<p class="lead muted"><?php nf_t( 'paths_lead' ); ?></p>
		</div>
		<div class="path-grid">
			<?php foreach ( $nf_paths as $nf_i => $nf_path ) : ?>
				<?php $nf_n = $nf_i + 1; ?>
				<article class="path">
					<span class="path-ico"><?php echo $nf_icons[ $nf_i ]; // phpcs:ignore -- fixed markup. ?></span>
					<h3><?php nf_t( "path{$nf_n}_title" ); ?></h3>
					<p><?php nf_t( "path{$nf_n}_text" ); ?></p>
					<p class="path-phone"><small><?php echo esc_html( $nf_path[1] ); ?></small><?php nf_phone_link( $nf_path[0] ); ?></p>
					<a class="btn btn-dark" href="<?php echo esc_url( $nf_path[2] ); ?>"><?php echo esc_html( $nf_path[3] ); ?> <?php echo nf_arrow(); // phpcs:ignore ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
