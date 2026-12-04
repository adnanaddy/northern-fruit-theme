<?php
/**
 * Admin helpers: Appearance > Northern setup (team import, page check) and editor notices.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

/** Departments in display order. */
function nf_seed_departments(): array {
	return array(
		'sales'     => 'Sales and marketing',
		'packing'   => 'Packing',
		'receiving' => 'Receiving',
		'field'     => 'Field',
		'admin'     => 'Administration',
		'tech'      => 'Technical services',
	);
}

/** The team as published on the old site, with the photo files bundled in the theme. */
function nf_seed_people(): array {
	return array(
		array( 'jorge-sanchez', 'Jorge Sanchez', 'General Manager', 'admin', 1 ),
		array( 'javier-sanchez', 'Javier Sanchez', 'Director of Sales and Marketing', 'sales', 1 ),
		array( 'doug-pauly', 'Doug Pauly', 'Leadership Development', 'admin', 1 ),
		array( 'dave-allen', 'Dave Allen', 'QC Manager', 'sales', 1 ),
		array( 'greg-wilder', 'Greg Wilder', 'Sales', 'sales', 0 ),
		array( 'aleri-gonzalez', 'Aleri Gonzalez', 'Export Sales Assistant', 'sales', 0 ),
		array( 'chris-shannon', 'Chris Shannon', 'Sales and admin support', 'sales', 0 ),
		array( 'jim-orozco', 'Jim Orozco', 'Packing Manager', 'packing', 0 ),
		array( 'hernan-lemus', 'Hernan Lemus', 'Lead Console Operator', 'packing', 0 ),
		array( 'juan-barboza', 'Juan Barboza', 'Lead Console Operator', 'packing', 0 ),
		array( 'carla-hoffert', 'Carla Hoffert', 'Ice Lakes Floor Lead', 'packing', 0 ),
		array( 'ismael-murillo', 'Ismael Murillo', 'Shipping Manager', 'packing', 0 ),
		array( 'larry-golden', 'Larry Golden', 'Receiving Manager', 'receiving', 0 ),
		array( 'murphy-gonzalez', 'Murphy Gonzalez', 'Refrigeration and Receiving', 'receiving', 0 ),
		array( 'juan-guzman', 'Juan Guzman', 'Maintenance and Refrigeration', 'receiving', 0 ),
		array( 'erick-gonzalez', 'Erick Gonzalez', 'Orchard Management', 'field', 0 ),
		array( 'sergio-ramirez', 'Sergio Ramirez', 'Orchard Management Support', 'field', 0 ),
		array( 'ben-ramirez', 'Ben Ramirez', 'Orchard Management Support', 'field', 0 ),
		array( 'eva-tovar', 'Eva Tovar', 'Human Resources Manager', 'admin', 0 ),
		array( 'virginia-quezada', 'Virginia Quezada', 'Controller', 'admin', 0 ),
		array( 'miguel-sanchez', 'Miguel Sanchez', 'Orchard Administrator', 'admin', 0 ),
		array( 'cristina-gonzalez', 'Cristina Gonzalez', 'Payroll and Grower Accounting', 'admin', 0 ),
		array( 'oriana-cosina', 'Oriana Cosina', 'Payroll', 'admin', 0 ),
		array( 'juan-sanchez', 'Juan Sanchez', 'Chief Technology Officer', 'tech', 0 ),
	);
}

/** Every page on the old site, and what the theme does with it. */
function nf_site_pages(): array {
	return array(
		'home'                     => array( 'Home', 'Designed home page (set as the front page)' ),
		'apple-program'            => array( 'Apples', 'Designed Apples page' ),
		'cherry-program'           => array( 'Cherries', 'Designed Cherries page' ),
		'growers'                  => array( 'Growers', 'Designed Growers page' ),
		'history'                  => array( 'Our story', 'Designed Our story page' ),
		'team'                     => array( 'Team', 'Designed Team page with contact form' ),
		'contact'                  => array( 'Contact', 'Designed Contact page with contact form' ),
		'food-safety'              => array( 'Food Safety', 'Designed Food safety page' ),
		'directions-2'             => array( 'Directions', 'Designed Directions page with map' ),
		'become-a-grower'          => array( 'Become a grower', 'New: grower interest form that emails the office' ),
		'careers'                  => array( 'Careers', 'New: where to work and how to apply' ),
		'email-resume-2'           => array( 'Email Resume', 'Standard page, keeps its Gravity Forms resume form' ),
		'machine-readable-files'   => array( 'Machine Readable Files', 'Standard page, keeps its insurance file viewer' ),
		'sms-terms-and-conditions' => array( 'SMS Terms and Conditions', 'Standard page, keeps its legal text' ),
		'northern-fruit-video'     => array( 'Northern Fruit Video', 'Standard page, the video now plays' ),
		'sr'                       => array( 'Northern Fruit Saddle Rock Challenge', 'Standard page, needs the WP Tabs plugin for its tabs' ),
	);
}

