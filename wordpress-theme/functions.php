<?php
/**
 * Dakingo Flavor Theme Functions
 *
 * @package Dakingo_Flavor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DAKINGO_VERSION', '1.0.0' );
define( 'DAKINGO_DIR', get_template_directory() );
define( 'DAKINGO_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function dakingo_setup() {
	load_theme_textdomain( 'dakingo-flavor', DAKINGO_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_image_size( 'dakingo-hero', 1920, 800, true );
	add_image_size( 'dakingo-product-card', 400, 400, true );
	add_image_size( 'dakingo-instagram', 300, 300, true );

	register_nav_menus( array(
		'primary'      => esc_html__( 'Primary Menu', 'dakingo-flavor' ),
		'footer-quick' => esc_html__( 'Footer Quick Links', 'dakingo-flavor' ),
		'footer-info'  => esc_html__( 'Footer Info Links', 'dakingo-flavor' ),
	) );
}
add_action( 'after_setup_theme', 'dakingo_setup' );

/**
 * Register Widget Areas
 */
function dakingo_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 1', 'dakingo-flavor' ),
		'id'            => 'footer-col-1',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 2', 'dakingo-flavor' ),
		'id'            => 'footer-col-2',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 3', 'dakingo-flavor' ),
		'id'            => 'footer-col-3',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Shop Sidebar', 'dakingo-flavor' ),
		'id'            => 'sidebar-shop',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'dakingo_widgets_init' );

/**
 * Enqueue Scripts & Styles
 */
function dakingo_scripts() {
	// Google Fonts
	wp_enqueue_style(
		'dakingo-google-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap',
		array(),
		null
	);

	// Main stylesheet
	wp_enqueue_style(
		'dakingo-main',
		DAKINGO_URI . '/assets/css/main.css',
		array( 'dakingo-google-fonts' ),
		filemtime( DAKINGO_DIR . '/assets/css/main.css' )
	);

	// Theme stylesheet (for WP recognition)
	wp_enqueue_style(
		'dakingo-style',
		get_stylesheet_uri(),
		array( 'dakingo-main' ),
		DAKINGO_VERSION
	);

	// Main JS
	wp_enqueue_script(
		'dakingo-main',
		DAKINGO_URI . '/assets/js/main.js',
		array(),
		filemtime( DAKINGO_DIR . '/assets/js/main.js' ),
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'dakingo_scripts' );

/**
 * Google Fonts Preconnect
 */
function dakingo_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
			'crossorigin',
		);
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'dakingo_resource_hints', 10, 2 );

/**
 * Include Customizer
 */
require DAKINGO_DIR . '/inc/customizer.php';

/**
 * Utility: Posted On
 */
function dakingo_posted_on() {
	$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	echo '<span class="posted-on">' . $time_string . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Utility: Posted By
 */
function dakingo_posted_by() {
	printf(
		'<span class="byline"><span class="author vcard"><a class="url fn n" href="%1$s">%2$s</a></span></span>',
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}

/**
 * Utility: Post Thumbnail or Placeholder
 */
function dakingo_post_thumbnail( $size = 'dakingo-product-card' ) {
	if ( has_post_thumbnail() ) {
		the_post_thumbnail( $size, array( 'class' => 'card-thumbnail' ) );
	} else {
		$placeholders = array(
			'linear-gradient(135deg, #fff0f0, #ffd6d6)',
			'linear-gradient(135deg, #fff5e6, #ffe0cc)',
			'linear-gradient(135deg, #fef3e2, #e8d6b8)',
			'linear-gradient(135deg, #f5fff5, #d6f5d6)',
		);
		$index = get_the_ID() % count( $placeholders );
		echo '<div class="card-thumbnail-placeholder" style="background: ' . esc_attr( $placeholders[ $index ] ) . ';"></div>';
	}
}

/**
 * WooCommerce cart count (AJAX fragment)
 */
if ( class_exists( 'WooCommerce' ) ) {
	function dakingo_cart_count_fragment( $fragments ) {
		ob_start();
		?>
		<span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
		<?php
		$fragments['.cart-count'] = ob_get_clean();
		return $fragments;
	}
	add_filter( 'woocommerce_add_to_cart_fragments', 'dakingo_cart_count_fragment' );
}
