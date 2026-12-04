<?php
/**
 * Team page: every team member with photo, filterable by department, then the contact form.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();
$nf_people = nf_people();
$nf_depts  = nf_departments();

nf_hero(
	array(
		'crumb' => 'Team',
		'title' => nf_get( 'team_title' ),
		'lead'  => nf_get( 'team_lead' ),
		'img'   => nf_img( 'team_hero_img' ),
		'alt'   => nf_img_alt( 'team_hero_img', 'Apples on the tree' ),
		'long'  => true,
	)
);
?>
<section class="sec">
	<div class="wrap">
		<?php if ( $nf_people ) : ?>
			<?php if ( count( $nf_depts ) > 1 ) : ?>
				<div class="filters" role="group" aria-label="Filter by team" id="filters">
					<button class="chip" type="button" aria-pressed="true" data-f="all">Everyone</button>
					<?php foreach ( $nf_depts as $nf_dept ) : ?>
						<button class="chip" type="button" aria-pressed="false" data-f="<?php echo esc_attr( $nf_dept->slug ); ?>"><?php echo esc_html( $nf_dept->name ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="grid" id="grid">
				<?php foreach ( $nf_people as $nf_i => $nf_person ) : ?>
					<?php nf_person_card( $nf_person, 'card', true, false, min( $nf_i, 12 ) * 40 ); ?>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="lead muted">Team members will appear here once they are added under Team members in the dashboard.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/contact-form' );
get_footer();
