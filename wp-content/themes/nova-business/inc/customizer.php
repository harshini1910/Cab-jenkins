<?php
/**
 * Nova Business Theme Customizer
 *
 * @package Nova_Business
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function nova_business_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.logo',
				'render_callback' => 'nova_business_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'nova_business_customize_partial_blogdescription',
			)
		);
	}

	// ============================================
	// COLORS - Add to existing WordPress Colors section
	// ============================================

	// Primary Color
	$wp_customize->add_setting( 'nova_business_color_primary', array(
		'default'           => '#10b981',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_primary', array(
		'label'       => __( 'Primary Color', 'nova-business' ),
		'description' => __( 'Main accent color for buttons, links, highlights', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 10,
	) ) );

	// Primary Dark Color
	$wp_customize->add_setting( 'nova_business_color_primary_dark', array(
		'default'           => '#059669',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_primary_dark', array(
		'label'       => __( 'Primary Dark Color', 'nova-business' ),
		'description' => __( 'Darker shade of primary for hover states', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 11,
	) ) );

	// Secondary Color
	$wp_customize->add_setting( 'nova_business_color_secondary', array(
		'default'           => '#14b8a6',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_secondary', array(
		'label'       => __( 'Secondary Color', 'nova-business' ),
		'description' => __( 'Secondary accent color', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 12,
	) ) );

	// Accent Color
	$wp_customize->add_setting( 'nova_business_color_accent', array(
		'default'           => '#06b6d4',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_accent', array(
		'label'       => __( 'Accent Color', 'nova-business' ),
		'description' => __( 'Accent highlights and gradients', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 13,
	) ) );

	// Dark Background Color
	$wp_customize->add_setting( 'nova_business_color_dark', array(
		'default'           => '#0f0f23',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_dark', array(
		'label'       => __( 'Dark Background', 'nova-business' ),
		'description' => __( 'Main dark background color', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 14,
	) ) );

	// Darker Background Color
	$wp_customize->add_setting( 'nova_business_color_darker', array(
		'default'           => '#080815',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_darker', array(
		'label'       => __( 'Darker Background', 'nova-business' ),
		'description' => __( 'Deepest background shade', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 15,
	) ) );

	// Light Color
	$wp_customize->add_setting( 'nova_business_color_light', array(
		'default'           => '#f8fafc',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_light', array(
		'label'       => __( 'Light Color', 'nova-business' ),
		'description' => __( 'Light text and backgrounds', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 16,
	) ) );

	// Gray Color
	$wp_customize->add_setting( 'nova_business_color_gray', array(
		'default'           => '#94a3b8',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_gray', array(
		'label'       => __( 'Gray Color', 'nova-business' ),
		'description' => __( 'Muted text and borders', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 17,
	) ) );

	// Star/Rating Color
	$wp_customize->add_setting( 'nova_business_color_star', array(
		'default'           => '#fbbf24',
		'sanitize_callback' => 'sanitize_hex_color',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nova_business_color_star', array(
		'label'       => __( 'Star/Rating Color', 'nova-business' ),
		'description' => __( 'Color for star ratings in testimonials', 'nova-business' ),
		'section'     => 'colors',
		'priority'    => 18,
	) ) );

	// ============================================
	// HEADER SECTION
	// ============================================
	$wp_customize->add_section( 'nova_business_header_section', array(
		'title'    => __( 'Header', 'nova-business' ),
		'priority' => 27,
	) );

	$wp_customize->add_setting( 'nova_business_header_cta_text', array(
		'default'           => __( 'Get Started', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_header_cta_text', array(
		'label'   => __( 'Header Button Text', 'nova-business' ),
		'section' => 'nova_business_header_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_header_cta_url', array(
		'default'           => '#contact',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nova_business_header_cta_url', array(
		'label'   => __( 'Header Button URL', 'nova-business' ),
		'section' => 'nova_business_header_section',
		'type'    => 'url',
	) );

	// ============================================
	// TYPOGRAPHY SECTION
	// ============================================
	$wp_customize->add_section( 'nova_business_typography_section', array(
		'title'    => __( 'Typography', 'nova-business' ),
		'priority' => 28,
	) );

	$wp_customize->add_setting( 'nova_business_font_family', array(
		'default'           => 'system',
		'sanitize_callback' => 'nova_business_sanitize_font_family',
	) );
	$wp_customize->add_control( 'nova_business_font_family', array(
		'label'   => __( 'Font Family', 'nova-business' ),
		'section' => 'nova_business_typography_section',
		'type'    => 'select',
		'choices' => array(
			'system'  => __( 'System Default', 'nova-business' ),
			'sans'    => __( 'Sans-serif (Clean)', 'nova-business' ),
			'serif'   => __( 'Serif (Classic)', 'nova-business' ),
			'mono'    => __( 'Monospace (Technical)', 'nova-business' ),
			'rounded' => __( 'Rounded (Friendly)', 'nova-business' ),
		),
	) );

	// ============================================
	// HERO SECTION
	// ============================================
	$wp_customize->add_panel( 'nova_business_hero_panel', array(
		'title'    => __( 'Hero Section', 'nova-business' ),
		'priority' => 30,
	) );

	// Display Settings (top of panel)
	$wp_customize->add_section( 'nova_business_hero_display', array(
		'title'    => __( 'Display', 'nova-business' ),
		'panel'    => 'nova_business_hero_panel',
		'priority' => 1,
	) );

	$wp_customize->add_setting( 'nova_business_hero_enable', array(
		'default'           => true,
		'sanitize_callback' => 'nova_business_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'nova_business_hero_enable', array(
		'label'   => __( 'Enable Hero Section', 'nova-business' ),
		'section' => 'nova_business_hero_display',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_section( 'nova_business_hero_content', array(
		'title'    => __( 'Content', 'nova-business' ),
		'panel'    => 'nova_business_hero_panel',
		'priority' => 2,
	) );

	// Hero Title
	$wp_customize->add_setting( 'nova_business_hero_title', array(
		'default'           => __( 'Grow Your Business With Confidence', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_hero_title', array(
		'label'   => __( 'Hero Title', 'nova-business' ),
		'section' => 'nova_business_hero_content',
		'type'    => 'text',
	) );

	// Hero Subtitle
	$wp_customize->add_setting( 'nova_business_hero_subtitle', array(
		'default'           => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_hero_subtitle', array(
		'label'   => __( 'Hero Subtitle', 'nova-business' ),
		'section' => 'nova_business_hero_content',
		'type'    => 'text',
	) );

	// Primary Button Text
	$wp_customize->add_setting( 'nova_business_hero_btn_primary_text', array(
		'default'           => __( 'Get Started', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_hero_btn_primary_text', array(
		'label'   => __( 'Primary Button Text', 'nova-business' ),
		'section' => 'nova_business_hero_content',
		'type'    => 'text',
	) );

	// Primary Button URL
	$wp_customize->add_setting( 'nova_business_hero_btn_primary_url', array(
		'default'           => '#contact',
		'sanitize_callback' => 'nova_business_sanitize_url',
	) );
	$wp_customize->add_control( 'nova_business_hero_btn_primary_url', array(
		'label'   => __( 'Primary Button URL', 'nova-business' ),
		'section' => 'nova_business_hero_content',
		'type'    => 'text',
	) );

	// Secondary Button Text
	$wp_customize->add_setting( 'nova_business_hero_btn_secondary_text', array(
		'default'           => __( 'Learn More', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_hero_btn_secondary_text', array(
		'label'   => __( 'Secondary Button Text', 'nova-business' ),
		'section' => 'nova_business_hero_content',
		'type'    => 'text',
	) );

	// Secondary Button URL
	$wp_customize->add_setting( 'nova_business_hero_btn_secondary_url', array(
		'default'           => '#services',
		'sanitize_callback' => 'nova_business_sanitize_url',
	) );
	$wp_customize->add_control( 'nova_business_hero_btn_secondary_url', array(
		'label'   => __( 'Secondary Button URL', 'nova-business' ),
		'section' => 'nova_business_hero_content',
		'type'    => 'text',
	) );

	// Hero Stats
	$wp_customize->add_section( 'nova_business_hero_stats', array(
		'title'    => __( 'Stats', 'nova-business' ),
		'panel'    => 'nova_business_hero_panel',
		'priority' => 3,
	) );

	$stat_defaults = array(
		1 => array( 'number' => '150+', 'label' => __( 'Lorem Ipsum', 'nova-business' ) ),
		2 => array( 'number' => '99.9%', 'label' => __( 'Dolor Sit Amet', 'nova-business' ) ),
		3 => array( 'number' => '24/7', 'label' => __( 'Consectetur', 'nova-business' ) ),
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( "nova_business_hero_stat_{$i}_number", array(
			'default'           => $stat_defaults[ $i ]['number'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_hero_stat_{$i}_number", array(
			/* translators: %d: stat number */
			/* translators: %d: stat number */
			'label'   => sprintf( __( 'Stat %d Number', 'nova-business' ), $i ),
			'section' => 'nova_business_hero_stats',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_hero_stat_{$i}_label", array(
			'default'           => $stat_defaults[ $i ]['label'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_hero_stat_{$i}_label", array(
			/* translators: %d: stat number */
			/* translators: %d: stat number */
			'label'   => sprintf( __( 'Stat %d Label', 'nova-business' ), $i ),
			'section' => 'nova_business_hero_stats',
			'type'    => 'text',
		) );
	}

	// ============================================
	// SERVICES SECTION
	// ============================================
	$wp_customize->add_panel( 'nova_business_services_panel', array(
		'title'    => __( 'Services Section', 'nova-business' ),
		'priority' => 31,
	) );

	// Display Settings (top of panel)
	$wp_customize->add_section( 'nova_business_services_display', array(
		'title'    => __( 'Display', 'nova-business' ),
		'panel'    => 'nova_business_services_panel',
		'priority' => 1,
	) );

	$wp_customize->add_setting( 'nova_business_services_enable', array(
		'default'           => true,
		'sanitize_callback' => 'nova_business_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'nova_business_services_enable', array(
		'label'   => __( 'Enable Services Section', 'nova-business' ),
		'section' => 'nova_business_services_display',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_section( 'nova_business_services_header', array(
		'title'    => __( 'Title & Subtitle', 'nova-business' ),
		'panel'    => 'nova_business_services_panel',
		'priority' => 2,
	) );

	$wp_customize->add_setting( 'nova_business_services_title', array(
		'default'           => __( 'Lorem Ipsum Dolor Sit Amet', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_services_title', array(
		'label'   => __( 'Section Title', 'nova-business' ),
		'section' => 'nova_business_services_header',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_services_subtitle', array(
		'default'           => __( 'Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_services_subtitle', array(
		'label'   => __( 'Section Subtitle', 'nova-business' ),
		'section' => 'nova_business_services_header',
		'type'    => 'text',
	) );

	// Service Cards
	$service_defaults = array(
		1 => array(
			'icon'  => 'M13 10V3L4 14h7v7l9-11h-7z',
			'title' => __( 'Lorem Ipsum', 'nova-business' ),
			'desc'  => __( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip.', 'nova-business' ),
		),
		2 => array(
			'icon'  => 'M9 19v-6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2zm0 0V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v10m-6 0a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2m0 0V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2z',
			'title' => __( 'Dolor Sit', 'nova-business' ),
			'desc'  => __( 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat.', 'nova-business' ),
		),
		3 => array(
			'icon'  => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',
			'title' => __( 'Consectetur', 'nova-business' ),
			'desc'  => __( 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit.', 'nova-business' ),
		),
		4 => array(
			'icon'  => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M17 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
			'title' => __( 'Adipiscing', 'nova-business' ),
			'desc'  => __( 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit sed quia.', 'nova-business' ),
		),
		5 => array(
			'icon'  => 'M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z',
			'title' => __( 'Tempor', 'nova-business' ),
			'desc'  => __( 'Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae.', 'nova-business' ),
		),
		6 => array(
			'icon'  => 'M3 18v-6a9 9 0 0 1 18 0v6M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z',
			'title' => __( 'Incididunt', 'nova-business' ),
			'desc'  => __( 'Neque porro quisquam est qui dolorem ipsum quia dolor sit amet consectetur adipisci velit.', 'nova-business' ),
		),
	);

	for ( $i = 1; $i <= 6; $i++ ) {
		$wp_customize->add_section( "nova_business_service_{$i}", array(
			/* translators: %d: service number */
			'title' => sprintf( __( 'Service %d', 'nova-business' ), $i ),
			'panel' => 'nova_business_services_panel',
		) );

		$wp_customize->add_setting( "nova_business_service_{$i}_icon", array(
			'default'           => $service_defaults[ $i ]['icon'],
			'sanitize_callback' => 'nova_business_sanitize_svg_path',
		) );
		$wp_customize->add_control( "nova_business_service_{$i}_icon", array(
			'label'       => __( 'Icon SVG Path', 'nova-business' ),
			'description' => __( 'SVG path data (d attribute)', 'nova-business' ),
			'section'     => "nova_business_service_{$i}",
			'type'        => 'textarea',
		) );

		$wp_customize->add_setting( "nova_business_service_{$i}_title", array(
			'default'           => $service_defaults[ $i ]['title'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_service_{$i}_title", array(
			'label'   => __( 'Title', 'nova-business' ),
			'section' => "nova_business_service_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_service_{$i}_desc", array(
			'default'           => $service_defaults[ $i ]['desc'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_service_{$i}_desc", array(
			'label'   => __( 'Description', 'nova-business' ),
			'section' => "nova_business_service_{$i}",
			'type'    => 'text',
		) );
	}

	// ============================================
	// ABOUT SECTION
	// ============================================
	$wp_customize->add_section( 'nova_business_about_section', array(
		'title'    => __( 'About Section', 'nova-business' ),
		'priority' => 32,
	) );

	// Enable About Section
	$wp_customize->add_setting( 'nova_business_about_enable', array(
		'default'           => true,
		'sanitize_callback' => 'nova_business_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'nova_business_about_enable', array(
		'label'   => __( 'Enable About Section', 'nova-business' ),
		'section' => 'nova_business_about_section',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'nova_business_about_title', array(
		'default'           => __( 'Why Businesses Choose Us', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_about_title', array(
		'label'   => __( 'Section Title', 'nova-business' ),
		'section' => 'nova_business_about_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_about_description', array(
		'default'           => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'nova_business_about_description', array(
		'label'   => __( 'Description', 'nova-business' ),
		'section' => 'nova_business_about_section',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'nova_business_about_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'nova_business_about_image', array(
		'label'   => __( 'About Section Image', 'nova-business' ),
		'section' => 'nova_business_about_section',
	) ) );

	// About Features
	$about_features = array(
		1 => __( 'Lorem ipsum dolor sit', 'nova-business' ),
		2 => __( 'Consectetur adipiscing', 'nova-business' ),
		3 => __( 'Sed do eiusmod tempor', 'nova-business' ),
		4 => __( 'Ut labore et dolore magna', 'nova-business' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( "nova_business_about_feature_{$i}", array(
			'default'           => $about_features[ $i ],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_about_feature_{$i}", array(
			/* translators: %d: feature number */
			'label'   => sprintf( __( 'Feature %d', 'nova-business' ), $i ),
			'section' => 'nova_business_about_section',
			'type'    => 'text',
		) );
	}

	// ============================================
	// TESTIMONIALS SECTION
	// ============================================
	$wp_customize->add_panel( 'nova_business_testimonials_panel', array(
		'title'    => __( 'Testimonials Section', 'nova-business' ),
		'priority' => 33,
	) );

	// Display Settings (top of panel)
	$wp_customize->add_section( 'nova_business_testimonials_display', array(
		'title'    => __( 'Display', 'nova-business' ),
		'panel'    => 'nova_business_testimonials_panel',
		'priority' => 1,
	) );

	$wp_customize->add_setting( 'nova_business_testimonials_enable', array(
		'default'           => true,
		'sanitize_callback' => 'nova_business_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'nova_business_testimonials_enable', array(
		'label'   => __( 'Enable Testimonials Section', 'nova-business' ),
		'section' => 'nova_business_testimonials_display',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_section( 'nova_business_testimonials_header', array(
		'title'    => __( 'Title & Subtitle', 'nova-business' ),
		'panel'    => 'nova_business_testimonials_panel',
		'priority' => 2,
	) );

	$wp_customize->add_setting( 'nova_business_testimonials_title', array(
		'default'           => __( 'Loved by Teams Worldwide', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_testimonials_title', array(
		'label'   => __( 'Section Title', 'nova-business' ),
		'section' => 'nova_business_testimonials_header',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_testimonials_subtitle', array(
		'default'           => __( 'See what our customers have to say about their experience.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_testimonials_subtitle', array(
		'label'   => __( 'Section Subtitle', 'nova-business' ),
		'section' => 'nova_business_testimonials_header',
		'type'    => 'text',
	) );

	// Testimonial Cards
	$testimonial_defaults = array(
		1 => array(
			'quote'  => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'nova-business' ),
			'name'   => __( 'Jane Doe', 'nova-business' ),
			'role'   => __( 'Lorem Ipsum', 'nova-business' ),
			'avatar' => 'JD',
		),
		2 => array(
			'quote'  => __( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'nova-business' ),
			'name'   => __( 'John Smith', 'nova-business' ),
			'role'   => __( 'Dolor Sit Amet', 'nova-business' ),
			'avatar' => 'JS',
		),
		3 => array(
			'quote'  => __( 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'nova-business' ),
			'name'   => __( 'Alex Johnson', 'nova-business' ),
			'role'   => __( 'Consectetur', 'nova-business' ),
			'avatar' => 'AJ',
		),
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_section( "nova_business_testimonial_{$i}", array(
			/* translators: %d: testimonial number */
			'title' => sprintf( __( 'Testimonial %d', 'nova-business' ), $i ),
			'panel' => 'nova_business_testimonials_panel',
		) );

		$wp_customize->add_setting( "nova_business_testimonial_{$i}_quote", array(
			'default'           => $testimonial_defaults[ $i ]['quote'],
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( "nova_business_testimonial_{$i}_quote", array(
			'label'   => __( 'Quote', 'nova-business' ),
			'section' => "nova_business_testimonial_{$i}",
			'type'    => 'textarea',
		) );

		$wp_customize->add_setting( "nova_business_testimonial_{$i}_name", array(
			'default'           => $testimonial_defaults[ $i ]['name'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_testimonial_{$i}_name", array(
			'label'   => __( 'Name', 'nova-business' ),
			'section' => "nova_business_testimonial_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_testimonial_{$i}_role", array(
			'default'           => $testimonial_defaults[ $i ]['role'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_testimonial_{$i}_role", array(
			'label'   => __( 'Role', 'nova-business' ),
			'section' => "nova_business_testimonial_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_testimonial_{$i}_avatar", array(
			'default'           => $testimonial_defaults[ $i ]['avatar'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_testimonial_{$i}_avatar", array(
			'label'       => __( 'Avatar Initials', 'nova-business' ),
			'description' => __( '2 letters (e.g., JD for Jane Doe)', 'nova-business' ),
			'section'     => "nova_business_testimonial_{$i}",
			'type'        => 'text',
		) );
	}

	// ============================================
	// PRICING SECTION
	// ============================================
	$wp_customize->add_panel( 'nova_business_pricing_panel', array(
		'title'    => __( 'Pricing Section', 'nova-business' ),
		'priority' => 34,
	) );

	// Display Settings (top of panel)
	$wp_customize->add_section( 'nova_business_pricing_display', array(
		'title'    => __( 'Display', 'nova-business' ),
		'panel'    => 'nova_business_pricing_panel',
		'priority' => 1,
	) );

	$wp_customize->add_setting( 'nova_business_pricing_enable', array(
		'default'           => true,
		'sanitize_callback' => 'nova_business_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'nova_business_pricing_enable', array(
		'label'   => __( 'Enable Pricing Section', 'nova-business' ),
		'section' => 'nova_business_pricing_display',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_section( 'nova_business_pricing_header', array(
		'title'    => __( 'Title & Subtitle', 'nova-business' ),
		'panel'    => 'nova_business_pricing_panel',
		'priority' => 2,
	) );

	$wp_customize->add_setting( 'nova_business_pricing_title', array(
		'default'           => __( 'Lorem Ipsum Dolor', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_pricing_title', array(
		'label'   => __( 'Section Title', 'nova-business' ),
		'section' => 'nova_business_pricing_header',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_pricing_subtitle', array(
		'default'           => __( 'Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_pricing_subtitle', array(
		'label'   => __( 'Section Subtitle', 'nova-business' ),
		'section' => 'nova_business_pricing_header',
		'type'    => 'text',
	) );

	// Pricing Tiers
	$pricing_defaults = array(
		1 => array(
			'name'     => __( 'Lorem', 'nova-business' ),
			'price'    => '$29',
			'period'   => __( '/month', 'nova-business' ),
			'features' => __( "Lorem ipsum dolor\nSed do eiusmod\nConsectetur adipiscing\nUt labore et dolore\nMagna aliqua", 'nova-business' ),
			'btn_text' => __( 'Lorem Ipsum', 'nova-business' ),
			'featured' => false,
		),
		2 => array(
			'name'     => __( 'Ipsum', 'nova-business' ),
			'price'    => '$99',
			'period'   => __( '/month', 'nova-business' ),
			'features' => __( "Lorem ipsum dolor\nSed do eiusmod\nConsectetur adipiscing\nUt labore et dolore\nMagna aliqua\nTempor incididunt", 'nova-business' ),
			'btn_text' => __( 'Lorem Ipsum', 'nova-business' ),
			'featured' => true,
		),
		3 => array(
			'name'     => __( 'Dolor', 'nova-business' ),
			'price'    => '$299',
			'period'   => __( '/month', 'nova-business' ),
			'features' => __( "Lorem ipsum dolor\nSed do eiusmod\nConsectetur adipiscing\nUt labore et dolore\nMagna aliqua\nTempor incididunt", 'nova-business' ),
			'btn_text' => __( 'Lorem Ipsum', 'nova-business' ),
			'featured' => false,
		),
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_section( "nova_business_pricing_{$i}", array(
			/* translators: %d: pricing tier number */
			'title' => sprintf( __( 'Pricing Tier %d', 'nova-business' ), $i ),
			'panel' => 'nova_business_pricing_panel',
		) );

		$wp_customize->add_setting( "nova_business_pricing_{$i}_name", array(
			'default'           => $pricing_defaults[ $i ]['name'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_pricing_{$i}_name", array(
			'label'   => __( 'Plan Name', 'nova-business' ),
			'section' => "nova_business_pricing_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_pricing_{$i}_price", array(
			'default'           => $pricing_defaults[ $i ]['price'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_pricing_{$i}_price", array(
			'label'   => __( 'Price', 'nova-business' ),
			'section' => "nova_business_pricing_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_pricing_{$i}_period", array(
			'default'           => $pricing_defaults[ $i ]['period'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_pricing_{$i}_period", array(
			'label'   => __( 'Period', 'nova-business' ),
			'section' => "nova_business_pricing_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_pricing_{$i}_features", array(
			'default'           => $pricing_defaults[ $i ]['features'],
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( "nova_business_pricing_{$i}_features", array(
			'label'       => __( 'Features', 'nova-business' ),
			'description' => __( 'One feature per line', 'nova-business' ),
			'section'     => "nova_business_pricing_{$i}",
			'type'        => 'textarea',
		) );

		$wp_customize->add_setting( "nova_business_pricing_{$i}_btn_text", array(
			'default'           => $pricing_defaults[ $i ]['btn_text'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_pricing_{$i}_btn_text", array(
			'label'   => __( 'Button Text', 'nova-business' ),
			'section' => "nova_business_pricing_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_pricing_{$i}_btn_url", array(
			'default'           => '#contact',
			'sanitize_callback' => 'nova_business_sanitize_url',
		) );
		$wp_customize->add_control( "nova_business_pricing_{$i}_btn_url", array(
			'label'   => __( 'Button URL', 'nova-business' ),
			'section' => "nova_business_pricing_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_pricing_{$i}_featured", array(
			'default'           => $pricing_defaults[ $i ]['featured'],
			'sanitize_callback' => 'nova_business_sanitize_checkbox',
		) );
		$wp_customize->add_control( "nova_business_pricing_{$i}_featured", array(
			'label'   => __( 'Featured (highlighted)', 'nova-business' ),
			'section' => "nova_business_pricing_{$i}",
			'type'    => 'checkbox',
		) );
	}

	// ============================================
	// FAQ SECTION
	// ============================================
	$wp_customize->add_panel( 'nova_business_faq_panel', array(
		'title'    => __( 'FAQ Section', 'nova-business' ),
		'priority' => 35,
	) );

	// Display Settings (top of panel)
	$wp_customize->add_section( 'nova_business_faq_display', array(
		'title'    => __( 'Display', 'nova-business' ),
		'panel'    => 'nova_business_faq_panel',
		'priority' => 1,
	) );

	$wp_customize->add_setting( 'nova_business_faq_enable', array(
		'default'           => true,
		'sanitize_callback' => 'nova_business_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'nova_business_faq_enable', array(
		'label'   => __( 'Enable FAQ Section', 'nova-business' ),
		'section' => 'nova_business_faq_display',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_section( 'nova_business_faq_header', array(
		'title'    => __( 'Title & Subtitle', 'nova-business' ),
		'panel'    => 'nova_business_faq_panel',
		'priority' => 2,
	) );

	$wp_customize->add_setting( 'nova_business_faq_title', array(
		'default'           => __( 'Frequently Asked Questions', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_faq_title', array(
		'label'   => __( 'Section Title', 'nova-business' ),
		'section' => 'nova_business_faq_header',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_faq_subtitle', array(
		'default'           => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_faq_subtitle', array(
		'label'   => __( 'Section Subtitle', 'nova-business' ),
		'section' => 'nova_business_faq_header',
		'type'    => 'text',
	) );

	// FAQ Items
	$faq_defaults = array(
		1 => array(
			'question' => __( 'Lorem ipsum dolor sit amet?', 'nova-business' ),
			'answer'   => __( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'nova-business' ),
		),
		2 => array(
			'question' => __( 'Consectetur adipiscing elit?', 'nova-business' ),
			'answer'   => __( 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'nova-business' ),
		),
		3 => array(
			'question' => __( 'Sed do eiusmod tempor incididunt?', 'nova-business' ),
			'answer'   => __( 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'nova-business' ),
		),
		4 => array(
			'question' => __( 'Ut labore et dolore magna aliqua?', 'nova-business' ),
			'answer'   => __( 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores.', 'nova-business' ),
		),
		5 => array(
			'question' => __( 'Quis autem vel eum iure?', 'nova-business' ),
			'answer'   => __( 'Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit.', 'nova-business' ),
		),
	);

	for ( $i = 1; $i <= 5; $i++ ) {
		$wp_customize->add_section( "nova_business_faq_{$i}", array(
			/* translators: %d: FAQ item number */
			'title' => sprintf( __( 'FAQ Item %d', 'nova-business' ), $i ),
			'panel' => 'nova_business_faq_panel',
		) );

		$wp_customize->add_setting( "nova_business_faq_{$i}_question", array(
			'default'           => $faq_defaults[ $i ]['question'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_faq_{$i}_question", array(
			'label'   => __( 'Question', 'nova-business' ),
			'section' => "nova_business_faq_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_faq_{$i}_answer", array(
			'default'           => $faq_defaults[ $i ]['answer'],
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( "nova_business_faq_{$i}_answer", array(
			'label'   => __( 'Answer', 'nova-business' ),
			'section' => "nova_business_faq_{$i}",
			'type'    => 'textarea',
		) );
	}

	// ============================================
	// CTA SECTION
	// ============================================
	$wp_customize->add_section( 'nova_business_cta_section', array(
		'title'    => __( 'CTA Section', 'nova-business' ),
		'priority' => 36,
	) );

	// Enable CTA Section
	$wp_customize->add_setting( 'nova_business_cta_enable', array(
		'default'           => true,
		'sanitize_callback' => 'nova_business_sanitize_checkbox',
	) );
	$wp_customize->add_control( 'nova_business_cta_enable', array(
		'label'   => __( 'Enable CTA Section', 'nova-business' ),
		'section' => 'nova_business_cta_section',
		'type'    => 'checkbox',
	) );

	$wp_customize->add_setting( 'nova_business_cta_title', array(
		'default'           => __( 'Lorem Ipsum Dolor Sit', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_cta_title', array(
		'label'   => __( 'Title', 'nova-business' ),
		'section' => 'nova_business_cta_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_cta_subtitle', array(
		'default'           => __( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_cta_subtitle', array(
		'label'   => __( 'Subtitle', 'nova-business' ),
		'section' => 'nova_business_cta_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_cta_btn_text', array(
		'default'           => __( 'Get Started', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_cta_btn_text', array(
		'label'   => __( 'Button Text', 'nova-business' ),
		'section' => 'nova_business_cta_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_cta_btn_url', array(
		'default'           => '#contact',
		'sanitize_callback' => 'nova_business_sanitize_url',
	) );
	$wp_customize->add_control( 'nova_business_cta_btn_url', array(
		'label'   => __( 'Button URL', 'nova-business' ),
		'section' => 'nova_business_cta_section',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_cta_note', array(
		'default'           => __( 'Sed do eiusmod tempor', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_cta_note', array(
		'label'   => __( 'Note Text', 'nova-business' ),
		'section' => 'nova_business_cta_section',
		'type'    => 'text',
	) );

	// ============================================
	// FOOTER SECTION
	// ============================================
	$wp_customize->add_panel( 'nova_business_footer_panel', array(
		'title'    => __( 'Footer', 'nova-business' ),
		'priority' => 37,
	) );

	// Footer Tagline Section
	$wp_customize->add_section( 'nova_business_footer_tagline', array(
		'title'    => __( 'Tagline', 'nova-business' ),
		'panel'    => 'nova_business_footer_panel',
		'priority' => 1,
	) );

	$wp_customize->add_setting( 'nova_business_footer_tagline', array(
		'default'           => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_footer_tagline', array(
		'label'       => __( 'Footer Tagline', 'nova-business' ),
		'description' => __( 'Short description shown below the site name in the footer.', 'nova-business' ),
		'section'     => 'nova_business_footer_tagline',
		'type'        => 'textarea',
	) );

	// Social Links Section
	$wp_customize->add_section( 'nova_business_footer_social', array(
		'title' => __( 'Social Links', 'nova-business' ),
		'panel' => 'nova_business_footer_panel',
	) );

	$wp_customize->add_setting( 'nova_business_footer_facebook', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nova_business_footer_facebook', array(
		'label'       => __( 'Facebook URL', 'nova-business' ),
		'description' => __( 'Leave empty to hide', 'nova-business' ),
		'section'     => 'nova_business_footer_social',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'nova_business_footer_twitter', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nova_business_footer_twitter', array(
		'label'       => __( 'Twitter/X URL', 'nova-business' ),
		'description' => __( 'Leave empty to hide', 'nova-business' ),
		'section'     => 'nova_business_footer_social',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'nova_business_footer_linkedin', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nova_business_footer_linkedin', array(
		'label'       => __( 'LinkedIn URL', 'nova-business' ),
		'description' => __( 'Leave empty to hide', 'nova-business' ),
		'section'     => 'nova_business_footer_social',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'nova_business_footer_instagram', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nova_business_footer_instagram', array(
		'label'       => __( 'Instagram URL', 'nova-business' ),
		'description' => __( 'Leave empty to hide', 'nova-business' ),
		'section'     => 'nova_business_footer_social',
		'type'        => 'url',
	) );

	// Footer Columns Section
	$wp_customize->add_section( 'nova_business_footer_columns', array(
		'title' => __( 'Column Titles', 'nova-business' ),
		'panel' => 'nova_business_footer_panel',
	) );

	$wp_customize->add_setting( 'nova_business_footer_col1_title', array(
		'default'           => __( 'Services', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_footer_col1_title', array(
		'label'   => __( 'Column 1 Title', 'nova-business' ),
		'section' => 'nova_business_footer_columns',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_footer_col2_title', array(
		'default'           => __( 'Company', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_footer_col2_title', array(
		'label'   => __( 'Column 2 Title', 'nova-business' ),
		'section' => 'nova_business_footer_columns',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_footer_col3_title', array(
		'default'           => __( 'Resources', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_footer_col3_title', array(
		'label'   => __( 'Column 3 Title', 'nova-business' ),
		'section' => 'nova_business_footer_columns',
		'type'    => 'text',
	) );

	// Legal Links Section
	$wp_customize->add_section( 'nova_business_footer_legal', array(
		'title' => __( 'Legal Links', 'nova-business' ),
		'panel' => 'nova_business_footer_panel',
	) );

	$wp_customize->add_setting( 'nova_business_footer_privacy_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nova_business_footer_privacy_url', array(
		'label'       => __( 'Privacy Policy URL', 'nova-business' ),
		'description' => __( 'Leave empty to hide', 'nova-business' ),
		'section'     => 'nova_business_footer_legal',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'nova_business_footer_terms_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nova_business_footer_terms_url', array(
		'label'       => __( 'Terms of Service URL', 'nova-business' ),
		'description' => __( 'Leave empty to hide', 'nova-business' ),
		'section'     => 'nova_business_footer_legal',
		'type'        => 'url',
	) );

	$wp_customize->add_setting( 'nova_business_footer_cookie_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nova_business_footer_cookie_url', array(
		'label'       => __( 'Cookie Policy URL', 'nova-business' ),
		'description' => __( 'Leave empty to hide', 'nova-business' ),
		'section'     => 'nova_business_footer_legal',
		'type'        => 'url',
	) );

	// Copyright Text Section
	$wp_customize->add_section( 'nova_business_footer_copyright', array(
		'title' => __( 'Copyright', 'nova-business' ),
		'panel' => 'nova_business_footer_panel',
	) );

	$wp_customize->add_setting( 'nova_business_footer_copyright_text', array(
		'default'           => __( 'All rights reserved.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_footer_copyright_text', array(
		'label'       => __( 'Copyright Text', 'nova-business' ),
		'description' => __( 'Year and site name are added automatically', 'nova-business' ),
		'section'     => 'nova_business_footer_copyright',
		'type'        => 'text',
	) );

	// Footer Menu Links - Column 1 (Services)
	$wp_customize->add_section( 'nova_business_footer_menu1', array(
		'title'       => __( 'Column 1 Links', 'nova-business' ),
		'description' => __( 'Default links when no WordPress menu is assigned to Footer Services.', 'nova-business' ),
		'panel'       => 'nova_business_footer_panel',
	) );

	$footer_menu1_defaults = array(
		1 => array( 'text' => __( 'Web Development', 'nova-business' ), 'url' => '#' ),
		2 => array( 'text' => __( 'Mobile Apps', 'nova-business' ), 'url' => '#' ),
		3 => array( 'text' => __( 'UI/UX Design', 'nova-business' ), 'url' => '#' ),
		4 => array( 'text' => __( 'Consulting', 'nova-business' ), 'url' => '#' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( "nova_business_footer_menu1_{$i}_text", array(
			'default'           => $footer_menu1_defaults[ $i ]['text'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_footer_menu1_{$i}_text", array(
			/* translators: %d: link number */
			'label'   => sprintf( __( 'Link %d Text', 'nova-business' ), $i ),
			'section' => 'nova_business_footer_menu1',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_footer_menu1_{$i}_url", array(
			'default'           => $footer_menu1_defaults[ $i ]['url'],
			'sanitize_callback' => 'nova_business_sanitize_url',
		) );
		$wp_customize->add_control( "nova_business_footer_menu1_{$i}_url", array(
			/* translators: %d: link number */
			'label'   => sprintf( __( 'Link %d URL', 'nova-business' ), $i ),
			'section' => 'nova_business_footer_menu1',
			'type'    => 'text',
		) );
	}

	// Footer Menu Links - Column 2 (Company)
	$wp_customize->add_section( 'nova_business_footer_menu2', array(
		'title'       => __( 'Column 2 Links', 'nova-business' ),
		'description' => __( 'Default links when no WordPress menu is assigned to Footer Company.', 'nova-business' ),
		'panel'       => 'nova_business_footer_panel',
	) );

	$footer_menu2_defaults = array(
		1 => array( 'text' => __( 'About Us', 'nova-business' ), 'url' => '#' ),
		2 => array( 'text' => __( 'Careers', 'nova-business' ), 'url' => '#' ),
		3 => array( 'text' => __( 'Blog', 'nova-business' ), 'url' => '#' ),
		4 => array( 'text' => __( 'Contact', 'nova-business' ), 'url' => '#' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( "nova_business_footer_menu2_{$i}_text", array(
			'default'           => $footer_menu2_defaults[ $i ]['text'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_footer_menu2_{$i}_text", array(
			/* translators: %d: link number */
			'label'   => sprintf( __( 'Link %d Text', 'nova-business' ), $i ),
			'section' => 'nova_business_footer_menu2',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_footer_menu2_{$i}_url", array(
			'default'           => $footer_menu2_defaults[ $i ]['url'],
			'sanitize_callback' => 'nova_business_sanitize_url',
		) );
		$wp_customize->add_control( "nova_business_footer_menu2_{$i}_url", array(
			/* translators: %d: link number */
			'label'   => sprintf( __( 'Link %d URL', 'nova-business' ), $i ),
			'section' => 'nova_business_footer_menu2',
			'type'    => 'text',
		) );
	}

	// Footer Menu Links - Column 3 (Resources)
	$wp_customize->add_section( 'nova_business_footer_menu3', array(
		'title'       => __( 'Column 3 Links', 'nova-business' ),
		'description' => __( 'Default links when no WordPress menu is assigned to Footer Resources.', 'nova-business' ),
		'panel'       => 'nova_business_footer_panel',
	) );

	$footer_menu3_defaults = array(
		1 => array( 'text' => __( 'Documentation', 'nova-business' ), 'url' => '#' ),
		2 => array( 'text' => __( 'Help Center', 'nova-business' ), 'url' => '#' ),
		3 => array( 'text' => __( 'Community', 'nova-business' ), 'url' => '#' ),
		4 => array( 'text' => __( 'Partners', 'nova-business' ), 'url' => '#' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( "nova_business_footer_menu3_{$i}_text", array(
			'default'           => $footer_menu3_defaults[ $i ]['text'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_footer_menu3_{$i}_text", array(
			/* translators: %d: link number */
			'label'   => sprintf( __( 'Link %d Text', 'nova-business' ), $i ),
			'section' => 'nova_business_footer_menu3',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_footer_menu3_{$i}_url", array(
			'default'           => $footer_menu3_defaults[ $i ]['url'],
			'sanitize_callback' => 'nova_business_sanitize_url',
		) );
		$wp_customize->add_control( "nova_business_footer_menu3_{$i}_url", array(
			/* translators: %d: link number */
			'label'   => sprintf( __( 'Link %d URL', 'nova-business' ), $i ),
			'section' => 'nova_business_footer_menu3',
			'type'    => 'text',
		) );
	}

	// ============================================
	// PAGE TEMPLATES PANEL
	// ============================================
	$wp_customize->add_panel( 'nova_business_page_templates_panel', array(
		'title'    => __( 'Page Templates', 'nova-business' ),
		'priority' => 38,
	) );

	// ============================================
	// PRICING PAGE TEMPLATE
	// ============================================
	$wp_customize->add_section( 'nova_business_tpl_pricing_general', array(
		'title' => __( 'Pricing Page - General', 'nova-business' ),
		'panel' => 'nova_business_page_templates_panel',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_pricing_subtitle', array(
		'default'           => __( 'Choose the perfect plan for your needs', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_tpl_pricing_subtitle', array(
		'label'       => __( 'Default Subtitle', 'nova-business' ),
		'description' => __( 'Shown when page has no excerpt', 'nova-business' ),
		'section'     => 'nova_business_tpl_pricing_general',
		'type'        => 'text',
	) );

	// Pricing Plans
	$pricing_tpl_defaults = array(
		1 => array( 'name' => __( 'Lorem', 'nova-business' ), 'desc' => __( 'Lorem ipsum dolor', 'nova-business' ), 'price' => '9', 'currency' => '$', 'period' => __( '/month', 'nova-business' ), 'features' => __( "Lorem ipsum\nDolor sit amet\nConsectetur", 'nova-business' ), 'btn' => __( 'Lorem Ipsum', 'nova-business' ), 'featured' => false ),
		2 => array( 'name' => __( 'Ipsum', 'nova-business' ), 'desc' => __( 'Consectetur adipiscing', 'nova-business' ), 'price' => '29', 'currency' => '$', 'period' => __( '/month', 'nova-business' ), 'features' => __( "Lorem ipsum\nDolor sit amet\nConsectetur\nAdipiscing elit", 'nova-business' ), 'btn' => __( 'Lorem Ipsum', 'nova-business' ), 'featured' => true ),
		3 => array( 'name' => __( 'Dolor', 'nova-business' ), 'desc' => __( 'Sed do eiusmod tempor', 'nova-business' ), 'price' => '99', 'currency' => '$', 'period' => __( '/month', 'nova-business' ), 'features' => __( "Lorem ipsum\nDolor sit amet\nConsectetur\nAdipiscing elit\nSed do eiusmod", 'nova-business' ), 'btn' => __( 'Lorem Ipsum', 'nova-business' ), 'featured' => false ),
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_section( "nova_business_tpl_pricing_plan_{$i}", array(
			/* translators: %d: plan number */
			'title' => sprintf( __( 'Pricing Page - Plan %d', 'nova-business' ), $i ),
			'panel' => 'nova_business_page_templates_panel',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_name", array(
			'default'           => $pricing_tpl_defaults[ $i ]['name'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_name", array(
			'label'   => __( 'Plan Name', 'nova-business' ),
			'section' => "nova_business_tpl_pricing_plan_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_desc", array(
			'default'           => $pricing_tpl_defaults[ $i ]['desc'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_desc", array(
			'label'   => __( 'Plan Description', 'nova-business' ),
			'section' => "nova_business_tpl_pricing_plan_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_currency", array(
			'default'           => $pricing_tpl_defaults[ $i ]['currency'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_currency", array(
			'label'   => __( 'Currency Symbol', 'nova-business' ),
			'section' => "nova_business_tpl_pricing_plan_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_price", array(
			'default'           => $pricing_tpl_defaults[ $i ]['price'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_price", array(
			'label'   => __( 'Price', 'nova-business' ),
			'section' => "nova_business_tpl_pricing_plan_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_period", array(
			'default'           => $pricing_tpl_defaults[ $i ]['period'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_period", array(
			'label'   => __( 'Period (e.g. /month)', 'nova-business' ),
			'section' => "nova_business_tpl_pricing_plan_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_features", array(
			'default'           => $pricing_tpl_defaults[ $i ]['features'],
			'sanitize_callback' => 'sanitize_textarea_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_features", array(
			'label'       => __( 'Features (one per line)', 'nova-business' ),
			'description' => __( 'Prefix with - to show as excluded', 'nova-business' ),
			'section'     => "nova_business_tpl_pricing_plan_{$i}",
			'type'        => 'textarea',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_btn", array(
			'default'           => $pricing_tpl_defaults[ $i ]['btn'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_btn", array(
			'label'   => __( 'Button Text', 'nova-business' ),
			'section' => "nova_business_tpl_pricing_plan_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_btn_url", array(
			'default'           => '#',
			'sanitize_callback' => 'nova_business_sanitize_url',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_btn_url", array(
			'label'   => __( 'Button URL', 'nova-business' ),
			'section' => "nova_business_tpl_pricing_plan_{$i}",
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_pricing_{$i}_featured", array(
			'default'           => $pricing_tpl_defaults[ $i ]['featured'],
			'sanitize_callback' => 'nova_business_sanitize_checkbox',
		) );
		$wp_customize->add_control( "nova_business_tpl_pricing_{$i}_featured", array(
			'label'   => __( 'Featured (Most Popular)', 'nova-business' ),
			'section' => "nova_business_tpl_pricing_plan_{$i}",
			'type'    => 'checkbox',
		) );
	}

	// ============================================
	// CONTACT PAGE TEMPLATE
	// ============================================
	$wp_customize->add_section( 'nova_business_tpl_contact', array(
		'title' => __( 'Contact Page', 'nova-business' ),
		'panel' => 'nova_business_page_templates_panel',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_contact_subtitle', array(
		'default'           => __( 'We would love to hear from you. Get in touch with us.', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_tpl_contact_subtitle', array(
		'label'   => __( 'Default Subtitle', 'nova-business' ),
		'section' => 'nova_business_tpl_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_contact_phone', array(
		'default'           => '+1 (555) 123-4567',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_tpl_contact_phone', array(
		'label'   => __( 'Phone Number', 'nova-business' ),
		'section' => 'nova_business_tpl_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_contact_email', array(
		'default'           => 'hello@example.com',
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'nova_business_tpl_contact_email', array(
		'label'   => __( 'Email Address', 'nova-business' ),
		'section' => 'nova_business_tpl_contact',
		'type'    => 'email',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_contact_address', array(
		'default'           => "123 Business Street\nNew York, NY 10001",
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'nova_business_tpl_contact_address', array(
		'label'   => __( 'Address', 'nova-business' ),
		'section' => 'nova_business_tpl_contact',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_contact_twitter', array(
		'default'           => '#',
		'sanitize_callback' => 'nova_business_sanitize_url',
	) );
	$wp_customize->add_control( 'nova_business_tpl_contact_twitter', array(
		'label'   => __( 'Twitter URL', 'nova-business' ),
		'section' => 'nova_business_tpl_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_contact_linkedin', array(
		'default'           => '#',
		'sanitize_callback' => 'nova_business_sanitize_url',
	) );
	$wp_customize->add_control( 'nova_business_tpl_contact_linkedin', array(
		'label'   => __( 'LinkedIn URL', 'nova-business' ),
		'section' => 'nova_business_tpl_contact',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_contact_facebook', array(
		'default'           => '#',
		'sanitize_callback' => 'nova_business_sanitize_url',
	) );
	$wp_customize->add_control( 'nova_business_tpl_contact_facebook', array(
		'label'   => __( 'Facebook URL', 'nova-business' ),
		'section' => 'nova_business_tpl_contact',
		'type'    => 'text',
	) );

	// ============================================
	// ABOUT PAGE TEMPLATE
	// ============================================
	$wp_customize->add_section( 'nova_business_tpl_about_general', array(
		'title' => __( 'About Page - General', 'nova-business' ),
		'panel' => 'nova_business_page_templates_panel',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_about_subtitle', array(
		'default'           => __( 'Learn more about who we are and what we do', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_tpl_about_subtitle', array(
		'label'   => __( 'Default Subtitle', 'nova-business' ),
		'section' => 'nova_business_tpl_about_general',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_about_story_title', array(
		'default'           => __( 'Our Story', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_tpl_about_story_title', array(
		'label'   => __( 'Story Section Title', 'nova-business' ),
		'section' => 'nova_business_tpl_about_general',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_about_story_text', array(
		'default'           => __( "We started with a simple idea: make technology accessible to everyone. What began as a small team with big dreams has grown into a company trusted by thousands.\n\nOur journey has been defined by innovation, dedication, and an unwavering commitment to our customers.", 'nova-business' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'nova_business_tpl_about_story_text', array(
		'label'   => __( 'Story Text', 'nova-business' ),
		'section' => 'nova_business_tpl_about_general',
		'type'    => 'textarea',
	) );

	// Story Image
	$wp_customize->add_setting( 'nova_business_tpl_about_story_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'nova_business_tpl_about_story_image', array(
		'label'   => __( 'Story Image', 'nova-business' ),
		'section' => 'nova_business_tpl_about_general',
	) ) );

	// About Values
	$wp_customize->add_section( 'nova_business_tpl_about_values', array(
		'title' => __( 'About Page - Values', 'nova-business' ),
		'panel' => 'nova_business_page_templates_panel',
	) );

	$wp_customize->add_setting( 'nova_business_tpl_about_values_title', array(
		'default'           => __( 'Our Values', 'nova-business' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'nova_business_tpl_about_values_title', array(
		'label'   => __( 'Section Title', 'nova-business' ),
		'section' => 'nova_business_tpl_about_values',
		'type'    => 'text',
	) );

	$about_values_defaults = array(
		1 => array( 'title' => __( 'Innovation', 'nova-business' ), 'desc' => __( 'We constantly push boundaries and explore new possibilities to deliver cutting-edge solutions.', 'nova-business' ) ),
		2 => array( 'title' => __( 'Collaboration', 'nova-business' ), 'desc' => __( 'We believe in the power of teamwork and building strong relationships with our clients.', 'nova-business' ) ),
		3 => array( 'title' => __( 'Quality', 'nova-business' ), 'desc' => __( 'We never compromise on quality. Every product we deliver meets the highest standards.', 'nova-business' ) ),
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		$wp_customize->add_setting( "nova_business_tpl_about_value_{$i}_title", array(
			'default'           => $about_values_defaults[ $i ]['title'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_about_value_{$i}_title", array(
			/* translators: %d: value number */
			'label'   => sprintf( __( 'Value %d Title', 'nova-business' ), $i ),
			'section' => 'nova_business_tpl_about_values',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_about_value_{$i}_desc", array(
			'default'           => $about_values_defaults[ $i ]['desc'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_about_value_{$i}_desc", array(
			/* translators: %d: value number */
			'label'   => sprintf( __( 'Value %d Description', 'nova-business' ), $i ),
			'section' => 'nova_business_tpl_about_values',
			'type'    => 'text',
		) );
	}

	// About Stats
	$wp_customize->add_section( 'nova_business_tpl_about_stats', array(
		'title' => __( 'About Page - Stats', 'nova-business' ),
		'panel' => 'nova_business_page_templates_panel',
	) );

	$about_stats_defaults = array(
		1 => array( 'number' => '500+', 'label' => __( 'Happy Clients', 'nova-business' ) ),
		2 => array( 'number' => '50+', 'label' => __( 'Team Members', 'nova-business' ) ),
		3 => array( 'number' => '10+', 'label' => __( 'Years Experience', 'nova-business' ) ),
		4 => array( 'number' => '99%', 'label' => __( 'Satisfaction Rate', 'nova-business' ) ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( "nova_business_tpl_about_stat_{$i}_number", array(
			'default'           => $about_stats_defaults[ $i ]['number'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_about_stat_{$i}_number", array(
			/* translators: %d: stat number */
			'label'   => sprintf( __( 'Stat %d Number', 'nova-business' ), $i ),
			'section' => 'nova_business_tpl_about_stats',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_about_stat_{$i}_label", array(
			'default'           => $about_stats_defaults[ $i ]['label'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_about_stat_{$i}_label", array(
			/* translators: %d: stat number */
			'label'   => sprintf( __( 'Stat %d Label', 'nova-business' ), $i ),
			'section' => 'nova_business_tpl_about_stats',
			'type'    => 'text',
		) );
	}

	// About Team
	$wp_customize->add_section( 'nova_business_tpl_about_team', array(
		'title' => __( 'About Page - Team', 'nova-business' ),
		'panel' => 'nova_business_page_templates_panel',
	) );

	$about_team_defaults = array(
		1 => array( 'name' => __( 'John Doe', 'nova-business' ), 'role' => __( 'CEO & Founder', 'nova-business' ), 'initials' => 'JD' ),
		2 => array( 'name' => __( 'Jane Smith', 'nova-business' ), 'role' => __( 'CTO', 'nova-business' ), 'initials' => 'JS' ),
		3 => array( 'name' => __( 'Mike Johnson', 'nova-business' ), 'role' => __( 'Lead Designer', 'nova-business' ), 'initials' => 'MJ' ),
		4 => array( 'name' => __( 'Sarah Wilson', 'nova-business' ), 'role' => __( 'Marketing Director', 'nova-business' ), 'initials' => 'SW' ),
	);

	for ( $i = 1; $i <= 4; $i++ ) {
		$wp_customize->add_setting( "nova_business_tpl_about_team_{$i}_name", array(
			'default'           => $about_team_defaults[ $i ]['name'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_about_team_{$i}_name", array(
			/* translators: %d: team member number */
			'label'   => sprintf( __( 'Team Member %d Name', 'nova-business' ), $i ),
			'section' => 'nova_business_tpl_about_team',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_about_team_{$i}_role", array(
			'default'           => $about_team_defaults[ $i ]['role'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_about_team_{$i}_role", array(
			/* translators: %d: team member number */
			'label'   => sprintf( __( 'Team Member %d Role', 'nova-business' ), $i ),
			'section' => 'nova_business_tpl_about_team',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( "nova_business_tpl_about_team_{$i}_photo", array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "nova_business_tpl_about_team_{$i}_photo", array(
			/* translators: %d: team member number */
			'label'   => sprintf( __( 'Team Member %d Photo', 'nova-business' ), $i ),
			'section' => 'nova_business_tpl_about_team',
		) ) );

		$wp_customize->add_setting( "nova_business_tpl_about_team_{$i}_initials", array(
			'default'           => $about_team_defaults[ $i ]['initials'],
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( "nova_business_tpl_about_team_{$i}_initials", array(
			/* translators: %d: team member number */
			'label'       => sprintf( __( 'Team Member %d Initials', 'nova-business' ), $i ),
			'description' => __( 'Shown if no photo uploaded', 'nova-business' ),
			'section'     => 'nova_business_tpl_about_team',
			'type'        => 'text',
		) );
	}
}
add_action( 'customize_register', 'nova_business_customize_register' );

/**
 * Sanitize checkbox
 */
function nova_business_sanitize_checkbox( $checked ) {
	return ( ( isset( $checked ) && true == $checked ) ? true : false );
}

/**
 * Sanitize SVG path data
 */
function nova_business_sanitize_svg_path( $input ) {
	// Allow only valid SVG path characters
	return preg_replace( '/[^A-Za-z0-9\s\.\,\-]/', '', $input );
}

/**
 * Sanitize URL - allows anchor links
 */
function nova_business_sanitize_url( $input ) {
	if ( strpos( $input, '#' ) === 0 ) {
		return sanitize_text_field( $input );
	}
	return esc_url_raw( $input );
}

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function nova_business_customize_partial_blogname() {
	echo esc_html( get_bloginfo( 'name' ) );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function nova_business_customize_partial_blogdescription() {
	echo esc_html( get_bloginfo( 'description' ) );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function nova_business_customize_preview_js() {
	wp_enqueue_script( 'nova-business-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), NOVA_BUSINESS_VERSION, true );
}
add_action( 'customize_preview_init', 'nova_business_customize_preview_js' );

/**
 * Add AI Chatbot section
 */
function nova_business_customize_register_chatbot( $wp_customize ) {
	// Add AI Chatbot Section
	$wp_customize->add_section( 'nova_business_chatbot_section', array(
		'title'    => __( 'AI Chatbot', 'nova-business' ),
		'priority' => 25,
	) );

	// Dummy setting for the chatbot info
	$wp_customize->add_setting( 'nova_business_chatbot_dummy', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new Nova_Business_Chatbot_Control( $wp_customize, 'nova_business_chatbot_dummy', array(
		'section' => 'nova_business_chatbot_section',
	) ) );
}
add_action( 'customize_register', 'nova_business_customize_register_chatbot', 5 );

/**
 * Custom AI Chatbot Control
 */
if ( class_exists( 'WP_Customize_Control' ) ) {
	class Nova_Business_Chatbot_Control extends WP_Customize_Control {
		public $type = 'nova_business_chatbot_info';

		public function render_content() {
			// Check plugin status
			$plugin_slug = 'asyntai-ai-chatbot/asyntai-chatbot.php';
			$plugin_installed = file_exists( WP_PLUGIN_DIR . '/' . $plugin_slug );
			$plugin_active = is_plugin_active( $plugin_slug );

			?>
			<style>
				.nova-chatbot-box {
					background: #1e1e2e;
					border: 1px solid #3f3f5a;
					border-radius: 8px;
					padding: 16px;
					margin-top: 8px;
				}
				.nova-chatbot-box p {
					color: #a1a1aa;
					font-size: 13px;
					line-height: 1.5;
					margin: 0 0 12px;
				}
				.nova-chatbot-box .nova-btn {
					display: block;
					width: 100%;
					padding: 10px 16px;
					background: #6366f1;
					color: #fff !important;
					border: none;
					border-radius: 6px;
					font-size: 13px;
					font-weight: 500;
					text-align: center;
					text-decoration: none;
					cursor: pointer;
					box-sizing: border-box;
				}
				.nova-chatbot-box .nova-btn:hover {
					background: #5558e3;
					color: #fff !important;
				}
				.nova-chatbot-box .nova-btn-outline {
					background: transparent;
					border: 1px solid #6366f1;
					color: #6366f1 !important;
				}
				.nova-chatbot-box .nova-btn-outline:hover {
					background: rgba(99, 102, 241, 0.1);
					color: #6366f1 !important;
				}
				.nova-chatbot-box .nova-link {
					display: block;
					margin-top: 10px;
					color: #fff !important;
					font-size: 13px;
					text-align: center;
					text-decoration: none;
				}
				.nova-chatbot-box .nova-link:hover {
					text-decoration: underline;
				}
			</style>

			<div class="nova-chatbot-box">
				<?php if ( $plugin_active ) : ?>
					<p><?php esc_html_e( 'Asyntai AI Chatbot is installed. Configure it to engage your visitors with AI-powered responses.', 'nova-business' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=asyntai' ) ); ?>" class="nova-btn">
						<?php esc_html_e( 'Chatbot Settings', 'nova-business' ); ?>
					</a>

				<?php elseif ( $plugin_installed ) : ?>
					<p><?php esc_html_e( 'Asyntai AI Chatbot is installed but not activated. Activate it to start using AI on your site.', 'nova-business' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'plugins.php?s=asyntai&plugin_status=inactive' ) ); ?>" class="nova-btn">
						<?php esc_html_e( 'Activate Plugin', 'nova-business' ); ?>
					</a>

				<?php else : ?>
					<p><?php esc_html_e( 'Add an AI chatbot that answers visitor questions 24/7 with human-like responses.', 'nova-business' ); ?></p>
					<a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=asyntai+ai+chatbot&tab=search&type=term' ) ); ?>" class="nova-btn">
						<?php esc_html_e( 'Install Plugin', 'nova-business' ); ?>
					</a>
					<a href="https://asyntai.com" target="_blank" rel="noopener" class="nova-link">
						<?php esc_html_e( 'Learn more', 'nova-business' ); ?> &rarr;
					</a>
				<?php endif; ?>
			</div>
			<?php
		}
	}
}

/**
 * Add Reset to Defaults section
 */
function nova_business_customize_register_reset( $wp_customize ) {
	// Add Reset Section
	$wp_customize->add_section( 'nova_business_reset_section', array(
		'title'       => __( 'Reset to Defaults', 'nova-business' ),
		'priority'    => 999,
		'description' => __( 'Reset all theme customizations to their default values.', 'nova-business' ),
	) );

	// Dummy setting for the reset button
	$wp_customize->add_setting( 'nova_business_reset_dummy', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
	) );

	$wp_customize->add_control( new Nova_Business_Reset_Control( $wp_customize, 'nova_business_reset_dummy', array(
		'section' => 'nova_business_reset_section',
	) ) );
}
add_action( 'customize_register', 'nova_business_customize_register_reset', 99 );

/**
 * Custom Reset Button Control
 */
if ( class_exists( 'WP_Customize_Control' ) ) {
	class Nova_Business_Reset_Control extends WP_Customize_Control {
		public $type = 'nova_business_reset_button';

		public function render_content() {
			?>
			<div style="margin-top: 20px;">
				<p style="margin-bottom: 15px; color: #d63638; font-weight: 500;">
					<?php esc_html_e( 'Warning: This will reset ALL theme settings to their defaults. This action cannot be undone.', 'nova-business' ); ?>
				</p>
				<button type="button" class="button button-secondary" id="nova-reset-defaults" style="background: #d63638; color: white; border-color: #d63638;">
					<?php esc_html_e( 'Reset All Settings', 'nova-business' ); ?>
				</button>
			</div>
			<?php
		}
	}
}

/**
 * Enqueue Customizer control scripts
 */
function nova_business_customizer_controls_js() {
	wp_enqueue_script(
		'nova-business-customizer-controls',
		get_template_directory_uri() . '/js/customizer-controls.js',
		array( 'jquery', 'customize-controls' ),
		NOVA_BUSINESS_VERSION,
		true
	);
	wp_localize_script( 'nova-business-customizer-controls', 'novaBusinessCustomizer', array(
		'ajaxurl'      => admin_url( 'admin-ajax.php' ),
		'nonce'        => wp_create_nonce( 'nova_business_reset_nonce' ),
		'confirmTitle' => __( 'Reset All Settings?', 'nova-business' ),
		'confirmText'  => __( 'Are you sure you want to reset ALL theme settings to their defaults? This will remove all your customizations including colors, texts, and images. This action cannot be undone!', 'nova-business' ),
		'confirmYes'   => __( 'Yes, Reset Everything', 'nova-business' ),
		'confirmNo'    => __( 'Cancel', 'nova-business' ),
		'resetting'    => __( 'Resetting...', 'nova-business' ),
		'success'      => __( 'All settings have been reset to defaults. The page will now reload.', 'nova-business' ),
		'error'        => __( 'An error occurred. Please try again.', 'nova-business' ),
	) );
}
add_action( 'customize_controls_enqueue_scripts', 'nova_business_customizer_controls_js' );

/**
 * AJAX handler to reset theme mods
 */
function nova_business_reset_customizer() {
	// Verify nonce
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'nova_business_reset_nonce' ) ) {
		wp_send_json_error( 'Invalid nonce' );
	}

	// Check permissions
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( 'Permission denied' );
	}

	// Remove all theme mods for this theme
	remove_theme_mods();

	wp_send_json_success();
}
add_action( 'wp_ajax_nova_business_reset_customizer', 'nova_business_reset_customizer' );

/**
 * Convert hex color to RGB values
 */
function nova_business_hex_to_rgb( $hex ) {
	$hex = ltrim( $hex, '#' );
	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	return array(
		'r' => hexdec( substr( $hex, 0, 2 ) ),
		'g' => hexdec( substr( $hex, 2, 2 ) ),
		'b' => hexdec( substr( $hex, 4, 2 ) ),
	);
}

/**
 * Output custom color CSS variables via wp_add_inline_style.
 */
function nova_business_custom_colors_css() {
	$primary      = get_theme_mod( 'nova_business_color_primary', '#10b981' );
	$primary_dark = get_theme_mod( 'nova_business_color_primary_dark', '#059669' );
	$secondary    = get_theme_mod( 'nova_business_color_secondary', '#14b8a6' );
	$accent       = get_theme_mod( 'nova_business_color_accent', '#06b6d4' );
	$dark         = get_theme_mod( 'nova_business_color_dark', '#0f0f23' );
	$darker       = get_theme_mod( 'nova_business_color_darker', '#080815' );
	$light        = get_theme_mod( 'nova_business_color_light', '#f8fafc' );
	$gray         = get_theme_mod( 'nova_business_color_gray', '#94a3b8' );
	$star         = get_theme_mod( 'nova_business_color_star', '#fbbf24' );

	// Convert colors to RGB for rgba() usage.
	$primary_rgb      = nova_business_hex_to_rgb( $primary );
	$primary_dark_rgb = nova_business_hex_to_rgb( $primary_dark );
	$secondary_rgb    = nova_business_hex_to_rgb( $secondary );
	$accent_rgb       = nova_business_hex_to_rgb( $accent );
	$dark_rgb         = nova_business_hex_to_rgb( $dark );
	$darker_rgb       = nova_business_hex_to_rgb( $darker );

	$css = ':root {' .
		'--primary: ' . esc_attr( $primary ) . ';' .
		'--primary-dark: ' . esc_attr( $primary_dark ) . ';' .
		'--secondary: ' . esc_attr( $secondary ) . ';' .
		'--accent: ' . esc_attr( $accent ) . ';' .
		'--dark: ' . esc_attr( $dark ) . ';' .
		'--darker: ' . esc_attr( $darker ) . ';' .
		'--light: ' . esc_attr( $light ) . ';' .
		'--gray: ' . esc_attr( $gray ) . ';' .
		'--star: ' . esc_attr( $star ) . ';' .
		'--primary-rgb: ' . esc_attr( $primary_rgb['r'] . ', ' . $primary_rgb['g'] . ', ' . $primary_rgb['b'] ) . ';' .
		'--primary-dark-rgb: ' . esc_attr( $primary_dark_rgb['r'] . ', ' . $primary_dark_rgb['g'] . ', ' . $primary_dark_rgb['b'] ) . ';' .
		'--secondary-rgb: ' . esc_attr( $secondary_rgb['r'] . ', ' . $secondary_rgb['g'] . ', ' . $secondary_rgb['b'] ) . ';' .
		'--accent-rgb: ' . esc_attr( $accent_rgb['r'] . ', ' . $accent_rgb['g'] . ', ' . $accent_rgb['b'] ) . ';' .
		'--dark-rgb: ' . esc_attr( $dark_rgb['r'] . ', ' . $dark_rgb['g'] . ', ' . $dark_rgb['b'] ) . ';' .
		'--darker-rgb: ' . esc_attr( $darker_rgb['r'] . ', ' . $darker_rgb['g'] . ', ' . $darker_rgb['b'] ) . ';' .
	'}';

	wp_add_inline_style( 'nova-business-style', $css );
}
add_action( 'wp_enqueue_scripts', 'nova_business_custom_colors_css', 20 );

/**
 * Sanitize font family selection
 */
function nova_business_sanitize_font_family( $input ) {
	$valid = array( 'system', 'sans', 'serif', 'mono', 'rounded' );
	if ( in_array( $input, $valid, true ) ) {
		return $input;
	}
	return 'system';
}

/**
 * Output typography CSS via wp_add_inline_style.
 */
function nova_business_typography_css() {
	$font = get_theme_mod( 'nova_business_font_family', 'system' );

	$font_stacks = array(
		'system'  => '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif',
		'sans'    => '"Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
		'serif'   => 'Georgia, Cambria, "Times New Roman", Times, serif',
		'mono'    => 'SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace',
		'rounded' => 'system-ui, "Segoe UI", Roboto, Ubuntu, "Helvetica Neue", sans-serif',
	);

	if ( isset( $font_stacks[ $font ] ) && 'system' !== $font ) {
		$css = 'body, button, input, select, textarea { font-family: ' . $font_stacks[ $font ] . '; }';
		wp_add_inline_style( 'nova-business-style', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'nova_business_typography_css', 21 );
