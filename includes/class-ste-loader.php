<?php
/** Plugin loader. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Loader {
	public static function init() {
		STE_Post_Types::init();
		STE_Settings::init();
		STE_Customers::init();
		STE_Documents::init();
		STE_Exports::init();
		STE_Meta_Boxes::init();
		STE_Bookings::init();
		STE_REST_API::init();
		STE_Assets::init();
		STE_WooCommerce::init();
		new STE_Admin();
		new STE_Public();
	}
}
