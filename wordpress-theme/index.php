<?php
/**
 * Main Index Template
 *
 * @package Dakingo_Flavor
 */

get_header();
?>

<div class="container section-padding">
	<?php if ( have_posts() ) : ?>

		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="page-header">
				<h1 class="page-title"><?php single_post_title(); ?></h1>
			</header>
		<?php endif; ?>

		<div class="posts-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
					<div class="post-card__image">
						<?php dakingo_post_thumbnail(); ?>
					</div>
					<div class="post-card__content">
						<h2 class="post-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="post-card__meta">
							<?php dakingo_posted_on(); ?>
							<?php dakingo_posted_by(); ?>
						</div>
						<div class="post-card__excerpt">
							<?php the_excerpt(); ?>
						</div>
						<a href="<?php the_permalink(); ?>" class="btn btn--outline btn--sm">
							<?php esc_html_e( 'Read More', 'dakingo-flavor' ); ?>
						</a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<div class="pagination-wrap">
			<?php
			the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => '&larr;',
				'next_text' => '&rarr;',
			) );
			?>
		</div>

	<?php else : ?>

		<div class="no-results">
			<h2><?php esc_html_e( 'Nothing Found', 'dakingo-flavor' ); ?></h2>
			<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for.', 'dakingo-flavor' ); ?></p>
			<?php get_search_form(); ?>
		</div>

	<?php endif; ?>
</div>

<?php
get_footer();
