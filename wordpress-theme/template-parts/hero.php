<?php
/**
 * Template Part: Hero Section
 *
 * @package Dakingo_Flavor
 */

$subtitle    = get_theme_mod( 'dakingo_hero_subtitle', __( 'Welcome to Our Bakery', 'dakingo-flavor' ) );
$title       = get_theme_mod( 'dakingo_hero_title', __( "Dakingo's Ultimate Chocolate Dream!", 'dakingo-flavor' ) );
$description = get_theme_mod( 'dakingo_hero_description', __( 'Indulge in pure cocoa bliss!', 'dakingo-flavor' ) );
$cta_text    = get_theme_mod( 'dakingo_hero_cta_text', __( 'Shop Now', 'dakingo-flavor' ) );
$cta_url     = get_theme_mod( 'dakingo_hero_cta_url', '#' );
?>

<section class="hero-section" data-animate>
	<div class="container">
		<div class="hero-inner">
			<div class="hero-content">
				<?php if ( $subtitle ) : ?>
					<span class="hero-subtitle-badge"><?php echo esc_html( $subtitle ); ?></span>
				<?php endif; ?>

				<h1 class="hero-title"><?php echo esc_html( $title ); ?></h1>

				<?php if ( $description ) : ?>
					<p class="hero-description"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>

				<div class="hero-buttons">
					<?php if ( $cta_text ) : ?>
						<a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--white">
							<?php echo esc_html( $cta_text ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="hero-image">
				<div class="hero-image-placeholder">
					<!-- Placeholder for hero food image -->
				</div>
				<div class="hero-float hero-float--1"></div>
				<div class="hero-float hero-float--2"></div>
				<div class="hero-float hero-float--3"></div>
			</div>
		</div>
	</div>
</section>
