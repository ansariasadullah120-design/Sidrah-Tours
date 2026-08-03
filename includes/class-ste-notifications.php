<?php
/** Notification delivery service. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Notifications {
	public static function email_admin( $subject, $message ) { wp_mail( get_option( 'admin_email' ), sanitize_text_field( $subject ), wp_kses_post( $message ) ); }
	public static function whatsapp( $phone, $message, $context = array() ) { $webhook = get_option( 'ste_whatsapp_webhook_url', '' ); if ( ! $webhook ) { return; } wp_remote_post( esc_url_raw( $webhook ), array( 'timeout' => 15, 'body' => array( 'phone' => sanitize_text_field( $phone ), 'message' => wp_strip_all_tags( $message ), 'context' => wp_json_encode( $context ) ) ) ); }
}
