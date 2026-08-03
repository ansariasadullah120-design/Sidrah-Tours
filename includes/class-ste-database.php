<?php
/**
 * Database manager.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Enterprise database tables. */
class STE_Database {
	/** Schema version. */
	const VERSION = '1.0.0';

	/** Return table name. */
	public static function table( $name ) {
		global $wpdb;
		return $wpdb->prefix . 'ste_' . sanitize_key( $name );
	}

	/** Create/upgrade tables. */
	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$charset = $wpdb->get_charset_collate();

		$sql = array(
			"CREATE TABLE " . self::table( 'customers' ) . " (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				customer_uid VARCHAR(40) NOT NULL,
				user_id BIGINT UNSIGNED NULL,
				full_name VARCHAR(190) NOT NULL,
				email VARCHAR(190) NOT NULL,
				phone VARCHAR(60) NOT NULL,
				passport_number VARCHAR(80) DEFAULT '',
				passport_expiry DATE NULL,
				aadhaar_number VARCHAR(30) DEFAULT '',
				pan_number VARCHAR(30) DEFAULT '',
				notes LONGTEXT NULL,
				created_at DATETIME NOT NULL,
				updated_at DATETIME NOT NULL,
				PRIMARY KEY (id), UNIQUE KEY customer_uid (customer_uid), KEY email (email), KEY phone (phone), KEY user_id (user_id)
			) $charset;",
			"CREATE TABLE " . self::table( 'bookings' ) . " (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				booking_uid VARCHAR(40) NOT NULL,
				customer_id BIGINT UNSIGNED NOT NULL,
				package_id BIGINT UNSIGNED NOT NULL,
				package_type VARCHAR(40) NOT NULL,
				occupancy VARCHAR(20) NOT NULL,
				travellers INT UNSIGNED NOT NULL DEFAULT 1,
				status VARCHAR(40) NOT NULL DEFAULT 'pending_deposit',
				visa_status VARCHAR(40) NOT NULL DEFAULT 'not_started',
				flight_status VARCHAR(40) NOT NULL DEFAULT 'not_started',
				hotel_status VARCHAR(40) NOT NULL DEFAULT 'not_started',
				transport_status VARCHAR(40) NOT NULL DEFAULT 'not_started',
				gift_status VARCHAR(40) NOT NULL DEFAULT 'eligible',
				document_status VARCHAR(40) NOT NULL DEFAULT 'pending',
				total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
				deposit_amount DECIMAL(12,2) NOT NULL DEFAULT 5000,
				amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0,
				travel_date DATE NULL,
				created_at DATETIME NOT NULL,
				updated_at DATETIME NOT NULL,
				PRIMARY KEY (id), UNIQUE KEY booking_uid (booking_uid), KEY customer_id (customer_id), KEY package_id (package_id), KEY status (status), KEY travel_date (travel_date)
			) $charset;",
			"CREATE TABLE " . self::table( 'payments' ) . " (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				booking_id BIGINT UNSIGNED NOT NULL,
				payment_uid VARCHAR(40) NOT NULL,
				gateway VARCHAR(40) NOT NULL DEFAULT 'razorpay',
				gateway_order_id VARCHAR(190) DEFAULT '',
				gateway_payment_id VARCHAR(190) DEFAULT '',
				amount DECIMAL(12,2) NOT NULL,
				currency VARCHAR(10) NOT NULL DEFAULT 'INR',
				status VARCHAR(40) NOT NULL DEFAULT 'pending',
				method VARCHAR(40) DEFAULT '',
				paid_at DATETIME NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id), UNIQUE KEY payment_uid (payment_uid), KEY booking_id (booking_id), KEY status (status)
			) $charset;",
			"CREATE TABLE " . self::table( 'installments' ) . " (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				booking_id BIGINT UNSIGNED NOT NULL,
				label VARCHAR(120) NOT NULL,
				amount DECIMAL(12,2) NOT NULL,
				due_date DATE NULL,
				status VARCHAR(40) NOT NULL DEFAULT 'pending',
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id), KEY booking_id (booking_id), KEY status (status), KEY due_date (due_date)
			) $charset;",
			"CREATE TABLE " . self::table( 'documents' ) . " (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				customer_id BIGINT UNSIGNED NOT NULL,
				booking_id BIGINT UNSIGNED NULL,
				document_type VARCHAR(60) NOT NULL,
				attachment_id BIGINT UNSIGNED NULL,
				status VARCHAR(40) NOT NULL DEFAULT 'pending',
				verified_by BIGINT UNSIGNED NULL,
				verified_at DATETIME NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id), KEY customer_id (customer_id), KEY booking_id (booking_id), KEY document_type (document_type), KEY status (status)
			) $charset;",
			"CREATE TABLE " . self::table( 'timeline' ) . " (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				booking_id BIGINT UNSIGNED NOT NULL,
				event_type VARCHAR(60) NOT NULL,
				title VARCHAR(190) NOT NULL,
				details LONGTEXT NULL,
				created_by BIGINT UNSIGNED NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id), KEY booking_id (booking_id), KEY event_type (event_type)
			) $charset;",
		);

		foreach ( $sql as $statement ) {
			dbDelta( $statement );
		}

		update_option( 'ste_database_version', self::VERSION );
	}
}
