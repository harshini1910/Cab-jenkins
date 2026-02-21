<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Nova_Business
 */

if ( ! is_active_sidebar( 'nova-business-sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area">
	<?php dynamic_sidebar( 'nova-business-sidebar-1' ); ?>
</aside><!-- #secondary -->
