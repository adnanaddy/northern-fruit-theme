<?php
/**
 * Page not found.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
get_header();

nf_hero(
	array(
		'crumb' => 'Not found',
		'title' => 'This page has moved.',
		'lead'  => 'The page you followed is not here. The links below cover everything on the site.',
		'plain' => true,
	)
);
?>
<section class="sec">
	<div class="wrap">
		<ul class="post-list">
			<?php foreach ( array_merge( nf_menu_links( 'primary' ), nf_menu_links( 'footer' ) ) as $nf_link ) : ?>
				<li><a href="<?php echo esc_url( $nf_link['url'] ); ?>"><b><?php echo esc_html( $nf_link['title'] ); ?></b></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php
get_footer();
