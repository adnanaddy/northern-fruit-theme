<?php
/**
 * Site footer: main phone, both warehouses, links and the big wordmark.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="foot dark">
	<div class="wrap">
		<div class="foot-top">
			<div><a class="foot-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Northern Fruit Company home"><?php nf_logo( 'logo-img' ); ?></a><small>Call the main office</small><div class="foot-phone"><?php nf_phone_link( 'phone_main' ); ?><?php nf_copy_button( nf_get( 'phone_main' ) ); ?></div></div>
			<p class="muted" style="max-width:28em"><?php nf_t( 'footer_line' ); ?></p>
		</div>
		<div class="foot-cols">
			<div><h4>Northern</h4><address><?php nf_address( 'addr_northern' ); ?></address><a href="<?php echo esc_url( nf_maps_url( 'addr_northern' ) ); ?>" target="_blank" rel="noopener">Directions</a></div>
			<div><h4>Ice Lakes</h4><address><?php nf_address( 'addr_icelakes' ); ?></address><a href="<?php echo esc_url( nf_maps_url( 'addr_icelakes' ) ); ?>" target="_blank" rel="noopener">Directions</a></div>
			<div><h4>Phones</h4><p>Sales and shipping <?php nf_phone_link( 'phone_sales' ); ?></p><p>Fax <?php nf_t( 'phone_fax' ); ?></p></div>
			<div><h4>Explore</h4>
				<?php foreach ( nf_menu_links( 'primary' ) as $nf_link ) : ?>
					<a href="<?php echo esc_url( $nf_link['url'] ); ?>"><?php echo esc_html( $nf_link['title'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="foot-word" aria-hidden="true">Northern</div>
	</div>
	<div class="wrap foot-base">
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Northern Fruit Company</span>
		<nav class="foot-links" aria-label="More pages">
			<?php foreach ( nf_menu_links( 'footer' ) as $nf_link ) : ?>
				<a href="<?php echo esc_url( $nf_link['url'] ); ?>"><?php echo esc_html( $nf_link['title'] ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