add_action(
	'admin_menu',
	function (): void {
		add_theme_page( 'Northern setup', 'Northern setup', 'manage_options', 'nf-setup', 'nf_setup_page' );
	}
);

/** Copy a bundled photo into the media library. */
function nf_import_photo( string $file, string $title, int $parent ): int {
	$path = get_theme_file_path( 'assets/img/team/' . $file . '.jpg' );
	if ( ! is_readable( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( $file . '.jpg', null, (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$parent
	);
	if ( ! $attachment_id || is_wp_error( $attachment_id ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', 'Portrait of ' . $title );
	return (int) $attachment_id;
}

/** Add the launch team, skipping anyone already there. Returns how many were added. */
function nf_import_team(): int {
	$order = 1;
	$terms = array();
	foreach ( nf_seed_departments() as $slug => $name ) {
		$term = term_exists( $slug, 'nf_department' );
		if ( ! $term ) {
			$term = wp_insert_term( $name, 'nf_department', array( 'slug' => $slug ) );
		}
		if ( ! is_wp_error( $term ) ) {
			$terms[ $slug ] = (int) $term['term_id'];
			// Set the starting order once; never overwrite an order an editor has changed.
			add_term_meta( (int) $term['term_id'], 'nf_order', $order * 10, true );
		}
		++$order;
	}

	$added = 0;
	foreach ( nf_seed_people() as $index => $person ) {
		list( $file, $name, $role, $dept, $owner ) = $person;
		$existing = get_posts(
			array(
				'post_type'   => 'nf_person',
				'post_status' => 'any',
				'title'       => $name,
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'nf_person',
				'post_status' => 'publish',
				'post_title'  => $name,
				'menu_order'  => ( $index + 1 ) * 10,
			)
		);
		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}
		update_post_meta( $post_id, '_nf_role', $role );
		if ( $owner ) {
			update_post_meta( $post_id, '_nf_owner', 1 );
		}
		if ( isset( $terms[ $dept ] ) ) {
			wp_set_object_terms( $post_id, array( $terms[ $dept ] ), 'nf_department' );
		}
		$photo = nf_import_photo( $file, $name, $post_id );
		if ( $photo ) {
			set_post_thumbnail( $post_id, $photo );
		}
		++$added;
	}
	return $added;
}

/** Create any of the site's pages that are missing (for a fresh test site). Returns how many. */
function nf_create_missing_pages(): int {
	$created = 0;
	foreach ( nf_site_pages() as $slug => $info ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $info[0],
				'post_name'   => $slug,
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			++$created;
		}
	}
	$home = get_page_by_path( 'home' );
	if ( $home && 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
	}
	return $created;
}

add_action(
	'admin_post_nf_setup',
	function (): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'You do not have permission to do this.', 403 );
		}
		check_admin_referer( 'nf_setup' );
		$task   = isset( $_POST['nf_task'] ) ? sanitize_key( wp_unslash( $_POST['nf_task'] ) ) : '';
		$result = 0;
		if ( 'team' === $task ) {
			$result = nf_import_team();
		} elseif ( 'pages' === $task ) {
			$result = nf_create_missing_pages();
		}
		wp_safe_redirect( add_query_arg( array( 'page' => 'nf-setup', 'done' => $task, 'n' => $result ), admin_url( 'themes.php' ) ) );
		exit;
	}
);

