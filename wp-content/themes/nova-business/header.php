<?php
/**
 * The header for our theme
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Nova_Business
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="bg-gradient"></div>
<div class="floating-orb orb-1"></div>
<div class="floating-orb orb-2"></div>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'nova-business' ); ?></a>

	<nav id="site-navigation" class="site-header">
		<?php if ( has_custom_logo() ) : ?>
			<div class="site-logo"><?php the_custom_logo(); ?></div>
		<?php else : ?>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
		<?php endif; ?>
		<?php
		wp_nav_menu(
			array(
				'theme_location'  => 'nova-business-primary',
				'menu_class'      => 'nav-links',
				'container'       => false,
				'fallback_cb'     => 'nova_business_primary_menu_fallback',
				'depth'           => 1,
			)
		);
		?>
		<a href="<?php echo esc_url( get_theme_mod( 'nova_business_header_cta_url', '#contact' ) ); ?>" class="nav-cta"><?php echo esc_html( get_theme_mod( 'nova_business_header_cta_text', __( 'Get Started', 'nova-business' ) ) ); ?></a>
		<button class="mobile-menu-btn" aria-label="<?php esc_attr_e( 'Toggle mobile menu', 'nova-business' ); ?>" aria-expanded="false">
			<span></span>
			<span></span>
			<span></span>
		</button>
	</nav>
