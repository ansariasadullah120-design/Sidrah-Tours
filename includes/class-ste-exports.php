<?php
/**
 * Report export handlers.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Exports operational reports. */
class STE_Exports {
	/** Register hooks. */
	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'maybe_export' ) );
	}

	/** Export CSV reports from admin screens. */
	public static function maybe_export() {
		if ( empty( $_GET['ste_export'] ) ) {
			return;
		}

		STE_Security::require_capability();
		if ( empty( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'ste_export_reports' ) ) {
			wp_die( esc_html__( 'Invalid export request.', 'sidrah-tours-enterprise' ) );
		}

		$type = sanitize_key( wp_unslash( $_GET['ste_export'] ) );
		if ( 'csv' !== $type ) {
			wp_die( esc_html__( 'PDF export requires the Phase 2 PDF renderer.', 'sidrah-tours-enterprise' ) );
		}

		global $wpdb;
		$rows = $wpdb->get_results( 'SELECT booking_uid, customer_id, package_id, status, total_amount, amount_paid, travel_date, created_at FROM ' . STE_Database::table( 'bookings' ) . ' ORDER BY created_at DESC', ARRAY_A );

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=sidrah-bookings-report.csv' );
		$output = fopen( 'php://output', 'w' );
		fputcsv( $output, array( 'Booking ID', 'Customer ID', 'Package ID', 'Status', 'Total', 'Paid', 'Travel Date', 'Created' ) );
		foreach ( $rows as $row ) {
			fputcsv( $output, $row );
		}
		fclose( $output );
		exit;
	}
}
