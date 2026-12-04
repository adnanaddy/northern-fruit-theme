<?php
/**
 * Appearance > Customize > Northern Fruit: one section per page, built from nf_content_schema().
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

/** Sanitize a text field that may hold bold and links. */
function nf_sanitize_inline( $value ): string {
	return wp_kses( (string) $value, nf_inline_tags() );
}

/** Sanitize a multi-line plain text field, keeping line breaks. */
function nf_sanitize_textarea( $value ): string {
	return sanitize_textarea_field( (string) $value );
}

/** Sanitize a comma-separated list of email addresses. */
function nf_sanitize_emails( $value ): string {
	$emails = array_filter( array_map( 'sanitize_email', array_map( 'trim', explode( ',', (string) $value ) ) ), 'is_email' );
	return implode( ', ', $emails );
}

/** Sanitize a shortcode: one bracketed tag, nothing else. */
function nf_sanitize_shortcode( $value ): string {
	$value = trim( wp_strip_all_tags( (string) $value ) );
	return preg_match( '/^\[[a-zA-Z0-9_-]+[^\[\]]*\]$/', $value ) ? $value : '';
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ): void {
		$wp_customize->add_panel(
			'nf_panel',
			array(
				'title'       => 'Northern Fruit',
				'description' => 'Text and photos for each page of the site. Team members are edited under Team members in the dashboard menu.',
				'priority'    => 20,
			)
		);

		$priority = 1;
		foreach ( nf_content_schema() as $section_id => $section ) {
			$wp_customize->add_section(
				$section_id,
				array(
					'title'    => $section['title'],
					'panel'    => 'nf_panel',
					'priority' => $priority++,
				)
			);

			foreach ( $section['fields'] as $key => $field ) {
				list( $label, $default, $type ) = $field;

				$sanitize = array(
					'text'     => 'sanitize_text_field',
					'textarea' => 'nf_sanitize_textarea',
					'html'     => 'nf_sanitize_inline',
					'image'    => 'absint',
					'email'    => 'sanitize_email',
					'url'      => 'esc_url_raw',
				)[ $type ] ?? 'sanitize_text_field';

				if ( 'contact_email' === $key ) {
					$sanitize = 'nf_sanitize_emails';
				} elseif ( 'contact_form_shortcode' === $key ) {
					$sanitize = 'nf_sanitize_shortcode';
				}

				$wp_customize->add_setting(
					$key,
					array(
						'default'           => 'image' === $type ? '' : $default,
						'sanitize_callback' => $sanitize,
						'capability'        => 'edit_theme_options',
					)
				);

				if ( 'image' === $type ) {
					$wp_customize->add_control(
						new WP_Customize_Media_Control(
							$wp_customize,
							$key,
							array(
								'label'       => $label,
								'description' => 'Leave empty to use the launch photo.',
								'section'     => $section_id,
								'mime_type'   => 'image',
							)
						)
					);
					continue;
				}

				$wp_customize->add_control(
					$key,
					array(
						'label'   => $label,
						'section' => $section_id,
						'type'    => in_array( $type, array( 'textarea', 'html' ), true ) ? 'textarea' : ( 'url' === $type ? 'url' : 'text' ),
					)
				);
			}
		}
	}
);

/** A Customizer link that opens a section with its page previewed. */
function nf_customize_link( string $section_id, string $slug = '' ): string {
	$args = array( 'autofocus[section]' => $section_id );
	if ( $slug ) {
		$args['url'] = rawurlencode( nf_page_url( $slug ) );
	}
	return add_query_arg( $args, admin_url( 'customize.php' ) );
}
