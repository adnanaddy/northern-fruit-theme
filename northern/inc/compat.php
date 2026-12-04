<?php
/**
 * Keeps old page content readable after switching away from Avada.
 * The old pages were built with Avada (fusion_*) and WPBakery (vc_*) shortcodes. If those plugins
 * are not running, these light fallbacks render the text, images and videos instead of raw code.
 * A shortcode that a running plugin already handles is never replaced.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

/** Wrapper shortcodes that only hold other content. */
function nf_compat_wrap( $atts, ?string $content = null ): string {
	return '<div class="nf-compat">' . do_shortcode( shortcode_unautop( (string) $content ) ) . '</div>';
}

/** Text-like shortcodes: keep the inner content. */
function nf_compat_text( $atts, ?string $content = null ): string {
	return do_shortcode( (string) $content );
}

/** Headings. */
function nf_compat_title( $atts, ?string $content = null ): string {
	$atts  = shortcode_atts( array( 'size' => '2' ), (array) $atts );
	$level = max( 2, min( 4, (int) $atts['size'] ) );
	return sprintf( '<h%1$d>%2$s</h%1$d>', $level, wp_kses_post( do_shortcode( (string) $content ) ) );
}

/** Avada's code block stores its HTML base64-encoded. */
function nf_compat_code( $atts, ?string $content = null ): string {
	$raw     = trim( (string) $content );
	$decoded = base64_decode( $raw, true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
	$html    = false !== $decoded && '' !== $decoded ? $decoded : $raw;
	return wp_kses_post( $html );
}

/** Images. */
function nf_compat_image( $atts, ?string $content = null ): string {
	// Avada stores "image_id" (as "123|full"), WPBakery stores "image".
	$atts = shortcode_atts( array( 'image_id' => '', 'image' => '', 'alt' => '', 'link' => '' ), (array) $atts );
	$id   = (int) strtok( (string) ( $atts['image_id'] ? $atts['image_id'] : $atts['image'] ), '|' );
	if ( $id ) {
		$img = wp_get_attachment_image( $id, 'large', false, array( 'class' => 'nf-compat-img' ) );
		if ( $img ) {
			return $img;
		}
	}
	// Otherwise the content is a URL, or an <img> tag (Avada), so take its src.
	$content = (string) $content;
	$src     = preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $m ) ? $m[1] : trim( wp_strip_all_tags( $content ) );
	return $src ? sprintf( '<img class="nf-compat-img" src="%s" alt="%s" loading="lazy">', esc_url( $src ), esc_attr( $atts['alt'] ) ) : '';
}

/** Buttons. */
function nf_compat_button( $atts, ?string $content = null ): string {
	$atts = shortcode_atts( array( 'link' => '', 'target' => '' ), (array) $atts );
	if ( ! $atts['link'] ) {
		return '';
	}
	$target = '_blank' === $atts['target'] ? ' target="_blank" rel="noopener"' : '';
	return sprintf( '<p><a class="btn btn-dark" href="%s"%s>%s</a></p>', esc_url( $atts['link'] ), $target, esc_html( wp_strip_all_tags( (string) $content ) ) );
}

/** YouTube videos (Avada and WPBakery). */
function nf_compat_video( $atts, ?string $content = null ): string {
	$atts  = shortcode_atts( array( 'id' => '', 'link' => '', 'video_id' => '' ), (array) $atts );
	$url   = $atts['link'] ? $atts['link'] : ( $atts['id'] ? 'https://www.youtube.com/watch?v=' . $atts['id'] : ( $atts['video_id'] ? 'https://www.youtube.com/watch?v=' . $atts['video_id'] : '' ) );
	$embed = nf_youtube_embed( html_entity_decode( (string) $url ) );
	if ( ! $embed ) {
		return '';
	}
	return '<div class="nf-embed"><iframe src="' . esc_url( $embed ) . '" title="Northern Fruit video" loading="lazy" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe></div>';
}

/** Separators. */
function nf_compat_hr(): string {
	return '<hr>';
}

add_action(
	'init',
	function (): void {
		$map = array(
			'fusion_builder_container' => 'nf_compat_wrap',
			'fusion_builder_row'       => 'nf_compat_wrap',
			'fusion_builder_row_inner' => 'nf_compat_wrap',
			'fusion_builder_column'    => 'nf_compat_wrap',
			'fusion_builder_column_inner' => 'nf_compat_wrap',
			'fusion_text'              => 'nf_compat_text',
			'fusion_content_boxes'     => 'nf_compat_wrap',
			'fusion_content_box'       => 'nf_compat_text',
			'fusion_title'             => 'nf_compat_title',
			'fusion_code'              => 'nf_compat_code',
			'fusion_imageframe'        => 'nf_compat_image',
			'fusion_button'            => 'nf_compat_button',
			'fusion_youtube'           => 'nf_compat_video',
			'fusion_separator'         => 'nf_compat_hr',
			'vc_row'                   => 'nf_compat_wrap',
			'vc_row_inner'             => 'nf_compat_wrap',
			'vc_column'                => 'nf_compat_wrap',
			'vc_column_inner'          => 'nf_compat_wrap',
			'vc_column_text'           => 'nf_compat_text',
			'vc_video'                 => 'nf_compat_video',
			'vc_single_image'          => 'nf_compat_image',
		);
		foreach ( $map as $tag => $callback ) {
			if ( ! shortcode_exists( $tag ) ) {
				add_shortcode( $tag, $callback );
			}
		}
	},
	99
);

/**
 * Any other leftover builder shortcode (fusion_*, vc_*) is unwrapped so its text still shows
 * and the bracket code does not.
 */
add_filter(
	'the_content',
	function ( string $content ): string {
		return (string) preg_replace_callback(
			'/\[(\/?)((?:fusion|vc)_[a-z0-9_]+)([^\]]*)\]/i',
			function ( array $m ): string {
				return shortcode_exists( $m[2] ) ? $m[0] : '';
			},
			$content
		);
	},
	12
);
