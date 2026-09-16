<?php
/**
 * Customizer settings.
 */

/**
 * Sanitize a checkbox value.
 */
function wp_finder_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize a percentage.
 */
function wp_finder_sanitize_percent( $value ) {
	return max( 0, min( 100, absint( $value ) ) );
}

/**
 * Register Customizer panels, sections, settings, and controls.
 */
function wp_finder_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'wp_finder_panel',
		[
			'title'       => __( 'WP Finder', 'wp-finder' ),
			'description' => __( 'Settings for the Finder window chrome, source list, and contact details.', 'wp-finder' ),
			'priority'    => 30,
		]
	);

	$wp_customize->add_section(
		'wp_finder_window',
		[
			'title'       => __( 'Window Chrome', 'wp-finder' ),
			'description' => __( 'The path shown in the title bar and the text in the bottom status bar. Both are decorative.', 'wp-finder' ),
			'panel'       => 'wp_finder_panel',
		]
	);

	$wp_customize->add_setting(
		'wp_finder_titlebar_path',
		[
			'default'           => '~/Writing',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_titlebar_path',
		[
			'label'       => __( 'Title bar path', 'wp-finder' ),
			'description' => __( 'Shown after the site title, as a folder path would be in Finder.', 'wp-finder' ),
			'section'     => 'wp_finder_window',
			'type'        => 'text',
		]
	);

	$wp_customize->add_setting(
		'wp_finder_statusbar_right',
		[
			'default'           => 'macOS Sonoma • 9:41 AM',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_statusbar_right',
		[
			'label'       => __( 'Status bar text', 'wp-finder' ),
			'description' => __( 'Free text at the right of the status bar. It is not a live clock; leave it empty to hide it.', 'wp-finder' ),
			'section'     => 'wp_finder_window',
			'type'        => 'text',
		]
	);

	$wp_customize->add_section(
		'wp_finder_sidebar',
		[
			'title'       => __( 'Source List', 'wp-finder' ),
			'description' => __( 'The card pinned to the bottom of the sidebar. The meter is decorative and does not measure disk usage.', 'wp-finder' ),
			'panel'       => 'wp_finder_panel',
		]
	);

	$wp_customize->add_setting(
		'wp_finder_storage_percent',
		[
			'default'           => 82,
			'sanitize_callback' => 'wp_finder_sanitize_percent',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_storage_percent',
		[
			'label'       => __( 'Meter fill', 'wp-finder' ),
			'description' => __( 'How full the bar appears, as a percentage.', 'wp-finder' ),
			'section'     => 'wp_finder_sidebar',
			'type'        => 'number',
			'input_attrs' => [
				'min'  => 0,
				'max'  => 100,
				'step' => 1,
			],
		]
	);

	$wp_customize->add_setting(
		'wp_finder_storage_caption',
		[
			'default'           => '782 MB available',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_storage_caption',
		[
			'label'       => __( 'Meter caption', 'wp-finder' ),
			'description' => __( 'Line beneath the meter. Leave empty to hide it.', 'wp-finder' ),
			'section'     => 'wp_finder_sidebar',
			'type'        => 'text',
		]
	);

	$wp_customize->add_section(
		'wp_finder_preview',
		[
			'title'       => __( 'Preview Pane', 'wp-finder' ),
			'description' => __( 'How the file list responds to a click.', 'wp-finder' ),
			'panel'       => 'wp_finder_panel',
		]
	);

	$wp_customize->add_setting(
		'wp_finder_enable_click_preview',
		[
			'default'           => true,
			'sanitize_callback' => 'wp_finder_sanitize_checkbox',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_enable_click_preview',
		[
			'label'       => __( 'Preview on click', 'wp-finder' ),
			'description' => __( 'On: clicking a file opens it in the preview pane, as Finder does. Off: clicking opens the article directly and the preview script is not loaded at all.', 'wp-finder' ),
			'section'     => 'wp_finder_preview',
			'type'        => 'checkbox',
		]
	);

	$wp_customize->add_section(
		'wp_finder_cta',
		[
			'title'       => __( 'Calls to Action', 'wp-finder' ),
			'description' => __( 'The pair of buttons shown on the 404 page and available to page templates. Leave a label empty to hide that button.', 'wp-finder' ),
			'panel'       => 'wp_finder_panel',
		]
	);

	$cta_defaults = [
		'wp_finder_cta_primary_label'   => [
			'default' => __( 'Open Blog', 'wp-finder' ),
			'label'   => __( 'Primary button label', 'wp-finder' ),
			'type'    => 'text',
		],
		'wp_finder_cta_primary_url'     => [
			'default' => '',
			'label'   => __( 'Primary button URL', 'wp-finder' ),
			'type'    => 'url',
		],
		'wp_finder_cta_secondary_label' => [
			'default' => __( 'Home', 'wp-finder' ),
			'label'   => __( 'Secondary button label', 'wp-finder' ),
			'type'    => 'text',
		],
		'wp_finder_cta_secondary_url'   => [
			'default' => '',
			'label'   => __( 'Secondary button URL', 'wp-finder' ),
			'type'    => 'url',
		],
	];

	foreach ( $cta_defaults as $id => $config ) {
		$wp_customize->add_setting(
			$id,
			[
				'default'           => $config['default'],
				'sanitize_callback' => 'url' === $config['type'] ? 'esc_url_raw' : 'sanitize_text_field',
				'transport'         => 'refresh',
			]
		);

		$wp_customize->add_control(
			$id,
			[
				'label'       => $config['label'],
				'section'     => 'wp_finder_cta',
				'type'        => 'url' === $config['type'] ? 'url' : 'text',
				'description' => 'url' === $config['type']
					? __( 'Leave empty to fall back to the post list.', 'wp-finder' )
					: '',
			]
		);
	}

	$wp_customize->add_section(
		'wp_finder_contact',
		[
			'title'       => __( 'Contact', 'wp-finder' ),
			'description' => __( 'Where the contact form delivers, and the details shown beside it.', 'wp-finder' ),
			'panel'       => 'wp_finder_panel',
		]
	);

	$wp_customize->add_setting(
		'wp_finder_contact_email',
		[
			'default'           => get_option( 'admin_email' ),
			'sanitize_callback' => 'sanitize_email',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_contact_email',
		[
			'label'       => __( 'Delivery address', 'wp-finder' ),
			'description' => __( 'Contact form submissions are sent here. Defaults to the site administration email.', 'wp-finder' ),
			'section'     => 'wp_finder_contact',
			'type'        => 'email',
		]
	);

	$wp_customize->add_setting(
		'wp_finder_contact_note',
		[
			'default'           => __( 'Reply within 24h', 'wp-finder' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_contact_note',
		[
			'label'       => __( 'Sidebar note', 'wp-finder' ),
			'description' => __( 'Short line under "Get in touch". Leave empty to hide it.', 'wp-finder' ),
			'section'     => 'wp_finder_contact',
			'type'        => 'text',
		]
	);

	$wp_customize->add_setting(
		'wp_finder_social_url',
		[
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_social_url',
		[
			'label'       => __( 'Social profile URL', 'wp-finder' ),
			'description' => __( 'Shown as a button beside the email link. Leave empty to hide it.', 'wp-finder' ),
			'section'     => 'wp_finder_contact',
			'type'        => 'url',
		]
	);

	$wp_customize->add_setting(
		'wp_finder_social_handle',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);

	$wp_customize->add_control(
		'wp_finder_social_handle',
		[
			'label'       => __( 'Social handle', 'wp-finder' ),
			'description' => __( 'Displayed on the contact page card, for example @yourname.', 'wp-finder' ),
			'section'     => 'wp_finder_contact',
			'type'        => 'text',
		]
	);
}
