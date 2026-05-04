<?php
/**
 * 404 Page Template
 *
 * @package Dakingo_Flavor
 */

get_header();
?>

<div class="error-404">
	<span class="error-404__number">404</span>
	<h1><?php esc_html_e( 'Page Not Found', 'dakingo-flavor' ); ?></h1>
	<p><?php esc_html_e( 'Sorry, the page you are looking for doesn&rsquo;t exist or has been moved.', 'dakingo-flavor' ); ?></p>

	<?php get_search_form(); ?>

	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
		<?php esc_html_e( 'Back to Homepage', 'dakingo-flavor' ); ?>
	</a>
</div>

<?php
get_footer();
