<?php
/**
 * Plugin Name: Cab Booking API
 * Description: Provides a REST API endpoint for booking a cab.
 * Version: 1.0
 * Author: Your Name
 <?php
/**
 * Plugin Name: Cab Booking API
 * Description: Provides a REST API endpoint for booking a cab.
 * Version: 1.0
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Prevent direct access

// Register REST API route
add_action('rest_api_init', function () {
    register_rest_route('cab/v1', '/book', array(
        'methods'  => 'POST',
        'callback' => 'handle_cab_booking',
        'permission_callback' => '__return_true'  // Allow public access
    ));
});

// Callback function for API
function handle_cab_booking($request) {

    $name   = sanitize_text_field($request->get_param('name'));
    $pickup = sanitize_text_field($request->get_param('pickup'));
    $drop   = sanitize_text_field($request->get_param('drop'));

    // TODO: Save to database, send email or SMS, etc.

    return array(
        'status'  => 'success',
        'message' => "Cab booked successfully for $name!"
    );
}
?>

