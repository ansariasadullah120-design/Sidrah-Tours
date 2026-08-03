<?php
/** Asset loader. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Assets {
	public static function init() { add_action( 'wp_enqueue_scripts', array( __CLASS__, 'public_assets' ) ); add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) ); }
	public static function public_assets() { wp_enqueue_style( 'ste-public', STE_PLUGIN_URL . 'assets/css/ste-public.css', array(), STE_VERSION ); wp_enqueue_script( 'ste-public', STE_PLUGIN_URL . 'assets/js/ste-public.js', array(), STE_VERSION, true ); }
	public static function admin_assets() { wp_enqueue_style( 'ste-admin', STE_PLUGIN_URL . 'assets/css/ste-public.css', array(), STE_VERSION ); }
}
