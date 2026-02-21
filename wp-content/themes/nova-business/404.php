<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Nova_Business
 */

get_header();
?>

	<main id="primary" class="site-main">

		<section class="error-404 not-found">
			<div class="error-404-content">
				<div class="error-404-icon">
					<svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="12" cy="12" r="10"/>
						<path d="M16 16s-1.5-2-4-2-4 2-4 2"/>
						<line x1="9" y1="9" x2="9.01" y2="9"/>
						<line x1="15" y1="9" x2="15.01" y2="9"/>
					</svg>
				</div>
				<h1 class="error-404-title">404</h1>
				<h2 class="error-404-subtitle"><?php esc_html_e( 'Page Not Found', 'nova-business' ); ?></h2>
				<p class="error-404-description"><?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'nova-business' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="error-404-button">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M19 12H5M12 19l-7-7 7-7"/>
					</svg>
					<?php esc_html_e( 'Back to Home', 'nova-business' ); ?>
				</a>
			</div>
		</section><!-- .error-404 -->

	</main><!-- #main -->

<?php
get_footer();
