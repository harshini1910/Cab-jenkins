<?php
/**
 * Recommended plugins for Nova Business theme.
 *
 * @package Nova_Business
 */

/**
 * Register the required plugins for this theme.
 */
function nova_business_register_required_plugins() {
	$plugins = array(
		array(
			'name'     => 'Asyntai AI Chatbot',
			'slug'     => 'asyntai-ai-chatbot',
			'required' => false,
		),
	);

	$config = array(
		'id'           => 'nova-business',
		'default_path' => '',
		'menu'         => 'tgmpa-install-plugins',
		'parent_slug'  => 'themes.php',
		'capability'   => 'edit_theme_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'dismiss_msg'  => '',
		'is_automatic' => false,
		'message'      => '',
	);

	tgmpa( $plugins, $config );
}
add_action( 'tgmpa_register', 'nova_business_register_required_plugins' );

/**
 * Only show TGMPA notices on themes page.
 */
function nova_business_tgmpa_admin_menu_args( $args ) {
	$screen = get_current_screen();
	if ( ! $screen || $screen->id !== 'themes' ) {
		$args['has_notices'] = false;
	}
	return $args;
}
add_filter( 'tgmpa_admin_menu_args', 'nova_business_tgmpa_admin_menu_args' );

/**
 * Hide TGMPA notice on non-theme pages.
 */
function nova_business_hide_tgmpa_notice() {
	$screen = get_current_screen();
	if ( $screen && $screen->id !== 'themes' ) {
		remove_action( 'admin_notices', array( TGM_Plugin_Activation::get_instance(), 'notices' ) );
	}
}
add_action( 'admin_head', 'nova_business_hide_tgmpa_notice' );