/** Appearance > Northern setup. */
function nf_setup_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$done   = isset( $_GET['done'] ) ? sanitize_key( wp_unslash( $_GET['done'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$n      = isset( $_GET['n'] ) ? (int) $_GET['n'] : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$people = (int) wp_count_posts( 'nf_person' )->publish;
	$front  = (int) get_option( 'page_on_front' );
	?>
	<div class="wrap">
		<h1>Northern setup</h1>
		<?php if ( 'team' === $done ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( $n ? "Added {$n} team members with their photos." : 'Everyone was already there, so nothing was added.' ); ?></p></div>
		<?php elseif ( 'pages' === $done ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( $n ? "Created {$n} missing pages." : 'All pages already exist, so nothing was created.' ); ?></p></div>
		<?php endif; ?>

		<h2>1. Team members</h2>
		<p>There are <strong><?php echo (int) $people; ?></strong> published team members. The Team page, the faces on the home page and the owners on Our story all come from <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=nf_person' ) ); ?>">Team members</a>.</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'nf_setup' ); ?>
			<input type="hidden" name="action" value="nf_setup"><input type="hidden" name="nf_task" value="team">
			<?php submit_button( 'Add the 24 team members from the old site', 'primary', 'submit', false ); ?>
			<p class="description">Adds each person with their photo, job title and department. Anyone already added is skipped, so this is safe to press again.</p>
		</form>

		<h2 style="margin-top:32px">2. Pages</h2>
		<p>Every page from the old site and how this theme shows it. Pages keep their current addresses.</p>
		<table class="widefat striped" style="max-width:900px">
			<thead><tr><th>Page</th><th>Address</th><th>How it shows</th><th>Status</th></tr></thead>
			<tbody>
			<?php foreach ( nf_site_pages() as $slug => $info ) : ?>
				<?php $page = get_page_by_path( $slug ); ?>
				<tr>
					<td><?php echo esc_html( $info[0] ); ?></td>
					<td><code>/<?php echo esc_html( $slug ); ?>/</code></td>
					<td><?php echo esc_html( $info[1] ); ?></td>
					<td>
						<?php if ( ! $page ) : ?>
							<span style="color:#b32d2e">Missing</span>
						<?php elseif ( 'home' === $slug && $front !== $page->ID ) : ?>
							<span style="color:#b32d2e">Not set as front page</span>
						<?php else : ?>
							<a href="<?php echo esc_url( get_permalink( $page ) ); ?>">View</a>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:12px">
			<?php wp_nonce_field( 'nf_setup' ); ?>
			<input type="hidden" name="action" value="nf_setup"><input type="hidden" name="nf_task" value="pages">
			<?php submit_button( 'Create missing pages', 'secondary', 'submit', false ); ?>
			<p class="description">Creates only the pages that are missing, such as the new Become a grower and Careers pages. Existing pages are never changed.</p>
		</form>

		<h2 style="margin-top:32px">3. Text and photos</h2>
		<p>Every designed page is edited in <a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=nf_panel' ) ); ?>">Appearance &rsaquo; Customize &rsaquo; Northern Fruit</a>, with a live preview. Contact form messages arrive by email and are also kept under <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=nf_message' ) ); ?>">Messages</a>.</p>
	</div>
	<?php
}

/** On a designed page's edit screen, point editors to where its text lives. */
add_action(
	'enqueue_block_editor_assets',
	function (): void {
		$post = get_post();
		if ( ! $post || 'page' !== $post->post_type ) {
			return;
		}
		$map     = nf_designed_pages();
		$is_home = (int) get_option( 'page_on_front' ) === $post->ID;
		$section = $is_home ? 'nf_home' : ( $map[ $post->post_name ] ?? '' );
		if ( ! $section ) {
			return;
		}
		$url = add_query_arg(
			array(
				'autofocus[section]' => $section,
				'url'                => rawurlencode( (string) get_permalink( $post ) ),
			),
			admin_url( 'customize.php' )
		);
		$msg = 'This page uses the Northern design. Its text and photos are edited in Appearance > Customize > Northern Fruit, not here.';
		wp_add_inline_script(
			'wp-notices',
			sprintf(
				'wp.domReady && wp.domReady(function(){wp.data.dispatch("core/notices").createInfoNotice(%s,{isDismissible:false,actions:[{url:%s,label:"Edit this page\'s text"}]});});',
				wp_json_encode( $msg ),
				wp_json_encode( $url )
			)
		);
	}
);

/** Same pointer on the classic editor. */
add_action(
	'edit_form_after_title',
	function ( WP_Post $post ): void {
		if ( 'page' !== $post->post_type ) {
			return;
		}
		$map     = nf_designed_pages();
		$is_home = (int) get_option( 'page_on_front' ) === $post->ID;
		$section = $is_home ? 'nf_home' : ( $map[ $post->post_name ] ?? '' );
		if ( $section ) {
			printf(
				'<div class="notice notice-info inline" style="margin:12px 0"><p>This page uses the Northern design. Its text and photos are edited in <a href="%s">Appearance &rsaquo; Customize &rsaquo; Northern Fruit</a>, not here.</p></div>',
				esc_url( nf_customize_link( $section, $is_home ? 'home' : $post->post_name ) )
			);
		}
	}
);
