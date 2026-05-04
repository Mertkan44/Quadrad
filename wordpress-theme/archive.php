<?php
/**
 * Archive Template
 *
 * @package Dakingo_Flavor
 */

get_header();
?>

<header class="page-header">
	<div class="container">
		<?php the_archive_title( '<h1>', '</h1>' ); ?>
		<?php the_archive_description( '<p class="archive-description">', '</p>' ); ?>
	</div>
</header>

<div class="container section-padding">
	<?php if ( have_posts() ) : ?>

		<div class="posts-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?> data-animate>
					<div class="post-card__image">
						<?php dakingo_post_thumbnail(); ?>
						<?php
						$cats = get_the_category();
						if ( ! empty( $cats ) ) :
						?>
							<span class="product-card__badge"><?php echo esc_html( $cats[0]->name ); ?></span>
						<?php endif; ?>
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
			<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Try a different search.', 'dakingo-flavor' ); ?></p>
			<?php get_search_form(); ?>
		</div>

	<?php endif; ?>
</div>

<?php
get_footer();
