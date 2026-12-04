<?php
/**
 * Careers: where people can work, and the two ways to apply.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

nf_hero(
	array(
		'crumb' => 'Careers',
		'title' => nf_get( 'jobs_title' ),
		'lead'  => nf_get( 'jobs_lead' ),
		'img'   => nf_img( 'jobs_hero_img' ),
		'alt'   => nf_img_alt( 'jobs_hero_img', 'Granny Smith apples' ),
	)
);
?>
<section class="sec">
	<div class="wrap">
		<div class="split" style="align-items:end;margin-bottom:clamp(36px,5vw,64px)">
			<h2 class="h2"><?php nf_t( 'jobs_areas_title' ); ?></h2>
			<p class="lead muted"><?php nf_t( 'jobs_areas_lead' ); ?></p>
		</div>
		<div class="job-grid">
			<?php for ( $nf_i = 1; $nf_i <= 4; $nf_i++ ) : ?>
				<?php if ( nf_get( "job{$nf_i}_title" ) ) : ?>
					<article class="job">
						<h3><?php nf_t( "job{$nf_i}_title" ); ?></h3>
						<p><?php nf_t( "job{$nf_i}_text" ); ?></p>
						<a class="btn btn-line" href="<?php echo esc_url( nf_contact_url( 'Jobs' ) ); ?>">Ask about these jobs</a>
					</article>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
	</div>
</section>

<section class="sec dark">
	<div class="wrap">
		<div class="split" style="align-items:end;margin-bottom:clamp(36px,5vw,56px)">
			<h2 class="h2">How to apply</h2>
			<p class="lead muted">Two ways. Pick whichever is easier for you.</p>
		</div>
		<ol class="apply">
			<li><span class="num">1</span><h3>Send your resume</h3><p>Upload it online and tell us where you would like to start.</p><a class="btn btn-light" href="<?php echo esc_url( nf_page_url( 'email-resume-2' ) ); ?>">Send your resume <?php echo nf_arrow(); // phpcs:ignore ?></a></li>
			<li><span class="num">2</span><h3>Or apply in person</h3><p>Come by the main office at <?php echo esc_html( preg_replace( '/\s*\n\s*/', ', ', nf_get( 'addr_northern' ) ) ); ?>.</p><a class="btn btn-ghost" href="<?php echo esc_url( nf_directions_url( 'addr_northern' ) ); ?>" target="_blank" rel="noopener">Get directions</a></li>
		</ol>
		<p class="apply-call">Questions? Call the main office at <?php nf_phone_link( 'phone_main' ); ?>.</p>
	</div>
</section>
<?php
get_footer();
