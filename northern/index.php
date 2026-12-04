<?php
/**
 * News list, archives and search results.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

if ( is_search() ) {
	/* translators: %s: search terms. */
	$nf_title = sprintf( 'Search results for "%s"', get_search_query() );
} elseif ( is_archive() ) {
	$nf_title = wp_strip_all_tags( get_the_archive_title() );
} else {
	$nf_title = 'News';
}

nf_hero(
	array(
		'crumb' => $nf_title,
		'title' => $nf_title,
		'plain' => true,
	)
);
?>
<section class="sec">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<ul class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<a href="<?php the_permalink(); ?>">
							<span class="post-date"><?php echo esc_html( get_the_date() ); ?></span>
							<b><?php the_title(); ?></b>
							<span class="post-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
			<div class="pager"><?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?></div>
		<?php else : ?>
			<p class="lead muted">Nothing here yet.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
