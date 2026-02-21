<?php
/**
 * Nova Business functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Nova_Business
 */

if ( ! defined( 'NOVA_BUSINESS_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'NOVA_BUSINESS_VERSION', '1.0.8' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function nova_business_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Nova Business, use a find and replace
		* to change 'nova-business' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'nova-business', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in header and footer locations.
	register_nav_menus(
		array(
			'nova-business-primary'  => esc_html__( 'Primary Menu', 'nova-business' ),
			'nova-business-footer-1' => esc_html__( 'Footer Services', 'nova-business' ),
			'nova-business-footer-2' => esc_html__( 'Footer Company', 'nova-business' ),
			'nova-business-footer-3' => esc_html__( 'Footer Resources', 'nova-business' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Block Editor support.
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_editor_style( 'editor-style.css' );

	// Starter Content - sets up the custom homepage by default.
	add_theme_support( 'starter-content', array(
		'posts' => array(
			'home',
			'blog',
		),
		'options' => array(
			'show_on_front'  => 'page',
			'page_on_front'  => '{{home}}',
			'page_for_posts' => '{{blog}}',
		),
		'nav_menus' => array(
			'nova-business-primary' => array(
				'name'  => __( 'Primary Menu', 'nova-business' ),
				'items' => array(
					'page_home',
					'page_blog',
				),
			),
		),
	) );
}
add_action( 'after_setup_theme', 'nova_business_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function nova_business_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'nova_business_content_width', 640 );
}
add_action( 'after_setup_theme', 'nova_business_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function nova_business_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'nova-business' ),
			'id'            => 'nova-business-sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'nova-business' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'nova_business_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function nova_business_scripts() {
	wp_enqueue_style( 'nova-business-style', get_stylesheet_uri(), array(), NOVA_BUSINESS_VERSION );
	wp_style_add_data( 'nova-business-style', 'rtl', 'replace' );

	wp_enqueue_script( 'nova-business-navigation', get_template_directory_uri() . '/js/navigation.js', array(), NOVA_BUSINESS_VERSION, true );
	wp_enqueue_script( 'nova-business-faq', get_template_directory_uri() . '/js/faq.js', array(), NOVA_BUSINESS_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'nova_business_scripts' );

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Load TGM Plugin Activation library.
 */
require get_template_directory() . '/inc/class-tgm-plugin-activation.php';

/**
 * Load recommended plugins.
 */
require get_template_directory() . '/inc/recommended-plugins.php';

/**
 * Primary menu fallback.
 */
function nova_business_primary_menu_fallback() {
	?>
	<ul class="nav-links">
		<li><a href="#services"><?php esc_html_e( 'Services', 'nova-business' ); ?></a></li>
		<li><a href="#about"><?php esc_html_e( 'About', 'nova-business' ); ?></a></li>
		<li><a href="#testimonials"><?php esc_html_e( 'Testimonials', 'nova-business' ); ?></a></li>
		<li><a href="#pricing"><?php esc_html_e( 'Pricing', 'nova-business' ); ?></a></li>
		<li><a href="#faq"><?php esc_html_e( 'FAQ', 'nova-business' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Footer fallback menus.
 */
function nova_business_footer_fallback_menu() {
	$defaults = array(
		1 => array( 'text' => __( 'Web Development', 'nova-business' ), 'url' => '#' ),
		2 => array( 'text' => __( 'Mobile Apps', 'nova-business' ), 'url' => '#' ),
		3 => array( 'text' => __( 'UI/UX Design', 'nova-business' ), 'url' => '#' ),
		4 => array( 'text' => __( 'Consulting', 'nova-business' ), 'url' => '#' ),
	);
	?>
	<ul>
		<?php for ( $i = 1; $i <= 4; $i++ ) :
			$text = get_theme_mod( "nova_business_footer_menu1_{$i}_text", $defaults[ $i ]['text'] );
			$url  = get_theme_mod( "nova_business_footer_menu1_{$i}_url", $defaults[ $i ]['url'] );
			if ( $text ) :
		?>
		<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $text ); ?></a></li>
		<?php endif; endfor; ?>
	</ul>
	<?php
}

function nova_business_footer_fallback_menu_2() {
	$defaults = array(
		1 => array( 'text' => __( 'About Us', 'nova-business' ), 'url' => '#' ),
		2 => array( 'text' => __( 'Careers', 'nova-business' ), 'url' => '#' ),
		3 => array( 'text' => __( 'Blog', 'nova-business' ), 'url' => '#' ),
		4 => array( 'text' => __( 'Contact', 'nova-business' ), 'url' => '#' ),
	);
	?>
	<ul>
		<?php for ( $i = 1; $i <= 4; $i++ ) :
			$text = get_theme_mod( "nova_business_footer_menu2_{$i}_text", $defaults[ $i ]['text'] );
			$url  = get_theme_mod( "nova_business_footer_menu2_{$i}_url", $defaults[ $i ]['url'] );
			if ( $text ) :
		?>
		<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $text ); ?></a></li>
		<?php endif; endfor; ?>
	</ul>
	<?php
}

function nova_business_footer_fallback_menu_3() {
	$defaults = array(
		1 => array( 'text' => __( 'Documentation', 'nova-business' ), 'url' => '#' ),
		2 => array( 'text' => __( 'Help Center', 'nova-business' ), 'url' => '#' ),
		3 => array( 'text' => __( 'Community', 'nova-business' ), 'url' => '#' ),
		4 => array( 'text' => __( 'Partners', 'nova-business' ), 'url' => '#' ),
	);
	?>
	<ul>
		<?php for ( $i = 1; $i <= 4; $i++ ) :
			$text = get_theme_mod( "nova_business_footer_menu3_{$i}_text", $defaults[ $i ]['text'] );
			$url  = get_theme_mod( "nova_business_footer_menu3_{$i}_url", $defaults[ $i ]['url'] );
			if ( $text ) :
		?>
		<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $text ); ?></a></li>
		<?php endif; endfor; ?>
	</ul>
	<?php
}

