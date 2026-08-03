<?php
/**
 * Uninstall cleanup for Sidrah Tours Enterprise.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$ste_post_types = array( 'ste_tour', 'ste_booking', 'ste_visa', 'ste_flight', 'ste_hotel', 'ste_transport' );

foreach ( $ste_post_types as $ste_post_type ) {
	$ste_posts = get_posts(
		array(
			'post_type'      => $ste_post_type,
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $ste_posts as $ste_post_id ) {
		wp_delete_post( $ste_post_id, true );
	}
}

delete_option( 'ste_razorpay_key_id' );
delete_option( 'ste_razorpay_key_secret' );
delete_option( 'ste_whatsapp_webhook_url' );
delete_option( 'ste_notification_phone' );
