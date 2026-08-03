<?php
/** Reporting service. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Reports {
	public static function stats() { global $wpdb; return array( 'revenue' => (float) $wpdb->get_var( "SELECT COALESCE(SUM(amount),0) FROM " . STE_Database::table( 'payments' ) . " WHERE status='paid'" ), 'pending_payments' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . STE_Database::table( 'payments' ) . " WHERE status='pending'" ), 'pending_installments' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . STE_Database::table( 'installments' ) . " WHERE status='pending'" ), 'upcoming_travel' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . STE_Database::table( 'bookings' ) . " WHERE travel_date >= CURDATE()" ) ); }
	public static function latest_payments( $limit = 5 ) { global $wpdb; return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . STE_Database::table( 'payments' ) . ' ORDER BY created_at DESC LIMIT %d', absint( $limit ) ) ); }
}
