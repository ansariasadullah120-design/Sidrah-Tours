<?php
/**
 * Admin functionality for Sidrah Tours Enterprise.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin dashboard, settings, and menu registration.
 */
class STE_Admin {

	/** Registers admin hooks. */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/** Adds the main admin menu page. */
	public function menu() {
		add_menu_page( __( 'Sidrah Tours', 'sidrah-tours-enterprise' ), __( 'Sidrah Tours', 'sidrah-tours-enterprise' ), 'manage_options', 'sidrah-tours', array( $this, 'dashboard' ), 'dashicons-airplane', 25 );
		add_submenu_page( 'sidrah-tours', __( 'Settings', 'sidrah-tours-enterprise' ), __( 'Settings', 'sidrah-tours-enterprise' ), 'manage_options', 'sidrah-tours-settings', array( $this, 'settings_page' ) );
	}

	/** Registers gateway and notification settings. */
	public function register_settings() {
		register_setting( 'ste_settings', 'ste_razorpay_key_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'ste_settings', 'ste_razorpay_key_secret', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'ste_settings', 'ste_whatsapp_webhook_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
		register_setting( 'ste_settings', 'ste_notification_phone', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	}

	/** Renders the admin dashboard. */
	public function dashboard() {
		$stats = array(
			'packages'  => wp_count_posts( 'ste_tour' ),
			'bookings'  => wp_count_posts( 'ste_booking' ),
			'visas'     => wp_count_posts( 'ste_visa' ),
			'flights'   => wp_count_posts( 'ste_flight' ),
			'hotels'    => wp_count_posts( 'ste_hotel' ),
			'transport' => wp_count_posts( 'ste_transport' ),
		);
		?>
		<div class="wrap ste-admin-dashboard">
			<h1><?php esc_html_e( 'Sidrah Tours Enterprise', 'sidrah-tours-enterprise' ); ?></h1>
			<p><?php esc_html_e( 'Manage Hajj and Umrah packages, bookings, deposits, installments, visas, flights, hotels, transport, customers, and notifications.', 'sidrah-tours-enterprise' ); ?></p>
			<div class="ste-dashboard-cards">
				<?php foreach ( $stats as $label => $count ) : ?>
					<div class="ste-dashboard-card">
						<h2><?php echo esc_html( isset( $count->publish ) ? (int) $count->publish : 0 ); ?></h2>
						<p><?php echo esc_html( ucwords( $label ) ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=ste_tour' ) ); ?>"><?php esc_html_e( 'Add Package', 'sidrah-tours-enterprise' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=ste_booking' ) ); ?>"><?php esc_html_e( 'Manage Bookings', 'sidrah-tours-enterprise' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=sidrah-tours-settings' ) ); ?>"><?php esc_html_e( 'Gateway Settings', 'sidrah-tours-enterprise' ); ?></a>
			</p>
		</div>
		<?php
	}

	/** Renders settings page. */
	public function settings_page() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Sidrah Tours Settings', 'sidrah-tours-enterprise' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'ste_settings' ); ?>
				<table class="form-table" role="presentation">
					<tr><th scope="row"><label for="ste_razorpay_key_id"><?php esc_html_e( 'Razorpay Key ID', 'sidrah-tours-enterprise' ); ?></label></th><td><input class="regular-text" id="ste_razorpay_key_id" name="ste_razorpay_key_id" value="<?php echo esc_attr( get_option( 'ste_razorpay_key_id', '' ) ); ?>" /></td></tr>
					<tr><th scope="row"><label for="ste_razorpay_key_secret"><?php esc_html_e( 'Razorpay Key Secret', 'sidrah-tours-enterprise' ); ?></label></th><td><input class="regular-text" type="password" id="ste_razorpay_key_secret" name="ste_razorpay_key_secret" value="<?php echo esc_attr( get_option( 'ste_razorpay_key_secret', '' ) ); ?>" /></td></tr>
					<tr><th scope="row"><label for="ste_whatsapp_webhook_url"><?php esc_html_e( 'WhatsApp Webhook URL', 'sidrah-tours-enterprise' ); ?></label></th><td><input class="regular-text" type="url" id="ste_whatsapp_webhook_url" name="ste_whatsapp_webhook_url" value="<?php echo esc_url( get_option( 'ste_whatsapp_webhook_url', '' ) ); ?>" /></td></tr>
					<tr><th scope="row"><label for="ste_notification_phone"><?php esc_html_e( 'Admin WhatsApp Number', 'sidrah-tours-enterprise' ); ?></label></th><td><input class="regular-text" id="ste_notification_phone" name="ste_notification_phone" value="<?php echo esc_attr( get_option( 'ste_notification_phone', '' ) ); ?>" /></td></tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
