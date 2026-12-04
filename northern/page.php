<?php
/**
 * Any other page (resume form, insurance files, SMS terms, video, Saddle Rock, and new pages).
 * Shows the page's own content from the editor, including plugin forms and embeds.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	nf_hero(
		array(
			'crumb' => get_the_title(),
			'title' => get_the_title(),
			'lead'  => has_excerpt() ? get_the_excerpt() : '',
			'plain' => true,
		)
	);
	?>
	<section class="sec">
		<div class="wrap">
			<article class="entry">
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();
