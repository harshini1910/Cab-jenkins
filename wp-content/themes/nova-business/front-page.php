<?php
/**
 * The template for displaying the front page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nova_Business
 */

get_header();

?>

	<main id="primary" class="site-main">
		<?php if ( get_theme_mod( 'nova_business_hero_enable', true ) ) : ?>
		<!-- Hero Section -->
		<section class="hero">
			<div class="hero-content">
				<h1><?php echo esc_html( get_theme_mod( 'nova_business_hero_title', __( 'Grow Your Business With Confidence', 'nova-business' ) ) ); ?></h1>
				<p><?php echo esc_html( get_theme_mod( 'nova_business_hero_subtitle', __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'nova-business' ) ) ); ?></p>
				<div class="hero-buttons">
					<a href="<?php echo esc_url( get_theme_mod( 'nova_business_hero_btn_primary_url', '#contact' ) ); ?>" class="btn-primary">
						<?php echo esc_html( get_theme_mod( 'nova_business_hero_btn_primary_text', __( 'Get Started', 'nova-business' ) ) ); ?>
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M5 12h14M12 5l7 7-7 7"/>
						</svg>
					</a>
					<a href="<?php echo esc_url( get_theme_mod( 'nova_business_hero_btn_secondary_url', '#services' ) ); ?>" class="btn-secondary">
						<?php echo esc_html( get_theme_mod( 'nova_business_hero_btn_secondary_text', __( 'Learn More', 'nova-business' ) ) ); ?>
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M6 9l6 6 6-6"/>
						</svg>
					</a>
				</div>
				<div class="stats">
					<?php for ( $i = 1; $i <= 3; $i++ ) :
						$stat_defaults = array(
							1 => array( 'number' => '150+', 'label' => __( 'Lorem Ipsum', 'nova-business' ) ),
							2 => array( 'number' => '99.9%', 'label' => __( 'Dolor Sit Amet', 'nova-business' ) ),
							3 => array( 'number' => '24/7', 'label' => __( 'Consectetur', 'nova-business' ) ),
						);
					?>
						<div class="stat-item">
							<div class="stat-number"><?php echo esc_html( get_theme_mod( "nova_business_hero_stat_{$i}_number", $stat_defaults[ $i ]['number'] ) ); ?></div>
							<div class="stat-label"><?php echo esc_html( get_theme_mod( "nova_business_hero_stat_{$i}_label", $stat_defaults[ $i ]['label'] ) ); ?></div>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'nova_business_services_enable', true ) ) : ?>
		<!-- Services Section -->
		<section class="services" id="services">
			<div class="section-header">
				<h2><?php echo esc_html( get_theme_mod( 'nova_business_services_title', __( 'Lorem Ipsum Dolor Sit Amet', 'nova-business' ) ) ); ?></h2>
				<p><?php echo esc_html( get_theme_mod( 'nova_business_services_subtitle', __( 'Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'nova-business' ) ) ); ?></p>
			</div>
			<div class="services-grid">
				<?php
				$service_defaults = array(
					1 => array(
						'icon'  => 'M13 10V3L4 14h7v7l9-11h-7z',
						'title' => __( 'Lorem Ipsum', 'nova-business' ),
						'desc'  => __( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip.', 'nova-business' ),
					),
					2 => array(
						'icon'  => 'M9 19v-6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2zm0 0V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v10m-6 0a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2m0 0V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2z',
						'title' => __( 'Dolor Sit', 'nova-business' ),
						'desc'  => __( 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat.', 'nova-business' ),
					),
					3 => array(
						'icon'  => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',
						'title' => __( 'Consectetur', 'nova-business' ),
						'desc'  => __( 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit.', 'nova-business' ),
					),
					4 => array(
						'icon'  => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M17 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
						'title' => __( 'Adipiscing', 'nova-business' ),
						'desc'  => __( 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit sed quia.', 'nova-business' ),
					),
					5 => array(
						'icon'  => 'M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z',
						'title' => __( 'Tempor', 'nova-business' ),
						'desc'  => __( 'Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam nihil molestiae.', 'nova-business' ),
					),
					6 => array(
						'icon'  => 'M3 18v-6a9 9 0 0 1 18 0v6M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z',
						'title' => __( 'Incididunt', 'nova-business' ),
						'desc'  => __( 'Neque porro quisquam est qui dolorem ipsum quia dolor sit amet consectetur adipisci velit.', 'nova-business' ),
					),
				);

				for ( $i = 1; $i <= 6; $i++ ) :
					$service_icon  = get_theme_mod( "nova_business_service_{$i}_icon", $service_defaults[ $i ]['icon'] );
					$service_title = get_theme_mod( "nova_business_service_{$i}_title", $service_defaults[ $i ]['title'] );
					$service_desc  = get_theme_mod( "nova_business_service_{$i}_desc", $service_defaults[ $i ]['desc'] );
				?>
					<div class="service-card">
						<div class="service-icon">
							<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<path d="<?php echo esc_attr( $service_icon ); ?>"/>
							</svg>
						</div>
						<h3><?php echo esc_html( $service_title ); ?></h3>
						<p><?php echo esc_html( $service_desc ); ?></p>
					</div>
				<?php endfor; ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'nova_business_about_enable', true ) ) : ?>
		<!-- About Section -->
		<section class="about" id="about">
			<div class="about-container">
				<div class="about-visual">
					<?php $about_image = get_theme_mod( 'nova_business_about_image' ); ?>
					<div class="about-image"<?php echo ! empty( $about_image ) ? ' role="img" aria-label="' . esc_attr__( 'About us', 'nova-business' ) . '" style="background-image: url(\'' . esc_url( $about_image ) . '\'); background-size: cover; background-position: center;"' : ''; ?>></div>
				</div>
				<div class="about-content">
					<h2><?php echo esc_html( get_theme_mod( 'nova_business_about_title', __( 'Why Businesses Choose Us', 'nova-business' ) ) ); ?></h2>
					<p><?php echo esc_html( get_theme_mod( 'nova_business_about_description', __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.', 'nova-business' ) ) ); ?></p>
					<div class="about-features">
						<?php
						$feature_defaults = array(
							1 => __( 'Lorem ipsum dolor sit', 'nova-business' ),
							2 => __( 'Consectetur adipiscing', 'nova-business' ),
							3 => __( 'Sed do eiusmod tempor', 'nova-business' ),
							4 => __( 'Ut labore et dolore magna', 'nova-business' ),
						);
						for ( $i = 1; $i <= 4; $i++ ) :
							$feature = get_theme_mod( "nova_business_about_feature_{$i}", $feature_defaults[ $i ] );
						?>
							<div class="about-feature">
								<div class="about-feature-icon">
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3">
										<polyline points="20 6 9 17 4 12"/>
									</svg>
								</div>
								<span><?php echo esc_html( $feature ); ?></span>
							</div>
						<?php endfor; ?>
					</div>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'nova_business_testimonials_enable', true ) ) : ?>
		<!-- Testimonials Section -->
		<section class="testimonials" id="testimonials">
			<div class="section-header">
				<h2><?php echo esc_html( get_theme_mod( 'nova_business_testimonials_title', __( 'Loved by Teams Worldwide', 'nova-business' ) ) ); ?></h2>
				<p><?php echo esc_html( get_theme_mod( 'nova_business_testimonials_subtitle', __( 'See what our customers have to say about their experience.', 'nova-business' ) ) ); ?></p>
			</div>
			<div class="testimonials-grid">
				<?php
				$testimonial_defaults = array(
					1 => array(
						'quote'  => __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'nova-business' ),
						'name'   => __( 'Jane Doe', 'nova-business' ),
						'role'   => __( 'Lorem Ipsum', 'nova-business' ),
						'avatar' => 'JD',
					),
					2 => array(
						'quote'  => __( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'nova-business' ),
						'name'   => __( 'John Smith', 'nova-business' ),
						'role'   => __( 'Dolor Sit Amet', 'nova-business' ),
						'avatar' => 'JS',
					),
					3 => array(
						'quote'  => __( 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'nova-business' ),
						'name'   => __( 'Alex Johnson', 'nova-business' ),
						'role'   => __( 'Consectetur', 'nova-business' ),
						'avatar' => 'AJ',
					),
				);

				for ( $i = 1; $i <= 3; $i++ ) :
					$testimonial_quote  = get_theme_mod( "nova_business_testimonial_{$i}_quote", $testimonial_defaults[ $i ]['quote'] );
					$testimonial_name   = get_theme_mod( "nova_business_testimonial_{$i}_name", $testimonial_defaults[ $i ]['name'] );
					$testimonial_role   = get_theme_mod( "nova_business_testimonial_{$i}_role", $testimonial_defaults[ $i ]['role'] );
					$testimonial_avatar = get_theme_mod( "nova_business_testimonial_{$i}_avatar", $testimonial_defaults[ $i ]['avatar'] );
				?>
					<div class="testimonial-card">
						<div class="testimonial-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
						<p class="testimonial-text">"<?php echo esc_html( $testimonial_quote ); ?>"</p>
						<div class="testimonial-author">
							<div class="testimonial-avatar"><?php echo esc_html( $testimonial_avatar ); ?></div>
							<div class="testimonial-info">
								<h4><?php echo esc_html( $testimonial_name ); ?></h4>
								<span><?php echo esc_html( $testimonial_role ); ?></span>
							</div>
						</div>
					</div>
				<?php endfor; ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'nova_business_pricing_enable', true ) ) : ?>
		<!-- Pricing Section -->
		<section class="pricing" id="pricing">
			<div class="section-header">
				<h2><?php echo esc_html( get_theme_mod( 'nova_business_pricing_title', __( 'Lorem Ipsum Dolor', 'nova-business' ) ) ); ?></h2>
				<p><?php echo esc_html( get_theme_mod( 'nova_business_pricing_subtitle', __( 'Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.', 'nova-business' ) ) ); ?></p>
			</div>
			<div class="pricing-grid">
				<?php
				$pricing_defaults = array(
					1 => array(
						'name'     => __( 'Lorem', 'nova-business' ),
						/* translators: default price including currency symbol */
					'price'    => __( '$29', 'nova-business' ),
						'period'   => __( '/month', 'nova-business' ),
						'features' => __( "Lorem ipsum dolor\nSed do eiusmod\nConsectetur adipiscing\nUt labore et dolore\nMagna aliqua", 'nova-business' ),
						'btn_text' => __( 'Lorem Ipsum', 'nova-business' ),
						'featured' => false,
					),
					2 => array(
						'name'     => __( 'Ipsum', 'nova-business' ),
						/* translators: default price including currency symbol */
					'price'    => __( '$99', 'nova-business' ),
						'period'   => __( '/month', 'nova-business' ),
						'features' => __( "Lorem ipsum dolor\nSed do eiusmod\nConsectetur adipiscing\nUt labore et dolore\nMagna aliqua\nTempor incididunt", 'nova-business' ),
						'btn_text' => __( 'Lorem Ipsum', 'nova-business' ),
						'featured' => true,
					),
					3 => array(
						'name'     => __( 'Dolor', 'nova-business' ),
						/* translators: default price including currency symbol */
					'price'    => __( '$299', 'nova-business' ),
						'period'   => __( '/month', 'nova-business' ),
						'features' => __( "Lorem ipsum dolor\nSed do eiusmod\nConsectetur adipiscing\nUt labore et dolore\nMagna aliqua\nTempor incididunt", 'nova-business' ),
						'btn_text' => __( 'Lorem Ipsum', 'nova-business' ),
						'featured' => false,
					),
				);

				for ( $i = 1; $i <= 3; $i++ ) :
					$name = get_theme_mod( "nova_business_pricing_{$i}_name", $pricing_defaults[ $i ]['name'] );
					$price = get_theme_mod( "nova_business_pricing_{$i}_price", $pricing_defaults[ $i ]['price'] );
					$period = get_theme_mod( "nova_business_pricing_{$i}_period", $pricing_defaults[ $i ]['period'] );
					$features = get_theme_mod( "nova_business_pricing_{$i}_features", $pricing_defaults[ $i ]['features'] );
					$btn_text = get_theme_mod( "nova_business_pricing_{$i}_btn_text", $pricing_defaults[ $i ]['btn_text'] );
					$btn_url = get_theme_mod( "nova_business_pricing_{$i}_btn_url", '#contact' );
					$featured = get_theme_mod( "nova_business_pricing_{$i}_featured", $pricing_defaults[ $i ]['featured'] );
					$features_array = explode( "\n", $features );
				?>
					<div class="pricing-card<?php echo $featured ? ' featured' : ''; ?>">
						<div class="pricing-header">
							<div class="pricing-name"><?php echo esc_html( $name ); ?></div>
							<div class="pricing-price">
								<span class="pricing-amount"><?php echo esc_html( $price ); ?></span>
								<span class="pricing-period"><?php echo esc_html( $period ); ?></span>
							</div>
						</div>
						<ul class="pricing-features">
							<?php foreach ( $features_array as $feature ) :
								$feature = trim( $feature );
								if ( ! empty( $feature ) ) :
							?>
								<li class="included">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
										<polyline points="20 6 9 17 4 12"/>
									</svg>
									<?php echo esc_html( $feature ); ?>
								</li>
							<?php endif; endforeach; ?>
						</ul>
						<div class="pricing-cta">
							<a href="<?php echo esc_url( $btn_url ); ?>" class="<?php echo $featured ? 'btn-primary' : 'btn-secondary'; ?>">
								<?php echo esc_html( $btn_text ); ?>
							</a>
						</div>
					</div>
				<?php endfor; ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'nova_business_faq_enable', true ) ) : ?>
		<!-- FAQ Section -->
		<section class="faq" id="faq">
			<div class="section-header">
				<h2><?php echo esc_html( get_theme_mod( 'nova_business_faq_title', __( 'Frequently Asked Questions', 'nova-business' ) ) ); ?></h2>
				<p><?php echo esc_html( get_theme_mod( 'nova_business_faq_subtitle', __( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor.', 'nova-business' ) ) ); ?></p>
			</div>
			<div class="faq-grid">
				<?php
				$faq_defaults = array(
					1 => array(
						'question' => __( 'Lorem ipsum dolor sit amet?', 'nova-business' ),
						'answer'   => __( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.', 'nova-business' ),
					),
					2 => array(
						'question' => __( 'Consectetur adipiscing elit?', 'nova-business' ),
						'answer'   => __( 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.', 'nova-business' ),
					),
					3 => array(
						'question' => __( 'Sed do eiusmod tempor incididunt?', 'nova-business' ),
						'answer'   => __( 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.', 'nova-business' ),
					),
					4 => array(
						'question' => __( 'Ut labore et dolore magna aliqua?', 'nova-business' ),
						'answer'   => __( 'Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur magni dolores.', 'nova-business' ),
					),
					5 => array(
						'question' => __( 'Quis autem vel eum iure?', 'nova-business' ),
						'answer'   => __( 'Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit.', 'nova-business' ),
					),
				);

				for ( $i = 1; $i <= 5; $i++ ) :
					$question = get_theme_mod( "nova_business_faq_{$i}_question", $faq_defaults[ $i ]['question'] );
					$answer = get_theme_mod( "nova_business_faq_{$i}_answer", $faq_defaults[ $i ]['answer'] );
				?>
					<div class="faq-item<?php echo $i === 1 ? ' active' : ''; ?>">
						<button class="faq-question" aria-expanded="<?php echo $i === 1 ? 'true' : 'false'; ?>" aria-controls="faq-answer-<?php echo esc_attr( $i ); ?>">
							<?php echo esc_html( $question ); ?>
							<span class="faq-icon">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
									<line x1="12" y1="5" x2="12" y2="19"/>
									<line x1="5" y1="12" x2="19" y2="12"/>
								</svg>
							</span>
						</button>
						<div class="faq-answer" id="faq-answer-<?php echo esc_attr( $i ); ?>">
							<p><?php echo esc_html( $answer ); ?></p>
						</div>
					</div>
				<?php endfor; ?>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( get_theme_mod( 'nova_business_cta_enable', true ) ) : ?>
		<!-- CTA Section -->
		<section class="cta" id="contact">
			<div class="cta-container">
				<h2><?php echo esc_html( get_theme_mod( 'nova_business_cta_title', __( 'Lorem Ipsum Dolor Sit', 'nova-business' ) ) ); ?></h2>
				<p><?php echo esc_html( get_theme_mod( 'nova_business_cta_subtitle', __( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo.', 'nova-business' ) ) ); ?></p>
				<a href="<?php echo esc_url( get_theme_mod( 'nova_business_cta_btn_url', '#contact' ) ); ?>" class="btn-light">
					<?php echo esc_html( get_theme_mod( 'nova_business_cta_btn_text', __( 'Get Started', 'nova-business' ) ) ); ?>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M5 12h14M12 5l7 7-7 7"/>
					</svg>
				</a>
				<p class="cta-note"><?php echo esc_html( get_theme_mod( 'nova_business_cta_note', __( 'Sed do eiusmod tempor', 'nova-business' ) ) ); ?></p>
			</div>
		</section>
		<?php endif; ?>

		<?php
		if ( 'posts' === get_option( 'show_on_front' ) ) :
			$latest_posts = new WP_Query( array(
				'posts_per_page'      => 3,
				'post_status'         => 'publish',
				'ignore_sticky_posts' => true,
			) );
			if ( $latest_posts->have_posts() ) :
		?>
		<!-- Latest Posts Section -->
		<section class="latest-posts" id="blog">
			<div class="section-header">
				<h2><?php esc_html_e( 'Latest Posts', 'nova-business' ); ?></h2>
			</div>
			<div class="posts-grid">
				<?php
				while ( $latest_posts->have_posts() ) :
					$latest_posts->the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
					<div class="post-card-image<?php echo ! has_post_thumbnail() ? ' no-thumbnail' : ''; ?>">
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large' ); ?>
							<?php endif; ?>
						</a>
					</div>
					<div class="post-card-content">
						<div class="post-card-meta">
							<?php echo esc_html( get_the_date() ); ?>
						</div>
						<?php the_title( '<h2 class="post-card-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
						<div class="post-card-excerpt">
							<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?>
						</div>
						<a href="<?php the_permalink(); ?>" class="post-card-link">
							<?php esc_html_e( 'Read More', 'nova-business' ); ?>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M5 12h14M12 5l7 7-7 7"/>
							</svg>
						</a>
					</div>
				</article>
				<?php endwhile; ?>
			</div>
			<?php wp_reset_postdata(); ?>
		</section>
		<?php
			endif;
		endif;
		?>
	</main><!-- #main -->

<?php
get_footer();
