<?php
/**
 * Plugin Name: Sidrah Tours Enterprise
 * Plugin URI: https://sidrahtours.com
 * Description: Enterprise Hajj & Umrah Management System for Sidrah Tours.
 * Version: 1.2.0
 * Author: Sidrah Tours
 * License: GPL2
 * Text Domain: sidrah-tours-enterprise
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STE_VERSION', '1.2.0' );
define( 'STE_PLUGIN_FILE', __FILE__ );
define( 'STE_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'STE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Runs when the plugin is activated.
 */
function ste_activate() {
	require_once STE_PLUGIN_PATH . 'includes/class-ste-post-types.php';

	STE_Post_Types::register();
	flush_rewrite_rules();
}

/**
 * Runs when the plugin is deactivated.
 */
function ste_deactivate() {
	flush_rewrite_rules();
}

register_activation_hook( __FILE__, 'ste_activate' );
register_deactivation_hook( __FILE__, 'ste_deactivate' );

require_once STE_PLUGIN_PATH . 'includes/class-ste-post-types.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-bookings.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-meta-boxes.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-rest-api.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-admin.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-public.php';

STE_Post_Types::init();
STE_Meta_Boxes::init();
STE_Bookings::init();
STE_REST_API::init();
new STE_Admin();
new STE_Public();
