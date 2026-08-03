<?php
/** Asset loader. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Assets {
	public static function init() { add_action( 'wp_enqueue_scripts', array( __CLASS__, 'public_assets' ) ); add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) ); }
	public static function public_assets() {
		wp_enqueue_style( 'ste-public', STE_PLUGIN_URL . 'assets/css/ste-public.css', array(), STE_VERSION );
		if ( get_option( 'ste_razorpay_key_id', '' ) ) {
			wp_enqueue_script( 'razorpay-checkout', 'https://checkout.razorpay.com/v1/checkout.js', array(), null, true );
		}
		wp_enqueue_script( 'ste-public', STE_PLUGIN_URL . 'assets/js/ste-public.js', array(), STE_VERSION, true );
		wp_localize_script( 'ste-public', 'stePublic', array(
			'restUrl'     => esc_url_raw( rest_url( 'sidrah-tours/v1' ) ),
			'restNonce'   => wp_create_nonce( 'wp_rest' ),
			'razorpayKey' => get_option( 'ste_razorpay_key_id', '' ),
			'siteName'    => get_bloginfo( 'name' ),
		) );
	}
	public static function admin_assets() { wp_enqueue_style( 'ste-admin', STE_PLUGIN_URL . 'assets/css/ste-public.css', array(), STE_VERSION ); }
}
