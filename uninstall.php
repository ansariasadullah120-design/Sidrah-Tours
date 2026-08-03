<?php
/** Uninstall cleanup for Sidrah Tours Enterprise. */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) { exit; }
$ste_post_types = array( 'ste_tour', 'ste_booking', 'ste_visa', 'ste_flight', 'ste_hotel', 'ste_transport' );
foreach ( $ste_post_types as $ste_post_type ) {
	$ste_posts = get_posts( array( 'post_type' => $ste_post_type, 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids' ) );
	foreach ( $ste_posts as $ste_post_id ) { wp_delete_post( $ste_post_id, true ); }
}
$options = array( 'ste_database_version', 'ste_razorpay_key_id', 'ste_razorpay_key_secret', 'ste_whatsapp_webhook_url', 'ste_notification_phone', 'ste_opening_offer_date', 'ste_currency' );
foreach ( $options as $option ) { delete_option( $option ); }
global $wpdb;
foreach ( array( 'customers', 'bookings', 'payments', 'installments', 'documents', 'timeline' ) as $table ) {
	$wpdb->query( 'DROP TABLE IF EXISTS ' . esc_sql( $wpdb->prefix . 'ste_' . $table ) );
}
