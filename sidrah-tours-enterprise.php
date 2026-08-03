<?php
/**
 * Plugin Name: Sidrah Tours Enterprise
 * Plugin URI: https://sidrahtours.com
 * Description: Enterprise Hajj & Umrah Management System for Sidrah Tours.
 * Version: 1.3.0
 * Author: Sidrah Tours
 * License: GPL2
 * Text Domain: sidrah-tours-enterprise
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STE_VERSION', '1.3.0' );
define( 'STE_PLUGIN_FILE', __FILE__ );
define( 'STE_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'STE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Runs when the plugin is activated.
 */
function ste_activate() {
	require_once STE_PLUGIN_PATH . 'includes/ste-functions.php';
	require_once STE_PLUGIN_PATH . 'includes/class-ste-database.php';
	require_once STE_PLUGIN_PATH . 'includes/class-ste-post-types.php';
	require_once STE_PLUGIN_PATH . 'includes/class-ste-activator.php';

	STE_Activator::activate();
}

/**
 * Runs when the plugin is deactivated.
 */
function ste_deactivate() {
	require_once STE_PLUGIN_PATH . 'includes/class-ste-deactivator.php';

	STE_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'ste_activate' );
register_deactivation_hook( __FILE__, 'ste_deactivate' );

require_once STE_PLUGIN_PATH . 'includes/ste-functions.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-security.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-database.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-post-types.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-settings.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-customers.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-payments.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-reports.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-documents.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-exports.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-notifications.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-woocommerce.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-assets.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-bookings.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-meta-boxes.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-rest-api.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-admin.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-public.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-activator.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-deactivator.php';
require_once STE_PLUGIN_PATH . 'includes/class-ste-loader.php';

STE_Loader::init();
