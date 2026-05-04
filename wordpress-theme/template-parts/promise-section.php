<?php
/**
 * Template Part: Promise / Trust Section
 *
 * @package Dakingo_Flavor
 */

$promises = array(
	array(
		'icon'  => '<svg viewBox="0 0 64 64"><path d="M8 40l8-24h32l8 24"/><rect x="4" y="40" width="56" height="12" rx="3"/><path d="M20 40v-8a12 12 0 0 1 24 0v8"/><circle cx="32" cy="28" r="4"/></svg>',
		'title' => __( 'On-Time Delivery', 'dakingo-flavor' ),
		'desc'  => __( 'Always on time, always fresh', 'dakingo-flavor' ),
	),
	array(
		'icon'  => '<svg viewBox="0 0 64 64"><path d="M12 56V20l20-12 20 12v36"/><path d="M24 56V36h16v20"/><path d="M28 28h8"/><path d="M20 24v8"/><path d="M44 24v8"/></svg>',
		'title' => __( '500+ Designs', 'dakingo-flavor' ),
		'desc'  => __( 'Unique cakes for every occasion', 'dakingo-flavor' ),
	),
	array(
		'icon'  => '<svg viewBox="0 0 64 64"><circle cx="32" cy="32" r="24"/><path d="M32 16v16l12 8"/><circle cx="32" cy="32" r="4"/></svg>',
		'title' => __( '2 Cr+ Orders', 'dakingo-flavor' ),
		'desc'  => __( 'Trusted by millions', 'dakingo-flavor' ),
	),
	array(
		'icon'  => '<svg viewBox="0 0 64 64"><path d="M32 8c-8 0-16 8-16 20s16 28 16 28 16-16 16-28S40 8 32 8z"/><circle cx="32" cy="28" r="8"/></svg>',
		'title' => __( 'Baked Fresh', 'dakingo-flavor' ),
		'desc'  => __( '100% fresh ingredients', 'dakingo-flavor' ),
	),
);
?>

<section class="promise-section" data-animate>
	<div class="container">
		<div class="promise-inner">
			<h2><?php esc_html_e( 'Our Promise', 'dakingo-flavor' ); ?></h2>
			<div class="promise-grid">
				<?php foreach ( $promises as $promise ) : ?>
					<div class="promise-item" data-animate>
						<div class="promise-icon">
							<?php echo $promise['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<p class="promise-title"><?php echo esc_html( $promise['title'] ); ?></p>
						<p class="promise-desc"><?php echo esc_html( $promise['desc'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- CTA Banner -->
<section class="cta-section" data-animate>
	<div class="container">
		<div class="cta-banner">
			<div class="cta-ticket">
				<span class="cta-ticket__title"><?php esc_html_e( 'The Magical Ticket', 'dakingo-flavor' ); ?></span>
			</div>
			<div class="cta-content">
				<h2><?php esc_html_e( 'The Magical Ticket', 'dakingo-flavor' ); ?></h2>
				<p><?php esc_html_e( 'Indulge in pure cocoa bliss!', 'dakingo-flavor' ); ?></p>
				<a href="#" class="btn btn--primary">
					<?php esc_html_e( 'UNLOCK NOW', 'dakingo-flavor' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
