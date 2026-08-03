<?php
/** Security helpers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Security {
	public static function verify_nonce( $field, $action ) {
		return ! empty( $_REQUEST[ $field ] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST[ $field ] ) ), $action );
	}
	public static function require_capability( $capability = 'manage_options' ) {
		if ( ! current_user_can( $capability ) ) { wp_die( esc_html__( 'You are not allowed to access this page.', 'sidrah-tours-enterprise' ) ); }
	}
	public static function clean_key( $value ) { return sanitize_key( wp_unslash( $value ) ); }
	public static function clean_text( $value ) { return sanitize_text_field( wp_unslash( $value ) ); }
	public static function clean_email( $value ) { return sanitize_email( wp_unslash( $value ) ); }
	public static function clean_money( $value ) { return round( max( 0, (float) wp_unslash( $value ) ), 2 ); }
}
