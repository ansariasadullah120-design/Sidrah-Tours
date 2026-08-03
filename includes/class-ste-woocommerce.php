<?php
/** WooCommerce integration. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_WooCommerce {
	public static function init() {
		add_action( 'woocommerce_order_status_completed', array( __CLASS__, 'sync_completed_order' ) );
		add_filter( 'woocommerce_account_menu_items', array( __CLASS__, 'account_menu_items' ) );
		add_action( 'woocommerce_account_sidrah-bookings_endpoint', array( __CLASS__, 'account_bookings' ) );
		add_action( 'init', array( __CLASS__, 'add_endpoint' ) );
	}
	public static function add_endpoint() { add_rewrite_endpoint( 'sidrah-bookings', EP_ROOT | EP_PAGES ); }
	public static function account_menu_items( $items ) { $items['sidrah-bookings'] = __( 'Travel Bookings', 'sidrah-tours-enterprise' ); return $items; }
	public static function account_bookings() { echo do_shortcode( '[sidrah_customer_dashboard]' ); }
	public static function sync_completed_order( $order_id ) { if ( ! function_exists( 'wc_get_order' ) ) { return; } $order = wc_get_order( $order_id ); if ( ! $order ) { return; } $booking_id = (int) $order->get_meta( '_ste_booking_id' ); if ( ! $booking_id ) { return; } update_post_meta( $booking_id, '_ste_amount_paid', (float) get_post_meta( $booking_id, '_ste_amount_paid', true ) + (float) $order->get_total() ); update_post_meta( $booking_id, '_ste_booking_status', 'payment_received' ); STE_Bookings::add_timeline_event( $booking_id, 'woocommerce_payment', __( 'WooCommerce payment received', 'sidrah-tours-enterprise' ), sprintf( 'Order #%d completed for %s.', $order_id, $order->get_formatted_order_total() ) ); }
}
