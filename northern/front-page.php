<?php
/**
 * Home page.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();
$nf_people = nf_people();
?>
<section class="phero home-hero dark">
	<canvas id="petals" aria-hidden="true"></canvas>
	<div class="wrap">
		<div class="copy">
			<p class="kicker"><?php nf_t( 'home_kicker' ); ?></p>
			<h1><?php echo nf_title_words( nf_get( 'home_title' ) ); // phpcs:ignore -- escaped per word. ?></h1>
			<p class="lead"><?php nf_t( 'home_lead' ); ?></p>
			<div class="actions">
				<a class="btn btn-light" href="<?php echo esc_url( nf_page_url( 'apple-program' ) ); ?>">Explore our fruit <?php echo nf_arrow(); // phpcs:ignore ?></a>
				<a class="btn btn-ghost" href="<?php echo esc_url( nf_page_url( 'growers' ) ); ?>">For growers</a>
			</div>
		</div>
		<div class="art">
			<div class="arch"><img src="<?php echo esc_url( nf_img( 'home_hero_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'home_hero_img', 'A heavy cluster of dark red cherries hanging among sunlit leaves' ) ); ?>" width="1080" height="1620" style="object-position:50% 40%" fetchpriority="high"></div>
			<div class="orb"><img src="<?php echo esc_url( nf_img( 'home_orb_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'home_orb_img', 'A red apple on the branch' ) ); ?>" width="1200" height="1600"></div>
			<div class="seal" aria-hidden="true">
				<svg viewBox="0 0 120 120">
					<defs><path id="ring" d="M60,60 m-48,0 a48,48 0 1,1 96,0 a48,48 0 1,1 -96,0"/></defs>
					<g class="ring"><text><textPath href="#ring">ESTABLISHED 1928 &#8226; EAST WENATCHEE &#8226; WASHINGTON &#8226;</textPath></text></g>
					<circle cx="60" cy="60" r="33" fill="none" stroke="currentColor" stroke-opacity=".45"/>
					<text class="nf" x="60" y="70" text-anchor="middle">NF</text>
				</svg>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/home-help', null, array( 'part' => 'season' ) ); ?>

<section class="sec">
	<div class="wrap">
		<p class="statement rise"><?php nf_t( 'home_statement' ); ?></p>
		<div class="facts rise">
			<?php for ( $nf_i = 1; $nf_i <= 3; $nf_i++ ) : ?>
				<?php if ( nf_get( "fact{$nf_i}_num" ) ) : ?>
					<div class="fact"><b><?php nf_t( "fact{$nf_i}_num" ); ?></b><span><?php nf_t( "fact{$nf_i}_text" ); ?></span></div>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/home-help', null, array( 'part' => 'paths' ) ); ?>

<section class="sec story" aria-labelledby="story-h">
	<div class="wrap">
		<div class="story-head">
			<h2 class="h2" id="story-h"><?php nf_t( 'story_title' ); ?></h2>
			<p class="lead muted"><?php nf_t( 'story_lead' ); ?></p>
		</div>
		<div class="story-grid">
			<div class="story-stage" aria-hidden="true">
				<?php for ( $nf_i = 1; $nf_i <= 4; $nf_i++ ) : ?>
					<img<?php echo 1 === $nf_i ? ' class="on"' : ''; ?> src="<?php echo esc_url( nf_img( "step{$nf_i}_img" ) ); ?>" alt="" width="1100" height="1466" loading="lazy">
				<?php endfor; ?>
				<span class="count" id="storyCount">1 of 4</span>
			</div>
			<div class="steps">
				<?php for ( $nf_i = 1; $nf_i <= 4; $nf_i++ ) : ?>
					<article class="step<?php echo 1 === $nf_i ? ' on' : ''; ?>" data-i="<?php echo (int) ( $nf_i - 1 ); ?>">
						<div class="inline"><img src="<?php echo esc_url( nf_img( "step{$nf_i}_img" ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( "step{$nf_i}_img", nf_get( "step{$nf_i}_title" ) ) ); ?>" width="1100" height="825" loading="lazy"></div>
						<span class="num"><?php echo esc_html( sprintf( '%02d', $nf_i ) ); ?></span>
						<h3><?php nf_t( "step{$nf_i}_title" ); ?></h3>
						<p><?php nf_t( "step{$nf_i}_text" ); ?></p>
					</article>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</section>

<section class="sec" aria-label="Our fruit">
	<div class="wrap">
		<div class="programs">
			<a class="prog zoom" href="<?php echo esc_url( nf_page_url( 'apple-program' ) ); ?>"><img src="<?php echo esc_url( nf_img( 'card_apples_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'card_apples_img', 'Red apples on a branch' ) ); ?>" width="1100" height="1466" loading="lazy">
				<div class="cap"><div><h3>Apples</h3><p><?php nf_t( 'card_apples_text' ); ?></p></div><span class="circle"><?php echo nf_arrow(); // phpcs:ignore ?></span></div></a>
			<a class="prog zoom" href="<?php echo esc_url( nf_page_url( 'cherry-program' ) ); ?>"><img src="<?php echo esc_url( nf_img( 'card_cherries_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'card_cherries_img', 'A cluster of ripe cherries' ) ); ?>" width="1080" height="1620" loading="lazy" style="object-position:50% 35%">
				<div class="cap"><div><h3>Cherries</h3><p><?php nf_t( 'card_cherries_text' ); ?></p></div><span class="circle"><?php echo nf_arrow(); // phpcs:ignore ?></span></div></a>
		</div>
	</div>
</section>

<section class="sec dark" aria-labelledby="bel-h">
	<div class="wrap">
		<div class="split" style="align-items:end">
			<h2 class="h2" id="bel-h"><?php nf_t( 'beliefs_title' ); ?></h2>
			<p class="lead muted"><?php nf_t( 'beliefs_lead' ); ?></p>
		</div>
		<?php $nf_beliefs = array_values( array_filter( range( 1, 5 ), fn( $n ) => '' !== nf_get( "belief{$n}_quote" ) ) ); ?>
		<div class="bel-grid">
			<div class="bel-pin" aria-hidden="true">
				<span class="bel-count"><b id="belNum">1</b>of <?php echo count( $nf_beliefs ); ?></span>
				<div class="bel-quotes">
					<?php foreach ( $nf_beliefs as $nf_k => $nf_n ) : ?>
						<q<?php echo 0 === $nf_k ? ' class="on"' : ''; ?>><?php nf_t( "belief{$nf_n}_quote" ); ?></q>
					<?php endforeach; ?>
				</div>
				<div class="bel-dots"><?php foreach ( $nf_beliefs as $nf_k => $nf_n ) : ?><i<?php echo 0 === $nf_k ? ' class="on"' : ''; ?>></i><?php endforeach; ?></div>
			</div>
			<ol class="bel-steps">
				<?php foreach ( $nf_beliefs as $nf_k => $nf_n ) : ?>
					<li class="bel-step<?php echo 0 === $nf_k ? ' on' : ''; ?>" data-i="<?php echo (int) $nf_k; ?>">
						<div class="frame"><img src="<?php echo esc_url( nf_img( "belief{$nf_n}_img" ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( "belief{$nf_n}_img", '' ) ); ?>" width="1000" height="750" loading="lazy"></div>
						<q class="bel-inline"><?php nf_t( "belief{$nf_n}_quote" ); ?></q>
						<p><?php nf_h( "belief{$nf_n}_proof" ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
			<ul class="beliefs-list">
				<?php foreach ( $nf_beliefs as $nf_k => $nf_n ) : ?>
					<li class="belief<?php echo 0 === $nf_k ? ' on' : ''; ?>" data-i="<?php echo (int) $nf_k; ?>"><q><?php nf_t( "belief{$nf_n}_quote" ); ?></q><p><?php nf_h( "belief{$nf_n}_proof" ); ?></p></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>

<?php if ( $nf_people ) : ?>
<section class="sec" aria-labelledby="faces-h">
	<div class="wrap faces-head">
		<div style="display:grid;gap:18px;max-width:40em">
			<h2 class="h2" id="faces-h"><?php nf_t( 'faces_title' ); ?></h2>
			<p class="lead muted"><?php nf_t( 'faces_lead' ); ?></p>
		</div>
		<a class="btn btn-dark" href="<?php echo esc_url( nf_page_url( 'team' ) ); ?>">Meet the team <?php echo nf_arrow(); // phpcs:ignore ?></a>
	</div>
	<div class="marquee"><div class="track">
		<?php foreach ( array( false, true ) as $nf_copy ) : ?>
			<?php foreach ( $nf_people as $nf_person ) : ?>
				<?php nf_person_card( $nf_person, 'face', false, $nf_copy ); ?>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</div></div>
</section>
<?php endif; ?>

<section class="band" aria-labelledby="grow-h">
	<img src="<?php echo esc_url( nf_img( 'band_img' ) ); ?>" alt="<?php echo esc_attr( nf_img_alt( 'band_img', 'Sunset over the foothills above Wenatchee' ) ); ?>" width="1536" height="952" loading="lazy">
	<div class="wrap">
		<h2 id="grow-h"><?php nf_t( 'grow_title' ); ?></h2>
		<p><?php nf_t( 'grow_text' ); ?></p>
		<div class="actions"><a class="btn btn-light" href="<?php echo esc_url( nf_page_url( 'growers' ) ); ?>">How growers are paid <?php echo nf_arrow(); // phpcs:ignore ?></a></div>
	</div>
</section>
<?php
get_footer();
