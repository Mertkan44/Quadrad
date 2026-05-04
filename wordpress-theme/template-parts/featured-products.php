<?php
/**
 * Template Part: Featured Products / Bestsellers
 *
 * @package Dakingo_Flavor
 */

$products     = array();
$has_woo      = class_exists( 'WooCommerce' );
$product_loop = null;

if ( $has_woo ) {
	$product_loop = new WP_Query( array(
		'post_type'      => 'product',
		'posts_per_page' => 5,
		'meta_key'       => 'total_sales',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
	) );
}

// Placeholder product data
$placeholders = array(
	array(
		'name'     => __( 'Chocolate Truffle', 'dakingo-flavor' ),
		'price'    => '₹195',
		'old'      => '₹400',
		'rating'   => 4.9,
		'gradient' => 'linear-gradient(135deg, #3d2114, #6b3a2a)',
	),
	array(
		'name'     => __( 'Choco Chip', 'dakingo-flavor' ),
		'price'    => '₹250',
		'old'      => '₹600',
		'rating'   => 4.9,
		'gradient' => 'linear-gradient(135deg, #4a2c17, #7d4e33)',
	),
	array(
		'name'     => __( 'Tropical Fruit', 'dakingo-flavor' ),
		'price'    => '₹260',
		'old'      => '₹600',
		'rating'   => 4.5,
		'gradient' => 'linear-gradient(135deg, #fff5e6, #ffe0b2)',
	),
	array(
		'name'     => __( 'Butterscotch', 'dakingo-flavor' ),
		'price'    => '₹250',
		'old'      => '₹950',
		'rating'   => 4.8,
		'gradient' => 'linear-gradient(135deg, #f5e6d0, #e8d0a8)',
	),
	array(
		'name'     => __( 'Pineapple', 'dakingo-flavor' ),
		'price'    => '$200',
		'old'      => '$300',
		'rating'   => 4.9,
		'gradient' => 'linear-gradient(135deg, #fff9e6, #ffe8a0)',
	),
);

/**
 * Helper: Render star rating SVGs
 */
function dakingo_render_stars( $rating ) {
	$full  = floor( $rating );
	$empty = 5 - $full;
	$svg_full  = '<svg viewBox="0 0 24 24" class="star-filled"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
	$svg_empty = '<svg viewBox="0 0 24 24" class="star-empty"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';

	echo '<div class="star-rating">';
	for ( $i = 0; $i < $full; $i++ ) {
		echo $svg_full; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	for ( $i = 0; $i < $empty; $i++ ) {
		echo $svg_empty; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';
}
?>

<section class="products-section" data-animate>
	<div class="container">
		<div class="section-header">
			<h2><?php esc_html_e( 'India Loves: Bestsellers from across the country', 'dakingo-flavor' ); ?></h2>
			<a href="<?php echo $has_woo ? esc_url( wc_get_page_permalink( 'shop' ) ) : '#'; ?>" class="view-all-link">
				<?php esc_html_e( 'View All', 'dakingo-flavor' ); ?>
			</a>
		</div>

		<div class="products-grid">
			<?php if ( $has_woo && $product_loop && $product_loop->have_posts() ) : ?>
				<?php while ( $product_loop->have_posts() ) : $product_loop->the_post(); ?>
					<?php
					global $product;
					?>
					<div class="product-card" data-animate>
						<div class="product-card__image">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'dakingo-product-card' ); ?>
							<?php else : ?>
								<div class="product-card__image-placeholder" style="background: linear-gradient(135deg, #fff0f0, #ffd6d6);"></div>
							<?php endif; ?>
							<button class="product-card__wishlist" aria-label="<?php esc_attr_e( 'Add to wishlist', 'dakingo-flavor' ); ?>">
								<svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
							</button>
						</div>
						<div class="product-card__content">
							<h3 class="product-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<div class="product-card__rating">
								<?php
								$avg = $product->get_average_rating();
								dakingo_render_stars( $avg ? $avg : 4 );
								?>
								<span class="rating-score"><?php echo esc_html( $avg ? $avg : '4.0' ); ?></span>
							</div>
							<div class="product-card__price">
								<span class="price--current"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
							</div>
							<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" class="product-card__cart-btn" aria-label="<?php esc_attr_e( 'Add to cart', 'dakingo-flavor' ); ?>">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<circle cx="9" cy="21" r="1"></circle>
									<circle cx="20" cy="21" r="1"></circle>
									<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
								</svg>
							</a>
						</div>
					</div>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>

			<?php else : ?>
				<!-- Placeholder Products -->
				<?php foreach ( $placeholders as $i => $item ) : ?>
					<div class="product-card" data-animate>
						<div class="product-card__image">
							<div class="product-card__image-placeholder" style="background: <?php echo esc_attr( $item['gradient'] ); ?>;"></div>
							<button class="product-card__wishlist" aria-label="<?php esc_attr_e( 'Add to wishlist', 'dakingo-flavor' ); ?>">
								<svg viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
							</button>
						</div>
						<div class="product-card__content">
							<h3 class="product-card__title">
								<a href="#"><?php echo esc_html( $item['name'] ); ?></a>
							</h3>
							<div class="product-card__rating">
								<?php dakingo_render_stars( $item['rating'] ); ?>
								<span class="rating-score"><?php echo esc_html( $item['rating'] ); ?></span>
							</div>
							<div class="product-card__price">
								<span class="price--current"><?php echo esc_html( $item['price'] ); ?></span>
								<span class="price--old"><?php echo esc_html( $item['old'] ); ?></span>
							</div>
							<button class="product-card__cart-btn" aria-label="<?php esc_attr_e( 'Add to cart', 'dakingo-flavor' ); ?>">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
									<circle cx="9" cy="21" r="1"></circle>
									<circle cx="20" cy="21" r="1"></circle>
									<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
								</svg>
							</button>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
