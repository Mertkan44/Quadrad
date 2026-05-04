<?php
/**
 * Generic Page Template
 *
 * @package Dakingo_Flavor
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

	<header class="page-header">
		<div class="container">
			<h1><?php the_title(); ?></h1>
		</div>
	</header>

	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div class="container section-padding">
			<div class="entry-content prose">
				<?php the_content(); ?>
			</div>

			<?php
			wp_link_pages( array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'dakingo-flavor' ),
				'after'  => '</div>',
			) );
			?>

			<?php if ( comments_open() || get_comments_number() ) : ?>
				<?php comments_template(); ?>
			<?php endif; ?>
		</div>
	</article>

<?php endwhile; ?>

<?php
get_footer();
