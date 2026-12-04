<?php
/**
 * A single news post.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	nf_hero(
		array(
			'crumb' => 'News',
			'title' => get_the_title(),
			'lead'  => get_the_date(),
			'plain' => true,
		)
	);
	?>
	<section class="sec">
		<div class="wrap">
			<article class="entry">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-photo"><?php the_post_thumbnail( 'large' ); ?></figure>
				<?php endif; ?>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</article>
			<nav class="entry-nav" aria-label="More news">
				<span><?php previous_post_link( '%link', '&larr; %title' ); ?></span>
				<span><?php next_post_link( '%link', '%title &rarr;' ); ?></span>
			</nav>
		</div>
	</section>
	<?php
endwhile;

get_footer();
