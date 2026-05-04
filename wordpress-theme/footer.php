<?php
/**
 * Theme Footer
 *
 * @package Dakingo_Flavor
 */
?>
</main><!-- #primary -->

<footer id="colophon" class="site-footer">
	<div class="footer-main">
		<div class="container">
			<div class="footer-grid">
				<!-- Column 1: Branding -->
				<div class="footer-col footer-branding">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo" rel="home">
						<span class="footer-site-name"><?php bloginfo( 'name' ); ?></span>
					</a>
					<p class="footer-description">
						<?php
						$footer_desc = get_theme_mod( 'dakingo_footer_description', __( 'Sign up to our newsletter email ats and thy panawelor and ermrn.', 'dakingo-flavor' ) );
						echo esc_html( $footer_desc );
						?>
					</p>
					<form class="newsletter-form" action="#" method="post">
						<input type="email" name="email" placeholder="<?php esc_attr_e( 'Enter email address', 'dakingo-flavor' ); ?>" required>
						<button type="submit" class="newsletter-btn">
							<?php esc_html_e( 'Sign Up', 'dakingo-flavor' ); ?>
						</button>
					</form>
				</div>

				<!-- Column 2: Newsletter / Quick Links -->
				<div class="footer-col">
					<h4 class="footer-heading"><?php esc_html_e( 'Newsletter', 'dakingo-flavor' ); ?></h4>
					<?php if ( has_nav_menu( 'footer-quick' ) ) : ?>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer-quick',
							'menu_class'     => 'footer-links',
							'container'      => false,
							'depth'          => 1,
						) );
						?>
					<?php else : ?>
						<ul class="footer-links">
							<li><a href="#"><?php esc_html_e( 'About Us', 'dakingo-flavor' ); ?></a></li>
							<li><a href="#"><?php esc_html_e( 'Career', 'dakingo-flavor' ); ?></a></li>
							<li><a href="#"><?php esc_html_e( 'Instagram', 'dakingo-flavor' ); ?></a></li>
							<li><a href="#"><?php esc_html_e( 'Privacy Policy', 'dakingo-flavor' ); ?></a></li>
						</ul>
					<?php endif; ?>
				</div>

				<!-- Column 3: Categories -->
				<div class="footer-col">
					<h4 class="footer-heading"><?php esc_html_e( 'Categories', 'dakingo-flavor' ); ?></h4>
					<?php if ( has_nav_menu( 'footer-info' ) ) : ?>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'footer-info',
							'menu_class'     => 'footer-links',
							'container'      => false,
							'depth'          => 1,
						) );
						?>
					<?php else : ?>
						<ul class="footer-links">
							<li><a href="#"><?php esc_html_e( 'About', 'dakingo-flavor' ); ?></a></li>
							<li><a href="#"><?php esc_html_e( 'Cookies', 'dakingo-flavor' ); ?></a></li>
							<li><a href="#"><?php esc_html_e( 'Blog', 'dakingo-flavor' ); ?></a></li>
							<li><a href="#"><?php esc_html_e( 'Results', 'dakingo-flavor' ); ?></a></li>
						</ul>
					<?php endif; ?>
				</div>

				<!-- Column 4: Links -->
				<div class="footer-col">
					<h4 class="footer-heading"><?php esc_html_e( 'Links', 'dakingo-flavor' ); ?></h4>
					<ul class="footer-links">
						<li><a href="#"><?php esc_html_e( 'Contact Us', 'dakingo-flavor' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Terms & Conditions', 'dakingo-flavor' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Site Map', 'dakingo-flavor' ); ?></a></li>
						<li><a href="#"><?php esc_html_e( 'Cookie Policy', 'dakingo-flavor' ); ?></a></li>
					</ul>
				</div>
			</div>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container">
			<p>
				<?php
				$copyright = get_theme_mod( 'dakingo_copyright_text', '' );
				if ( $copyright ) {
					echo esc_html( $copyright );
				} else {
					printf(
						/* translators: %1$s: year, %2$s: site name */
						esc_html__( 'Copyright, %1$s. %2$s, Itrond', 'dakingo-flavor' ),
						esc_html( date_i18n( 'Y' ) ),
						esc_html( get_bloginfo( 'name' ) )
					);
				}
				?>
			</p>
			<p class="footer-domain">
				<?php echo esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ); ?>
			</p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
