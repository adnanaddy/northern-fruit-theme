<?php
/**
 * Team members: a private post type with a photo, role, department and owner flag.
 * The Team page, the home page strip and the owners on Our story all read from it.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function (): void {
		register_post_type(
			'nf_person',
			array(
				'labels'              => array(
					'name'               => 'Team members',
					'singular_name'      => 'Team member',
					'add_new'            => 'Add team member',
					'add_new_item'       => 'Add team member',
					'edit_item'          => 'Edit team member',
					'new_item'           => 'New team member',
					'search_items'       => 'Search team members',
					'not_found'          => 'No team members yet.',
					'featured_image'     => 'Photo',
					'set_featured_image' => 'Set photo',
					'remove_featured_image' => 'Take photo off',
					'use_featured_image' => 'Use as photo',
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => false,
				'menu_icon'           => 'dashicons-groups',
				'menu_position'       => 21,
				'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
				'exclude_from_search' => true,
				'rewrite'             => false,
			)
		);

		register_taxonomy(
			'nf_department',
			'nf_person',
			array(
				'labels'            => array(
					'name'          => 'Departments',
					'singular_name' => 'Department',
					'add_new_item'  => 'Add department',
					'edit_item'     => 'Edit department',
				),
				'public'            => false,
				'show_ui'           => true,
				'show_admin_column' => true,
				'hierarchical'      => true,
				'show_in_rest'      => false,
				'rewrite'           => false,
			)
		);
	}
);

/** Title placeholder on the edit screen. */
add_filter(
	'enter_title_here',
	function ( string $text, WP_Post $post ): string {
		return 'nf_person' === $post->post_type ? 'Full name' : $text;
	},
	10,
	2
);

add_action(
	'add_meta_boxes_nf_person',
	function (): void {
		add_meta_box( 'nf_person_details', 'Role', 'nf_person_meta_box', 'nf_person', 'normal', 'high' );
	}
);

/** The role and owner fields. */
function nf_person_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'nf_person_save', 'nf_person_nonce' );
	$role  = (string) get_post_meta( $post->ID, '_nf_role', true );
	$owner = (bool) get_post_meta( $post->ID, '_nf_owner', true );
	?>
	<p>
		<label for="nf_role"><strong>Job title</strong></label><br>
		<input type="text" id="nf_role" name="nf_role" value="<?php echo esc_attr( $role ); ?>" class="widefat" placeholder="For example: Packing Manager">
	</p>
	<p>
		<label><input type="checkbox" name="nf_owner" value="1" <?php checked( $owner ); ?>> Owner or shareholder (shown under "The owners today" on Our story)</label>
	</p>
	<p class="description">Set the photo with "Photo" on the right, pick a department, and use "Order" to change where this person appears (lower numbers first).</p>
	<?php
}

add_action(
	'save_post_nf_person',
	function ( int $post_id ): void {
		if ( ! isset( $_POST['nf_person_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nf_person_nonce'] ) ), 'nf_person_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$role = isset( $_POST['nf_role'] ) ? sanitize_text_field( wp_unslash( $_POST['nf_role'] ) ) : '';
		update_post_meta( $post_id, '_nf_role', $role );
		if ( ! empty( $_POST['nf_owner'] ) ) {
			update_post_meta( $post_id, '_nf_owner', 1 );
		} else {
			delete_post_meta( $post_id, '_nf_owner' );
		}
	}
);

/** Photo, role and owner columns on the Team members list. */
add_filter(
	'manage_nf_person_posts_columns',
	function ( array $columns ): array {
		$out = array();
		foreach ( $columns as $key => $label ) {
			if ( 'title' === $key ) {
				$out['nf_photo'] = 'Photo';
				$out['title']    = 'Name';
				$out['nf_role']  = 'Job title';
				continue;
			}
			if ( 'date' === $key ) {
				$out['nf_owner'] = 'Owner';
				$out['nf_order'] = 'Order';
				continue;
			}
			$out[ $key ] = $label;
		}
		return $out;
	}
);

