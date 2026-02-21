<?php
/**
 * Template Name: About Page
 * Description: A template for displaying an about/team page
 *
 * @package Nova_Business
 */

get_header();

// Get customizer values
$default_subtitle = get_theme_mod( 'nova_business_tpl_about_subtitle', __( 'Learn more about who we are and what we do', 'nova-business' ) );
$story_title      = get_theme_mod( 'nova_business_tpl_about_story_title', __( 'Our Story', 'nova-business' ) );
$story_text       = get_theme_mod( 'nova_business_tpl_about_story_text', __( "We started with a simple idea: make technology accessible to everyone. What began as a small team with big dreams has grown into a company trusted by thousands.\n\nOur journey has been defined by innovation, dedication, and an unwavering commitment to our customers.", 'nova-business' ) );
$story_image      = get_theme_mod( 'nova_business_tpl_about_story_image', '' );
$values_title     = get_theme_mod( 'nova_business_tpl_about_values_title', __( 'Our Values', 'nova-business' ) );
?>

<main id="primary" class="site-main template-about">

	<section class="about-hero">
		<div class="about-hero-content">
			<h1 class="about-hero-title">
				<?php echo esc_html( get_the_title() ); ?>
			</h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="about-hero-subtitle"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
			<?php else : ?>
				<p class="about-hero-subtitle"><?php echo esc_html( $default_subtitle ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="about-story">
		<div class="tpl-container">
			<div class="about-story-grid">
				<div class="about-story-content">
					<h2 class="about-section-title"><?php echo esc_html( $story_title ); ?></h2>
					<?php
					$paragraphs = explode( "\n\n", $story_text );
					foreach ( $paragraphs as $paragraph ) :
						$paragraph = trim( $paragraph );
						if ( ! empty( $paragraph ) ) :
					?>
						<p><?php echo esc_html( $paragraph ); ?></p>
					<?php
						endif;
					endforeach;
					?>
				</div>
				<div class="about-story-image">
					<?php if ( ! empty( $story_image ) ) : ?>
						<img src="<?php echo esc_url( $story_image ); ?>" alt="<?php echo esc_attr( $story_title ); ?>" class="about-image">
					<?php else : ?>
						<div class="about-image-placeholder">
							<svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
								<rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
								<circle cx="8.5" cy="8.5" r="1.5"></circle>
								<polyline points="21 15 16 10 5 21"></polyline>
							</svg>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="about-stats">
		<div class="tpl-container">
			<div class="stats-grid">
				<?php
				$stat_defaults = array(
					1 => array( 'number' => '500+', 'label' => __( 'Happy Clients', 'nova-business' ) ),
					2 => array( 'number' => '50+', 'label' => __( 'Team Members', 'nova-business' ) ),
					3 => array( 'number' => '10+', 'label' => __( 'Years Experience', 'nova-business' ) ),
					4 => array( 'number' => '99%', 'label' => __( 'Satisfaction Rate', 'nova-business' ) ),
				);

				for ( $i = 1; $i <= 4; $i++ ) :
					$stat_number = get_theme_mod( "nova_business_tpl_about_stat_{$i}_number", $stat_defaults[ $i ]['number'] );
					$stat_label  = get_theme_mod( "nova_business_tpl_about_stat_{$i}_label", $stat_defaults[ $i ]['label'] );
				?>
				<div class="stat-item">
					<span class="stat-number"><?php echo esc_html( $stat_number ); ?></span>
					<span class="stat-label"><?php echo esc_html( $stat_label ); ?></span>
				</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<section class="about-values">
		<div class="tpl-container">
			<h2 class="about-section-title about-section-title-center"><?php echo esc_html( $values_title ); ?></h2>
			<div class="values-grid">
				<?php
				$value_defaults = array(
					1 => array(
						'title' => __( 'Innovation', 'nova-business' ),
						'desc'  => __( 'We constantly push boundaries and explore new possibilities to deliver cutting-edge solutions.', 'nova-business' ),
						'icon'  => '<path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path>',
					),
					2 => array(
						'title' => __( 'Collaboration', 'nova-business' ),
						'desc'  => __( 'We believe in the power of teamwork and building strong relationships with our clients.', 'nova-business' ),
						'icon'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>',
					),
					3 => array(
						'title' => __( 'Quality', 'nova-business' ),
						'desc'  => __( 'We never compromise on quality. Every product we deliver meets the highest standards.', 'nova-business' ),
						'icon'  => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>',
					),
				);

				for ( $i = 1; $i <= 3; $i++ ) :
					$value_title = get_theme_mod( "nova_business_tpl_about_value_{$i}_title", $value_defaults[ $i ]['title'] );
					$value_desc  = get_theme_mod( "nova_business_tpl_about_value_{$i}_desc", $value_defaults[ $i ]['desc'] );
				?>
				<div class="value-card">
					<div class="value-icon">
						<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<?php
						echo wp_kses(
							$value_defaults[ $i ]['icon'],
							array(
								'path'     => array( 'd' => array() ),
								'circle'   => array( 'cx' => array(), 'cy' => array(), 'r' => array() ),
								'polyline' => array( 'points' => array() ),
							)
						);
						?>
						</svg>
					</div>
					<h3 class="value-title"><?php echo esc_html( $value_title ); ?></h3>
					<p class="value-description"><?php echo esc_html( $value_desc ); ?></p>
				</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<section class="about-team">
		<div class="tpl-container">
			<h2 class="about-section-title about-section-title-center"><?php esc_html_e( 'Meet Our Team', 'nova-business' ); ?></h2>
			<div class="team-grid">
				<?php
				$team_defaults = array(
					1 => array( 'name' => __( 'John Doe', 'nova-business' ), 'role' => __( 'CEO & Founder', 'nova-business' ), 'initials' => 'JD' ),
					2 => array( 'name' => __( 'Jane Smith', 'nova-business' ), 'role' => __( 'CTO', 'nova-business' ), 'initials' => 'JS' ),
					3 => array( 'name' => __( 'Mike Johnson', 'nova-business' ), 'role' => __( 'Lead Designer', 'nova-business' ), 'initials' => 'MJ' ),
					4 => array( 'name' => __( 'Sarah Wilson', 'nova-business' ), 'role' => __( 'Marketing Director', 'nova-business' ), 'initials' => 'SW' ),
				);

				for ( $i = 1; $i <= 4; $i++ ) :
					$member_name     = get_theme_mod( "nova_business_tpl_about_team_{$i}_name", $team_defaults[ $i ]['name'] );
					$member_role     = get_theme_mod( "nova_business_tpl_about_team_{$i}_role", $team_defaults[ $i ]['role'] );
					$member_photo    = get_theme_mod( "nova_business_tpl_about_team_{$i}_photo", '' );
					$member_initials = get_theme_mod( "nova_business_tpl_about_team_{$i}_initials", $team_defaults[ $i ]['initials'] );
				?>
				<div class="team-member">
					<div class="team-member-avatar">
						<?php if ( ! empty( $member_photo ) ) : ?>
							<img src="<?php echo esc_url( $member_photo ); ?>" alt="<?php echo esc_attr( $member_name ); ?>">
						<?php else : ?>
							<span><?php echo esc_html( $member_initials ); ?></span>
						<?php endif; ?>
					</div>
					<h3 class="team-member-name"><?php echo esc_html( $member_name ); ?></h3>
					<p class="team-member-role"><?php echo esc_html( $member_role ); ?></p>
				</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>

	<?php
	// Display any additional content from the editor
	while ( have_posts() ) :
		the_post();
		$content = get_the_content();
		if ( ! empty( $content ) ) :
	?>
		<section class="about-additional-content">
			<div class="about-content-container">
				<?php the_content(); ?>
			</div>
		</section>
	<?php
		endif;
	endwhile;
	?>

</main>

<?php
get_footer();
