<?php
/**
 * Template Part: Instagram Feed
 *
 * @package Dakingo_Flavor
 */

$instagram_handle = get_theme_mod( 'dakingo_instagram_handle', '@dakingo' );
$facebook_url     = get_theme_mod( 'dakingo_facebook_url', '#' );
$instagram_url    = get_theme_mod( 'dakingo_instagram_url', '#' );

$gradients = array(
	'linear-gradient(135deg, #3d2114, #6b3a2a)',
	'linear-gradient(135deg, #4a2c17, #7d4e33)',
	'linear-gradient(135deg, #2d1a0e, #5a3420)',
	'linear-gradient(135deg, #4a3728, #7d5e4a)',
	'linear-gradient(135deg, #3d2114, #8b5e3c)',
);
?>

<section class="instagram-section" data-animate>
	<div class="container">
		<div class="instagram-header">
			<h2><?php esc_html_e( "What's In Your Heart?", 'dakingo-flavor' ); ?></h2>
			<div class="instagram-social">
				<?php if ( $facebook_url ) : ?>
					<a href="<?php echo esc_url( $facebook_url ); ?>" aria-label="<?php esc_attr_e( 'Facebook', 'dakingo-flavor' ); ?>" target="_blank" rel="noopener noreferrer">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
					</a>
				<?php endif; ?>
				<?php if ( $instagram_url ) : ?>
					<a href="<?php echo esc_url( $instagram_url ); ?>" aria-label="<?php esc_attr_e( 'Instagram', 'dakingo-flavor' ); ?>" target="_blank" rel="noopener noreferrer">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="instagram-grid">
			<?php for ( $i = 0; $i < 5; $i++ ) :
				$gradient = $gradients[ $i % count( $gradients ) ];
			?>
				<div class="instagram-item">
					<div class="instagram-item__placeholder" style="background: <?php echo esc_attr( $gradient ); ?>;"></div>
					<div class="instagram-item__icon">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>
