<?php
/**
 * Template Name: Pricing Page
 * Description: A template for displaying pricing plans
 *
 * @package Nova_Business
 */

get_header();

// Get customizer values
$default_subtitle = get_theme_mod( 'nova_business_tpl_pricing_subtitle', __( 'Choose the perfect plan for your needs', 'nova-business' ) );
?>

<main id="primary" class="site-main template-pricing">

	<section class="pricing-hero">
		<div class="pricing-hero-content">
			<h1 class="pricing-hero-title">
				<?php echo esc_html( get_the_title() ); ?>
			</h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="pricing-hero-subtitle"><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
			<?php else : ?>
				<p class="pricing-hero-subtitle"><?php echo esc_html( $default_subtitle ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="pricing-plans">
		<div class="pricing-container">

			<?php
			// Defaults for each plan
			$defaults = array(
				1 => array( 'name' => __( 'Lorem', 'nova-business' ), 'desc' => __( 'Lorem ipsum dolor', 'nova-business' ), 'price' => '9', 'features' => __( "Lorem ipsum\nDolor sit amet\nConsectetur\n-Adipiscing elit\n-Sed do eiusmod", 'nova-business' ), 'featured' => false ),
				2 => array( 'name' => __( 'Ipsum', 'nova-business' ), 'desc' => __( 'Consectetur adipiscing', 'nova-business' ), 'price' => '29', 'features' => __( "Lorem ipsum\nDolor sit amet\nConsectetur\nAdipiscing elit\n-Sed do eiusmod", 'nova-business' ), 'featured' => true ),
				3 => array( 'name' => __( 'Dolor', 'nova-business' ), 'desc' => __( 'Sed do eiusmod tempor', 'nova-business' ), 'price' => '99', 'features' => __( "Lorem ipsum\nDolor sit amet\nConsectetur\nAdipiscing elit\nSed do eiusmod", 'nova-business' ), 'featured' => false ),
			);

			// Loop through 3 pricing plans
			for ( $i = 1; $i <= 3; $i++ ) :
				$plan_name     = get_theme_mod( "nova_business_tpl_pricing_{$i}_name", $defaults[ $i ]['name'] );
				$plan_desc     = get_theme_mod( "nova_business_tpl_pricing_{$i}_desc", $defaults[ $i ]['desc'] );
				$plan_currency = get_theme_mod( "nova_business_tpl_pricing_{$i}_currency", '$' );
				$plan_price    = get_theme_mod( "nova_business_tpl_pricing_{$i}_price", $defaults[ $i ]['price'] );
				$plan_period   = get_theme_mod( "nova_business_tpl_pricing_{$i}_period", __( '/month', 'nova-business' ) );
				$plan_features = get_theme_mod( "nova_business_tpl_pricing_{$i}_features", $defaults[ $i ]['features'] );
				$plan_btn      = get_theme_mod( "nova_business_tpl_pricing_{$i}_btn", __( 'Lorem Ipsum', 'nova-business' ) );
				$plan_btn_url  = get_theme_mod( "nova_business_tpl_pricing_{$i}_btn_url", '#' );
				$plan_featured = get_theme_mod( "nova_business_tpl_pricing_{$i}_featured", $defaults[ $i ]['featured'] );

				$card_class = 'pricing-card';
				if ( $plan_featured ) {
					$card_class .= ' pricing-card-featured';
				}
			?>
			<div class="<?php echo esc_attr( $card_class ); ?>">
				<?php if ( $plan_featured ) : ?>
					<div class="pricing-badge"><?php esc_html_e( 'Most Popular', 'nova-business' ); ?></div>
				<?php endif; ?>
				<div class="pricing-card-header">
					<h3 class="pricing-plan-name"><?php echo esc_html( $plan_name ); ?></h3>
					<p class="pricing-plan-description"><?php echo esc_html( $plan_desc ); ?></p>
				</div>
				<div class="pricing-card-price">
					<span class="price-currency"><?php echo esc_html( $plan_currency ); ?></span>
					<span class="price-amount"><?php echo esc_html( $plan_price ); ?></span>
					<span class="price-period"><?php echo esc_html( $plan_period ); ?></span>
				</div>
				<ul class="pricing-features">
					<?php
					$features = explode( "\n", $plan_features );
					foreach ( $features as $feature ) :
						$feature = trim( $feature );
						if ( empty( $feature ) ) continue;

						$is_excluded = ( strpos( $feature, '-' ) === 0 );
						if ( $is_excluded ) {
							$feature = ltrim( $feature, '-' );
						}
						$li_class = $is_excluded ? 'feature-excluded' : 'feature-included';
					?>
					<li class="<?php echo esc_attr( $li_class ); ?>">
						<?php if ( $is_excluded ) : ?>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
						<?php else : ?>
							<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
						<?php endif; ?>
						<?php echo esc_html( $feature ); ?>
					</li>
					<?php endforeach; ?>
				</ul>
				<a href="<?php echo esc_url( $plan_btn_url ); ?>" class="pricing-button<?php echo $plan_featured ? ' pricing-button-featured' : ''; ?>">
					<?php echo esc_html( $plan_btn ); ?>
				</a>
			</div>
			<?php endfor; ?>

		</div>
	</section>

	<?php
	// Display any additional content from the editor
	while ( have_posts() ) :
		the_post();
		$content = get_the_content();
		if ( ! empty( $content ) ) :
	?>
		<section class="pricing-additional-content">
			<div class="pricing-content-container">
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
