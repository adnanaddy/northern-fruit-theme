<?php
/**
 * Theme supports, menus, image sizes and assets.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function (): void {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_image_size( 'nf-portrait', 600, 708, true );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 268,
				'width'       => 608,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		register_nav_menus(
			array(
				'primary' => 'Main menu (top of every page)',
				'footer'  => 'Footer links',
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function (): void {
		wp_enqueue_style( 'nf-fonts', 'https://fonts.googleapis.com/css2?family=Gloock&family=Mulish:ital,wght@0,400..800;1,400..800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_style( 'nf-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), NF_VERSION );
		wp_enqueue_script( 'nf-theme', get_theme_file_uri( 'assets/js/theme.js' ), array(), NF_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

/** Preconnect to Google Fonts. */
add_filter(
	'wp_resource_hints',
	function ( array $urls, string $relation ): array {
		if ( 'preconnect' === $relation ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		}
		return $urls;
	},
	10,
	2
);

/** Keep the site's viewport covering phone safe areas. */
add_action(
	'wp_head',
	function (): void {
		echo '<meta name="theme-color" content="#11271E">' . "\n";
	},
	1
);

/** Mark the active nav state and the page type for styling. */
add_filter(
	'body_class',
	function ( array $classes ): array {
		if ( is_front_page() ) {
			$classes[] = 'nf-home';
		}
		return $classes;
	}
);

/** The designed pages, by slug, and the Customizer section that edits each one. */
function nf_designed_pages(): array {
	return array(
		'apple-program'  => 'nf_apples',
		'cherry-program' => 'nf_cherries',
		'growers'        => 'nf_growers',
		'history'        => 'nf_story',
		'team'           => 'nf_team',
		'contact'        => 'nf_contact',
		'food-safety'    => 'nf_food_safety',
		'directions-2'   => 'nf_contact',
	);
}
