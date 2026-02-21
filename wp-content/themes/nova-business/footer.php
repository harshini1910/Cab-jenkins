<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Nova_Business
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="footer-container">
			<div class="footer-top">
				<div class="footer-brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
					<p><?php echo esc_html( get_theme_mod( 'nova_business_footer_tagline', __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt.', 'nova-business' ) ) ); ?></p>
					<?php
					$facebook_url  = get_theme_mod( 'nova_business_footer_facebook', '' );
					$twitter_url   = get_theme_mod( 'nova_business_footer_twitter', '' );
					$linkedin_url  = get_theme_mod( 'nova_business_footer_linkedin', '' );
					$instagram_url = get_theme_mod( 'nova_business_footer_instagram', '' );

					if ( $facebook_url || $twitter_url || $linkedin_url || $instagram_url ) :
					?>
					<div class="footer-social">
						<?php if ( $facebook_url ) : ?>
						<a href="<?php echo esc_url( $facebook_url ); ?>" aria-label="<?php esc_attr_e( 'Facebook', 'nova-business' ); ?>" target="_blank" rel="noopener">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
								<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
							</svg>
						</a>
						<?php endif; ?>
						<?php if ( $twitter_url ) : ?>
						<a href="<?php echo esc_url( $twitter_url ); ?>" aria-label="<?php esc_attr_e( 'Twitter', 'nova-business' ); ?>" target="_blank" rel="noopener">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
								<path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>
							</svg>
						</a>
						<?php endif; ?>
						<?php if ( $linkedin_url ) : ?>
						<a href="<?php echo esc_url( $linkedin_url ); ?>" aria-label="<?php esc_attr_e( 'LinkedIn', 'nova-business' ); ?>" target="_blank" rel="noopener">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
								<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
								<rect x="2" y="9" width="4" height="12"/>
								<circle cx="4" cy="4" r="2"/>
							</svg>
						</a>
						<?php endif; ?>
						<?php if ( $instagram_url ) : ?>
						<a href="<?php echo esc_url( $instagram_url ); ?>" aria-label="<?php esc_attr_e( 'Instagram', 'nova-business' ); ?>" target="_blank" rel="noopener">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
								<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
								<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" fill="var(--darker)"/>
							</svg>
						</a>
						<?php endif; ?>
					</div>
					<?php endif; ?>
				</div>
				<div class="footer-column">
					<h4><?php echo esc_html( get_theme_mod( 'nova_business_footer_col1_title', __( 'Services', 'nova-business' ) ) ); ?></h4>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'nova-business-footer-1',
							'menu_id'        => 'footer-menu-1',
							'fallback_cb'    => 'nova_business_footer_fallback_menu',
							'depth'          => 1,
						)
					);
					?>
				</div>
				<div class="footer-column">
					<h4><?php echo esc_html( get_theme_mod( 'nova_business_footer_col2_title', __( 'Company', 'nova-business' ) ) ); ?></h4>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'nova-business-footer-2',
							'menu_id'        => 'footer-menu-2',
							'fallback_cb'    => 'nova_business_footer_fallback_menu_2',
							'depth'          => 1,
						)
					);
					?>
				</div>
				<div class="footer-column">
					<h4><?php echo esc_html( get_theme_mod( 'nova_business_footer_col3_title', __( 'Resources', 'nova-business' ) ) ); ?></h4>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'nova-business-footer-3',
							'menu_id'        => 'footer-menu-3',
							'fallback_cb'    => 'nova_business_footer_fallback_menu_3',
							'depth'          => 1,
						)
					);
					?>
				</div>
			</div>
			<div class="footer-bottom">
				<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php echo esc_html( get_theme_mod( 'nova_business_footer_copyright_text', __( 'All rights reserved.', 'nova-business' ) ) ); ?></p>
				<?php
				$privacy_url = get_theme_mod( 'nova_business_footer_privacy_url', '' );
				$terms_url   = get_theme_mod( 'nova_business_footer_terms_url', '' );
				$cookie_url  = get_theme_mod( 'nova_business_footer_cookie_url', '' );

				if ( $privacy_url || $terms_url || $cookie_url ) :
				?>
				<div class="footer-legal">
					<?php if ( $privacy_url ) : ?>
					<a href="<?php echo esc_url( $privacy_url ); ?>"><?php esc_html_e( 'Privacy Policy', 'nova-business' ); ?></a>
					<?php endif; ?>
					<?php if ( $terms_url ) : ?>
					<a href="<?php echo esc_url( $terms_url ); ?>"><?php esc_html_e( 'Terms of Service', 'nova-business' ); ?></a>
					<?php endif; ?>
					<?php if ( $cookie_url ) : ?>
					<a href="<?php echo esc_url( $cookie_url ); ?>"><?php esc_html_e( 'Cookie Policy', 'nova-business' ); ?></a>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			</div>
		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->


<?php wp_footer(); ?>

</body>
</html>
