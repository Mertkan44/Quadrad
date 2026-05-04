<?php
/**
 * Template Part: Menu Categories
 *
 * @package Dakingo_Flavor
 */

$categories = array();

// Try WooCommerce product categories first
if ( class_exists( 'WooCommerce' ) ) {
	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'number'     => 8,
	) );
	if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
		foreach ( $terms as $term ) {
			$categories[] = array(
				'name' => $term->name,
				'url'  => get_term_link( $term ),
			);
		}
	}
}

// Fallback placeholder categories
if ( empty( $categories ) ) {
	$categories = array(
		array( 'name' => __( 'Classic', 'dakingo-flavor' ), 'url' => '#' ),
		array( 'name' => __( 'Classic', 'dakingo-flavor' ), 'url' => '#' ),
		array( 'name' => __( 'Gourmet', 'dakingo-flavor' ), 'url' => '#' ),
		array( 'name' => __( 'Designer', 'dakingo-flavor' ), 'url' => '#' ),
		array( 'name' => __( 'Desserts', 'dakingo-flavor' ), 'url' => '#' ),
		array( 'name' => __( 'Cookies', 'dakingo-flavor' ), 'url' => '#' ),
	);
}

$gradients = array(
	'linear-gradient(135deg, #fff0f0, #ffd6d6)',
	'linear-gradient(135deg, #fff5e6, #ffe0cc)',
	'linear-gradient(135deg, #fef3e2, #e8d6b8)',
	'linear-gradient(135deg, #f5fff5, #d6f5d6)',
	'linear-gradient(135deg, #fff0f0, #ffc4c4)',
	'linear-gradient(135deg, #f5f0ff, #e0d6f5)',
);
?>

<section class="categories-section" data-animate>
	<div class="container">
		<div class="section-header">
			<h2><?php esc_html_e( 'Menu: What will you wish for?', 'dakingo-flavor' ); ?></h2>
		</div>
		<div class="categories-scroll">
			<?php foreach ( $categories as $i => $cat ) :
				$gradient = $gradients[ $i % count( $gradients ) ];
			?>
				<a href="<?php echo esc_url( $cat['url'] ); ?>" class="category-pill<?php echo 0 === $i ? ' active' : ''; ?>">
					<div class="category-pill__image">
						<div class="category-pill__image-placeholder" style="background: <?php echo esc_attr( $gradient ); ?>;"></div>
					</div>
					<span class="category-pill__label"><?php echo esc_html( $cat['name'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
