<?php
/**
 * Template Name: Contact Page
 * Description: A template for displaying a contact page with form and info
 *
 * @package Nova_Business
 */

get_header();

// Get customizer values
$default_subtitle = get_theme_mod( 'nova_business_tpl_contact_subtitle', __( 'We would love to hear from you. Get in touch with us.', 'nova-business' ) );
$phone            = get_theme_mod( 'nova_business_tpl_contact_phone', '+1 (555) 123-4567' );
$email            = get_theme_mod( 'nova_business_tpl_contact_email', 'hello@example.com' );
$address          = get_theme_mod( 'nova_business_tpl_contact_address', __( "123 Business Street\nNew York, NY 10001", 'nova-business' ) );
$twitter_url      = get_theme_mod( 'nova_business_tpl_contact_twitter', '#' );
$linkedin_url     = get_theme_mod( 'nova_business_tpl_contact_linkedin', '#' );
$facebook_url     = get_theme_mod( 'nova_business_tpl_contact_facebook', '#' );
?>

<main id="primary" class="site-main template-contact">

	<section class="contact-hero">
		<div class="contact-hero-content">
			<h1 class="contact-hero-title">
				<?php echo esc_html( get_the_title() ); ?>
			</h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="contact-hero-subtitle"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
			<?php else : ?>
				<p class="contact-hero-subtitle"><?php echo esc_html( $default_subtitle ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="contact-main">
		<div class="contact-container">
			<div class="contact-grid">

				<!-- Contact Information -->
				<div class="contact-info">
					<h2 class="contact-info-title"><?php esc_html_e( 'Contact Information', 'nova-business' ); ?></h2>
					<p class="contact-info-subtitle"><?php esc_html_e( 'Fill out the form and our team will get back to you within 24 hours.', 'nova-business' ); ?></p>

					<div class="contact-details">
						<?php if ( ! empty( $phone ) ) : ?>
						<div class="contact-detail-item">
							<div class="contact-detail-icon">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
								</svg>
							</div>
							<div class="contact-detail-text">
								<span class="contact-detail-label"><?php esc_html_e( 'Phone', 'nova-business' ); ?></span>
								<span class="contact-detail-value"><?php echo esc_html( $phone ); ?></span>
							</div>
						</div>
						<?php endif; ?>

						<?php if ( ! empty( $email ) ) : ?>
						<div class="contact-detail-item">
							<div class="contact-detail-icon">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
									<polyline points="22,6 12,13 2,6"></polyline>
								</svg>
							</div>
							<div class="contact-detail-text">
								<span class="contact-detail-label"><?php esc_html_e( 'Email', 'nova-business' ); ?></span>
								<span class="contact-detail-value"><?php echo esc_html( $email ); ?></span>
							</div>
						</div>
						<?php endif; ?>

						<?php if ( ! empty( $address ) ) : ?>
						<div class="contact-detail-item">
							<div class="contact-detail-icon">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
									<circle cx="12" cy="10" r="3"></circle>
								</svg>
							</div>
							<div class="contact-detail-text">
								<span class="contact-detail-label"><?php esc_html_e( 'Address', 'nova-business' ); ?></span>
								<span class="contact-detail-value"><?php echo nl2br( esc_html( $address ) ); ?></span>
							</div>
						</div>
						<?php endif; ?>
					</div>

					<?php if ( ! empty( $twitter_url ) || ! empty( $linkedin_url ) || ! empty( $facebook_url ) ) : ?>
					<div class="contact-social">
						<span class="contact-social-label"><?php esc_html_e( 'Follow us', 'nova-business' ); ?></span>
						<div class="contact-social-links">
							<?php if ( ! empty( $twitter_url ) && $twitter_url !== '#' ) : ?>
							<a href="<?php echo esc_url( $twitter_url ); ?>" class="contact-social-link" aria-label="<?php esc_attr_e( 'Twitter', 'nova-business' ); ?>" target="_blank" rel="noopener">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
								</svg>
							</a>
							<?php endif; ?>
							<?php if ( ! empty( $linkedin_url ) && $linkedin_url !== '#' ) : ?>
							<a href="<?php echo esc_url( $linkedin_url ); ?>" class="contact-social-link" aria-label="<?php esc_attr_e( 'LinkedIn', 'nova-business' ); ?>" target="_blank" rel="noopener">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
									<rect x="2" y="9" width="4" height="12"></rect>
									<circle cx="4" cy="4" r="2"></circle>
								</svg>
							</a>
							<?php endif; ?>
							<?php if ( ! empty( $facebook_url ) && $facebook_url !== '#' ) : ?>
							<a href="<?php echo esc_url( $facebook_url ); ?>" class="contact-social-link" aria-label="<?php esc_attr_e( 'Facebook', 'nova-business' ); ?>" target="_blank" rel="noopener">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
								</svg>
							</a>
							<?php endif; ?>
						</div>
					</div>
					<?php endif; ?>
				</div>

				<!-- Contact Form Area -->
				<div class="contact-form-wrapper">
					<?php
					while ( have_posts() ) :
						the_post();
						$content         = get_the_content();
						$trimmed_content = trim( $content );
						if ( ! empty( $trimmed_content ) ) :
							// Show the page content (user's contact form shortcode)
					?>
							<div class="contact-form-content">
								<?php the_content(); ?>
							</div>
					<?php else :
							// Check chatbot plugin status using frontend-safe method
							$chatbot_slug = 'asyntai-ai-chatbot/asyntai-chatbot.php';
							$chatbot_active = class_exists( 'Asyntai_Chatbot' ) || function_exists( 'asyntai_chatbot_init' );
							$chatbot_installed = file_exists( WP_PLUGIN_DIR . '/' . $chatbot_slug );
					?>
							<!-- Placeholder message when no form added -->
							<div class="contact-form-placeholder">
								<div class="placeholder-icon">
									<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
										<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
									</svg>
								</div>
								<h3><?php esc_html_e( 'Add Your Contact Form', 'nova-business' ); ?></h3>
								<p><?php esc_html_e( 'Edit this page and add a contact form shortcode from your favorite plugin (Contact Form 7, WPForms, etc.)', 'nova-business' ); ?></p>

								<?php if ( current_user_can( 'install_plugins' ) ) : ?>
								<div class="contact-chatbot-promo">
									<span class="promo-divider"><?php esc_html_e( 'or', 'nova-business' ); ?></span>
									<p class="promo-text"><?php esc_html_e( 'Let AI handle visitor questions 24/7', 'nova-business' ); ?></p>
									<?php if ( $chatbot_active ) : ?>
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=asyntai' ) ); ?>" class="chatbot-promo-btn">
											<?php esc_html_e( 'Configure AI Chatbot', 'nova-business' ); ?>
										</a>
									<?php elseif ( $chatbot_installed ) : ?>
										<a href="<?php echo esc_url( admin_url( 'plugins.php?s=asyntai&plugin_status=inactive' ) ); ?>" class="chatbot-promo-btn">
											<?php esc_html_e( 'Activate AI Chatbot', 'nova-business' ); ?>
										</a>
									<?php else : ?>
										<a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=asyntai+ai+chatbot&tab=search&type=term' ) ); ?>" class="chatbot-promo-btn">
											<?php esc_html_e( 'Install AI Chatbot', 'nova-business' ); ?>
										</a>
									<?php endif; ?>
								</div>
								<?php endif; ?>
							</div>
					<?php
						endif;
					endwhile;
					?>
				</div>

			</div>
		</div>
	</section>

</main>

<?php
get_footer();
