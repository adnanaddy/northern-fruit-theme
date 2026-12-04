<?php
/**
 * Small helpers used by the templates.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

/** The arrow icon used on buttons and links. */
function nf_arrow(): string {
	return '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg>';
}

/**
 * Permalink of a page by its slug, so links survive a page being renamed or moved.
 */
function nf_page_url( string $slug ): string {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	return $page ? (string) get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/** Wrap each word of a title in a span for the entrance animation. */
function nf_title_words( string $text ): string {
	$words = preg_split( '/\s+/', trim( $text ) );
	$out   = array();
	foreach ( (array) $words as $word ) {
		if ( '' !== $word ) {
			$out[] = '<span class="w">' . esc_html( $word ) . '</span>';
		}
	}
	return implode( ' ', $out );
}

/** A tel: link for a display phone number like (509) 884-6651. */
function nf_tel( string $phone ): string {
	$digits = preg_replace( '/\D+/', '', $phone );
	if ( 10 === strlen( (string) $digits ) ) {
		$digits = '1' . $digits;
	}
	return 'tel:+' . $digits;
}

/** A phone number as a link. */
function nf_phone_link( string $key, string $class = '' ): void {
	$phone = nf_get( $key );
	printf( '<a class="%1$s" href="%2$s">%3$s</a>', esc_attr( $class ), esc_url( nf_tel( $phone ), array( 'tel' ) ), esc_html( $phone ) );
}

/** A multi-line address with line breaks. */
function nf_address( string $key ): void {
	echo nl2br( esc_html( nf_get( $key ) ) );
}

/** Turn-by-turn directions to an address field. */
function nf_directions_url( string $key ): string {
	$one_line = preg_replace( '/\s*\n\s*/', ', ', trim( nf_get( $key ) ) );
	return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( (string) $one_line );
}

/** The contact page's form, with a topic already picked. */
function nf_contact_url( string $topic = '' ): string {
	$url = nf_page_url( 'contact' );
	if ( $topic ) {
		$url = add_query_arg( 'topic', rawurlencode( $topic ), $url );
	}
	return $url . '#contact-form';
}

/** Google Maps search link for an address field. */
function nf_maps_url( string $key ): string {
	$one_line = preg_replace( '/\s*\n\s*/', ', ', trim( nf_get( $key ) ) );
	return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( (string) $one_line );
}

/**
 * The dark page hero with breadcrumb, title, intro and an arch photo.
 *
 * @param array{crumb?: string, title: string, lead?: string, img?: string, alt?: string, pos?: string, long?: bool, plain?: bool} $args
 */
function nf_hero( array $args ): void {
	$long  = ! empty( $args['long'] ) || strlen( $args['title'] ) > 22;
	$plain = ! empty( $args['plain'] ) || empty( $args['img'] );
	?>
	<section class="phero dark<?php echo $plain ? ' plain' : ''; ?>">
		<div class="wrap">
			<div class="copy">
				<p class="crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span><span><?php echo esc_html( $args['crumb'] ?? $args['title'] ); ?></span></p>
				<h1<?php echo $long ? ' class="long"' : ''; ?>><?php echo nf_title_words( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped per word. ?></h1>
				<?php if ( ! empty( $args['lead'] ) ) : ?>
					<p class="lead"><?php echo esc_html( $args['lead'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! $plain ) : ?>
				<div class="arch"><img src="<?php echo esc_url( $args['img'] ); ?>" alt="<?php echo esc_attr( $args['alt'] ?? '' ); ?>" width="1100" height="1466"<?php echo ! empty( $args['pos'] ) ? ' style="object-position:' . esc_attr( $args['pos'] ) . '"' : ''; ?>></div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/** The big "Next" link at the bottom of a page. */
function nf_next( string $label, string $slug ): void {
	?>
	<div class="wrap"><a class="next" href="<?php echo esc_url( nf_page_url( $slug ) ); ?>"><span><small>Next</small><b><?php echo esc_html( $label ); ?></b></span><span class="circle"><?php echo nf_arrow(); // phpcs:ignore ?></span></a></div>
	<?php
}

/**
 * Links for a menu location, falling back to the designed defaults when no menu is assigned.
 *
 * @return array<int, array{title: string, url: string, current: bool}>
 */
function nf_menu_links( string $location ): array {
	$links     = array();
	$locations = get_nav_menu_locations();
	$queried   = (int) get_queried_object_id();

	if ( ! empty( $locations[ $location ] ) ) {
		$items = wp_get_nav_menu_items( $locations[ $location ] );
		foreach ( (array) $items as $item ) {
			if ( ! empty( $item->menu_item_parent ) ) {
				continue;
			}
			$links[] = array(
				'title'   => $item->title,
				'url'     => $item->url,
				'current' => 'post_type' === $item->type && (int) $item->object_id === $queried,
			);
		}
		return $links;
	}

	$defaults = 'footer' === $location
		? array(
			'become-a-grower'          => 'Become a grower',
			'food-safety'              => 'Food safety',
			'directions-2'             => 'Directions',
			'email-resume-2'           => 'Send a resume',
			'northern-fruit-video'     => 'Video',
			'machine-readable-files'   => 'Insurance MRFs',
			'sms-terms-and-conditions' => 'SMS terms',
		)
		: array(
			'apple-program'  => 'Apples',
			'cherry-program' => 'Cherries',
			'growers'        => 'Growers',
			'history'        => 'Our story',
			'team'           => 'Team',
			'careers'        => 'Careers',
			'contact'        => 'Contact',
		);

	foreach ( $defaults as $slug => $title ) {
		$page = get_page_by_path( $slug );
		if ( 'footer' === $location && ! $page ) {
			continue;
		}
		$links[] = array(
			'title'   => $title,
			'url'     => $page ? (string) get_permalink( $page ) : home_url( '/' . $slug . '/' ),
			'current' => $page && $page->ID === $queried,
		);
	}
	return $links;
}

/** Initials for a person without a photo. */
function nf_initials( string $name ): string {
	$parts = preg_split( '/\s+/', trim( $name ) );
	$first = $parts[0] ?? '';
	$last  = count( (array) $parts ) > 1 ? end( $parts ) : '';
	return strtoupper( mb_substr( $first, 0, 1 ) . mb_substr( (string) $last, 0, 1 ) );
}

/**
 * A portrait card for one team member.
 *
 * @param WP_Post $person
 */
function nf_person_card( WP_Post $person, string $class = 'card', bool $lazy = true, bool $hidden_copy = false, int $delay = 0 ): void {
	$name  = get_the_title( $person );
	$role  = (string) get_post_meta( $person->ID, '_nf_role', true );
	$photo = get_the_post_thumbnail_url( $person, 'nf-portrait' );
	$terms = get_the_terms( $person, 'nf_department' ); // Cached; nf_people() primes the term cache.
	$depts = is_array( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
	?>
	<figure class="<?php echo esc_attr( $class ); ?>" data-dept="<?php echo esc_attr( implode( ' ', $depts ) ); ?>"<?php echo $hidden_copy ? ' aria-hidden="true"' : ''; ?><?php echo $delay ? ' style="animation-delay:' . (int) $delay . 'ms"' : ''; ?>>
		<div class="ph">
			<?php if ( $photo ) : ?>
				<img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( 'Portrait of ' . $name ); ?>" width="600" height="708"<?php echo $lazy ? ' loading="lazy"' : ''; ?>>
			<?php else : ?>
				<span class="initials" aria-hidden="true"><?php echo esc_html( nf_initials( $name ) ); ?></span>
			<?php endif; ?>
		</div>
		<figcaption><b><?php echo esc_html( $name ); ?></b><span><?php echo esc_html( $role ); ?></span></figcaption>
	</figure>
	<?php
}

/** The copy-to-clipboard button next to a phone number. */
function nf_copy_button( string $text ): void {
	printf( '<button class="copybtn" type="button" data-copy="%s">Copy</button>', esc_attr( $text ) );
}

/** Turn a YouTube watch link into a privacy-friendly embed URL. */
function nf_youtube_embed( string $url ): string {
	if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m ) ) {
		return 'https://www.youtube-nocookie.com/embed/' . $m[1];
	}
	return '';
}
