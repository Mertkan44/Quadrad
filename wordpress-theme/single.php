<?php
/**
 * Single Post Template
 *
 * @package Dakingo_Flavor
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

	<!-- Post Hero -->
	<header class="single-hero">
		<div class="container">
			<?php
			$categories = get_the_category();
			if ( ! empty( $categories ) ) :
			?>
				<div class="post-categories">
					<?php foreach ( $categories as $cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="category-badge">
							<?php echo esc_html( $cat->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<h1><?php the_title(); ?></h1>

			<div class="single-meta">
				<?php dakingo_posted_on(); ?>
				<?php dakingo_posted_by(); ?>
			</div>
		</div>
	</header>

	<!-- Post Content -->
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<div class="entry-content prose">
			<?php the_content(); ?>
		</div>

		<?php
		wp_link_pages( array(
			'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'dakingo-flavor' ),
			'after'  => '</div>',
		) );
		?>

		<!-- Post Tags -->
		<?php
		$tags = get_the_tags();
		if ( $tags ) :
		?>
			<div class="entry-content" style="max-width:720px;margin:0 auto 40px;padding:0 20px;">
				<div class="post-tags" style="display:flex;flex-wrap:wrap;gap:8px;">
					<?php foreach ( $tags as $tag ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="btn btn--outline btn--sm">
							<?php echo esc_html( $tag->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</article>

	<!-- Post Navigation -->
	<nav class="post-navigation">
		<?php
		$prev = get_previous_post();
		$next = get_next_post();
		?>
		<?php if ( $prev ) : ?>
			<a href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
				<span>&larr;</span>
				<span><?php echo esc_html( get_the_title( $prev ) ); ?></span>
			</a>
		<?php else : ?>
			<span></span>
		<?php endif; ?>
		<?php if ( $next ) : ?>
			<a href="<?php echo esc_url( get_permalink( $next ) ); ?>">
				<span><?php echo esc_html( get_the_title( $next ) ); ?></span>
				<span>&rarr;</span>
			</a>
		<?php endif; ?>
	</nav>

	<!-- Related Posts -->
	<?php
	$current_cats = wp_get_post_categories( get_the_ID() );
	if ( ! empty( $current_cats ) ) :
		$related = new WP_Query( array(
			'category__in'   => $current_cats,
			'post__not_in'   => array( get_the_ID() ),
			'posts_per_page' => 3,
			'orderby'        => 'rand',
		) );

		if ( $related->have_posts() ) :
	?>
		<section class="related-posts">
			<div class="container">
				<h2><?php esc_html_e( 'Related Posts', 'dakingo-flavor' ); ?></h2>
				<div class="related-grid">
					<?php while ( $related->have_posts() ) : $related->the_post(); ?>
						<article class="post-card">
							<div class="post-card__image">
								<?php dakingo_post_thumbnail(); ?>
							</div>
							<div class="post-card__content">
								<h3 class="post-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<div class="post-card__meta">
									<?php dakingo_posted_on(); ?>
								</div>
								<a href="<?php the_permalink(); ?>" class="btn btn--outline btn--sm">
									<?php esc_html_e( 'Read More', 'dakingo-flavor' ); ?>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			</div>
		</section>
	<?php
		endif;
		wp_reset_postdata();
	endif;
	?>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container section-padding">
			<?php comments_template(); ?>
		</div>
	<?php endif; ?>

<?php endwhile; ?>

<?php
get_footer();
