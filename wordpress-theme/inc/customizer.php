<?php
/**
 * Theme Customizer Settings
 *
 * @package Dakingo_Flavor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer Settings
 */
function dakingo_customize_register( $wp_customize ) {

	/* -------------------------------------------------------------------------
	 * Section: Colors
	 * ---------------------------------------------------------------------- */
	$wp_customize->add_section( 'dakingo_colors', array(
		'title'    => esc_html__( 'Theme Colors', 'dakingo-flavor' ),
		'priority' => 30,
	) );

	// Primary Color
	$wp_customize->add_setting( 'dakingo_primary_color', array(
		'default'           => '#E8192C',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'dakingo_primary_color', array(
		'label'   => esc_html__( 'Primary Color', 'dakingo-flavor' ),
		'section' => 'dakingo_colors',
	) ) );

	// Primary Light Color
	$wp_customize->add_setting( 'dakingo_primary_light_color', array(
		'default'           => '#fff0f0',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'dakingo_primary_light_color', array(
		'label'   => esc_html__( 'Primary Light Color', 'dakingo-flavor' ),
		'section' => 'dakingo_colors',
	) ) );

	/* -------------------------------------------------------------------------
	 * Section: Hero
	 * ---------------------------------------------------------------------- */
	$wp_customize->add_section( 'dakingo_hero', array(
		'title'    => esc_html__( 'Hero Section', 'dakingo-flavor' ),
		'priority' => 40,
	) );

	// Subtitle
	$wp_customize->add_setting( 'dakingo_hero_subtitle', array(
		'default'           => 'Welcome to Our Bakery',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'dakingo_hero_subtitle', array(
		'label'   => esc_html__( 'Hero Subtitle', 'dakingo-flavor' ),
		'section' => 'dakingo_hero',
		'type'    => 'text',
	) );

	// Title
	$wp_customize->add_setting( 'dakingo_hero_title', array(
		'default'           => "Dakingo's Ultimate Chocolate Dream!",
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'dakingo_hero_title', array(
		'label'   => esc_html__( 'Hero Title', 'dakingo-flavor' ),
		'section' => 'dakingo_hero',
		'type'    => 'text',
	) );

	// Description
	$wp_customize->add_setting( 'dakingo_hero_description', array(
		'default'           => 'Indulge in pure cocoa bliss!',
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'dakingo_hero_description', array(
		'label'   => esc_html__( 'Hero Description', 'dakingo-flavor' ),
		'section' => 'dakingo_hero',
		'type'    => 'textarea',
	) );

	// CTA Button Text
	$wp_customize->add_setting( 'dakingo_hero_cta_text', array(
		'default'           => 'Shop Now',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'dakingo_hero_cta_text', array(
		'label'   => esc_html__( 'CTA Button Text', 'dakingo-flavor' ),
		'section' => 'dakingo_hero',
		'type'    => 'text',
	) );

	// CTA Button URL
	$wp_customize->add_setting( 'dakingo_hero_cta_url', array(
		'default'           => '#',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'dakingo_hero_cta_url', array(
		'label'   => esc_html__( 'CTA Button URL', 'dakingo-flavor' ),
		'section' => 'dakingo_hero',
		'type'    => 'url',
	) );

	/* -------------------------------------------------------------------------
	 * Section: Footer
	 * ---------------------------------------------------------------------- */
	$wp_customize->add_section( 'dakingo_footer', array(
		'title'    => esc_html__( 'Footer Settings', 'dakingo-flavor' ),
		'priority' => 50,
	) );

	// Footer Description
	$wp_customize->add_setting( 'dakingo_footer_description', array(
		'default'           => 'Sign up to our newsletter email ats and thy panawelor and ermrn.',
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'dakingo_footer_description', array(
		'label'   => esc_html__( 'Footer Description', 'dakingo-flavor' ),
		'section' => 'dakingo_footer',
		'type'    => 'textarea',
	) );

	// Copyright Text
	$wp_customize->add_setting( 'dakingo_copyright_text', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'dakingo_copyright_text', array(
		'label'       => esc_html__( 'Copyright Text', 'dakingo-flavor' ),
		'description' => esc_html__( 'Leave empty for default.', 'dakingo-flavor' ),
		'section'     => 'dakingo_footer',
		'type'        => 'text',
	) );

	// Social URLs
	$socials = array(
		'facebook'  => __( 'Facebook URL', 'dakingo-flavor' ),
		'instagram' => __( 'Instagram URL', 'dakingo-flavor' ),
		'twitter'   => __( 'Twitter / X URL', 'dakingo-flavor' ),
		'youtube'   => __( 'YouTube URL', 'dakingo-flavor' ),
	);

	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting( 'dakingo_' . $key . '_url', array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		) );
		$wp_customize->add_control( 'dakingo_' . $key . '_url', array(
			'label'   => $label,
			'section' => 'dakingo_footer',
			'type'    => 'url',
		) );
	}

	// Instagram Handle
	$wp_customize->add_setting( 'dakingo_instagram_handle', array(
		'default'           => '@dakingo',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'dakingo_instagram_handle', array(
		'label'   => esc_html__( 'Instagram Handle', 'dakingo-flavor' ),
		'section' => 'dakingo_footer',
		'type'    => 'text',
	) );
}
add_action( 'customize_register', 'dakingo_customize_register' );

/**
 * Output Dynamic CSS from Customizer
 */
function dakingo_customizer_css() {
	$primary       = get_theme_mod( 'dakingo_primary_color', '#E8192C' );
	$primary_light = get_theme_mod( 'dakingo_primary_light_color', '#fff0f0' );

	// Only output if colors differ from defaults
	if ( '#E8192C' === $primary && '#fff0f0' === $primary_light ) {
		return;
	}

	// Convert hex to RGB
	$r = hexdec( substr( $primary, 1, 2 ) );
	$g = hexdec( substr( $primary, 3, 2 ) );
	$b = hexdec( substr( $primary, 5, 2 ) );

	// Darken primary by ~15%
	$dark_r = max( 0, $r - 36 );
	$dark_g = max( 0, $g - 10 );
	$dark_b = max( 0, $b - 10 );
	$primary_dark = sprintf( '#%02x%02x%02x', $dark_r, $dark_g, $dark_b );

	echo '<style id="dakingo-customizer-css">' . "\n";
	echo ':root {' . "\n";
	echo '  --color-primary: ' . esc_attr( $primary ) . ';' . "\n";
	echo '  --color-primary-dark: ' . esc_attr( $primary_dark ) . ';' . "\n";
	echo '  --color-primary-light: ' . esc_attr( $primary_light ) . ';' . "\n";
	echo '  --color-primary-rgb: ' . esc_attr( "$r, $g, $b" ) . ';' . "\n";
	echo '}' . "\n";
	echo '</style>' . "\n";
}
add_action( 'wp_head', 'dakingo_customizer_css', 99 );
