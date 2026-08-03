<?php
/** Settings registry. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Settings {
	public static function init() { add_action( 'admin_init', array( __CLASS__, 'register' ) ); }
	public static function register() {
		$settings = array(
			'ste_razorpay_key_id'     => 'sanitize_text_field',
			'ste_razorpay_key_secret' => 'sanitize_text_field',
			'ste_whatsapp_webhook_url'=> 'esc_url_raw',
			'ste_notification_phone'  => 'sanitize_text_field',
			'ste_opening_offer_date'  => 'sanitize_text_field',
			'ste_currency'            => 'sanitize_text_field',
		);
		foreach ( $settings as $option => $callback ) { register_setting( 'ste_settings', $option, array( 'sanitize_callback' => $callback ) ); }
	}
	public static function get_currency() { return get_option( 'ste_currency', 'INR' ); }
	public static function get_offer_date() { return get_option( 'ste_opening_offer_date', '2026-07-19' ); }
}
