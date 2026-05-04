<?php
/**
 * Theme Header
 *
 * @package Dakingo_Flavor
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'dakingo-flavor' ); ?>
</a>

<header id="masthead" class="site-header">
	<div class="header-inner">
		<!-- Logo -->
		<div class="site-branding">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-title-link" rel="home">
					<span class="site-title"><?php bloginfo( 'name' ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<!-- Primary Navigation -->
		<nav class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'dakingo-flavor' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_class'     => 'nav-menu',
				'container'      => false,
				'fallback_cb'    => function() {
					echo '<ul class="nav-menu">';
					echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'dakingo-flavor' ) . '</a></li>';
					echo '<li><a href="#">' . esc_html__( 'Menu', 'dakingo-flavor' ) . '</a></li>';
					echo '<li><a href="#">' . esc_html__( 'About', 'dakingo-flavor' ) . '</a></li>';
					echo '<li><a href="#">' . esc_html__( 'Contact', 'dakingo-flavor' ) . '</a></li>';
					echo '</ul>';
				},
			) );
			?>
		</nav>

		<!-- Header Actions -->
		<div class="header-actions">
			<!-- Search Toggle -->
			<button class="header-icon-btn search-toggle" aria-label="<?php esc_attr_e( 'Search', 'dakingo-flavor' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<circle cx="11" cy="11" r="8"></circle>
					<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
				</svg>
			</button>

			<!-- Wishlist -->
			<a href="#" class="header-icon-btn wishlist-btn" aria-label="<?php esc_attr_e( 'Wishlist', 'dakingo-flavor' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
				</svg>
			</a>

			<!-- Cart -->
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="header-icon-btn cart-btn" aria-label="<?php esc_attr_e( 'Cart', 'dakingo-flavor' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="9" cy="21" r="1"></circle>
						<circle cx="20" cy="21" r="1"></circle>
						<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
					</svg>
					<span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
				</a>
			<?php else : ?>
				<a href="#" class="header-icon-btn cart-btn" aria-label="<?php esc_attr_e( 'Cart', 'dakingo-flavor' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="9" cy="21" r="1"></circle>
						<circle cx="20" cy="21" r="1"></circle>
						<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
					</svg>
					<span class="cart-count">0</span>
				</a>
			<?php endif; ?>

			<!-- Mobile Menu Toggle -->
			<button class="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Open Menu', 'dakingo-flavor' ); ?>" aria-expanded="false" aria-controls="mobile-menu-overlay">
				<span class="hamburger-line"></span>
				<span class="hamburger-line"></span>
				<span class="hamburger-line"></span>
			</button>
		</div>
	</div>

	<!-- Search Overlay -->
	<div class="search-overlay" aria-hidden="true">
		<div class="container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<!-- Mobile Menu Overlay -->
<div id="mobile-menu-overlay" class="mobile-menu-overlay" aria-hidden="true">
	<div class="mobile-menu-inner">
		<button class="mobile-menu-close" aria-label="<?php esc_attr_e( 'Close Menu', 'dakingo-flavor' ); ?>">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
		</button>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'menu_class'     => 'mobile-nav-menu',
			'container'      => false,
			'fallback_cb'    => function() {
				echo '<ul class="mobile-nav-menu">';
				echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'dakingo-flavor' ) . '</a></li>';
				echo '<li><a href="#">' . esc_html__( 'Menu', 'dakingo-flavor' ) . '</a></li>';
				echo '<li><a href="#">' . esc_html__( 'About', 'dakingo-flavor' ) . '</a></li>';
				echo '<li><a href="#">' . esc_html__( 'Contact', 'dakingo-flavor' ) . '</a></li>';
				echo '</ul>';
			},
		) );
		?>
	</div>
</div>

<main id="primary" class="site-main">
