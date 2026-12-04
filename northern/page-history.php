<?php
/**
 * Our story page (keeps the old /history/ address).
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();
$nf_owners = nf_people( true );

nf_hero(
	array(
		'crumb' => 'Our story',
		'title' => nf_get( 'story_page_title' ),
		'lead'  => nf_get( 'story_page_lead' ),
		'img'   => nf_img( 'story_hero_img' ),
		'alt'   => nf_img_alt( 'story_hero_img', 'Cherry blossom in an orchard' ),
	)
);
?>
<section class="sec">
	<div class="wrap">
		<ol class="timeline">
			<?php for ( $nf_i = 1; $nf_i <= 8; $nf_i++ ) : ?>
				<?php
				$nf_year = nf_get( "tl{$nf_i}_year" );
				if ( '' === $nf_year && '' === nf_get( "tl{$nf_i}_title" ) ) {
					continue;
				}
				?>
				<li class="tl rise"><span class="yr<?php echo preg_match( '/\d/', $nf_year ) ? '' : ' word'; ?>"><?php echo esc_html( $nf_year ); ?></span><div><h3><?php nf_t( "tl{$nf_i}_title" ); ?></h3><p><?php nf_t( "tl{$nf_i}_text" ); ?></p></div></li>
			<?php endfor; ?>
		</ol>
	</div>
</section>

<?php if ( $nf_owners ) : ?>
<section class="sec dark">
	<div class="wrap">
		<div class="split" style="align-items:end;margin-bottom:clamp(40px,5vw,72px)">
			<h2 class="h2"><?php nf_t( 'owners_title' ); ?></h2>
			<p class="lead muted"><?php nf_t( 'owners_lead' ); ?></p>
		</div>
		<div class="owners">
			<?php foreach ( $nf_owners as $nf_person ) : ?>
				<?php nf_person_card( $nf_person, 'card big' ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>
<?php
nf_next( 'Our team', 'team' );
get_footer();