add_action(
	'manage_nf_person_posts_custom_column',
	function ( string $column, int $post_id ): void {
		if ( 'nf_photo' === $column ) {
			echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'border-radius:4px;width:48px;height:48px;object-fit:cover' ) ); // phpcs:ignore
		} elseif ( 'nf_role' === $column ) {
			echo esc_html( (string) get_post_meta( $post_id, '_nf_role', true ) );
		} elseif ( 'nf_owner' === $column ) {
			echo get_post_meta( $post_id, '_nf_owner', true ) ? 'Yes' : '';
		} elseif ( 'nf_order' === $column ) {
			echo (int) get_post_field( 'menu_order', $post_id );
		}
	},
	10,
	2
);

/** List team members in their set order in the admin too. */
add_action(
	'pre_get_posts',
	function ( WP_Query $query ): void {
		if ( is_admin() && $query->is_main_query() && 'nf_person' === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		}
	}
);

/**
 * Published team members in display order.
 *
 * @return WP_Post[]
 */
function nf_people( bool $owners_only = false ): array {
	$args = array(
		'post_type'      => 'nf_person',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	);
	if ( $owners_only ) {
		$args['meta_key']   = '_nf_owner'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['meta_value'] = '1'; // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$query = new WP_Query( $args );
	if ( $query->posts ) {
		update_postmeta_cache( wp_list_pluck( $query->posts, 'ID' ) );
		update_object_term_cache( wp_list_pluck( $query->posts, 'ID' ), 'nf_person' );
	}
	return $query->posts;
}

/**
 * Departments that have people, in their set order.
 *
 * @return WP_Term[]
 */
function nf_departments(): array {
	$terms = get_terms(
		array(
			'taxonomy'   => 'nf_department',
			'hide_empty' => true,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	// Departments without an order go after the ones that have one.
	$order = function ( WP_Term $term ): int {
		$value = get_term_meta( $term->term_id, 'nf_order', true );
		return '' === $value ? PHP_INT_MAX : (int) $value;
	};
	usort(
		$terms,
		function ( WP_Term $a, WP_Term $b ) use ( $order ): int {
			$oa = $order( $a );
			$ob = $order( $b );
			return $oa === $ob ? strcmp( $a->name, $b->name ) : $oa <=> $ob;
		}
	);
	return $terms;
}

/** An "Order" field on the department add and edit screens. */
add_action(
	'nf_department_add_form_fields',
	function (): void {
		?>
		<div class="form-field"><label for="nf_order">Order</label><input type="number" name="nf_order" id="nf_order" min="0" step="1"><p>Where this department's filter button appears on the Team page. Lower numbers first.</p></div>
		<?php
	}
);

add_action(
	'nf_department_edit_form_fields',
	function ( WP_Term $term ): void {
		$value = get_term_meta( $term->term_id, 'nf_order', true );
		?>
		<tr class="form-field"><th scope="row"><label for="nf_order">Order</label></th><td><input type="number" name="nf_order" id="nf_order" min="0" step="1" value="<?php echo esc_attr( (string) $value ); ?>"><p class="description">Where this department's filter button appears on the Team page. Lower numbers first.</p></td></tr>
		<?php
	}
);

/** Save the department order (WordPress has already checked the form nonce for these screens). */
function nf_save_department_order( int $term_id ): void {
	if ( ! current_user_can( 'manage_categories' ) || ! isset( $_POST['nf_order'] ) || ! is_string( $_POST['nf_order'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$raw = trim( wp_unslash( $_POST['nf_order'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( '' === $raw ) {
		delete_term_meta( $term_id, 'nf_order' );
	} else {
		update_term_meta( $term_id, 'nf_order', absint( $raw ) );
	}
}
add_action( 'created_nf_department', 'nf_save_department_order' );
add_action( 'edited_nf_department', 'nf_save_department_order' );
