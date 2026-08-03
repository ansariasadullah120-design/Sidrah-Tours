<?php
/**
 * Customer document management.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Handles secure uploads and verification state. */
class STE_Documents {
	/** Allowed document types. */
	const TYPES = array( 'passport', 'visa_copy', 'photo', 'aadhaar', 'pan', 'medical', 'vaccination' );

	/** Register hooks. */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'handle_upload' ) );
	}

	/** Handle customer document uploads. */
	public static function handle_upload() {
		if ( empty( $_POST['ste_document_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ste_document_nonce'] ) ), 'ste_upload_document' ) ) {
			return;
		}

		if ( ! is_user_logged_in() ) {
			wp_safe_redirect( wp_login_url( wp_get_referer() ) );
			exit;
		}

		$type       = isset( $_POST['document_type'] ) ? sanitize_key( wp_unslash( $_POST['document_type'] ) ) : '';
		$booking_id = isset( $_POST['booking_id'] ) ? absint( $_POST['booking_id'] ) : 0;

		if ( ! in_array( $type, self::TYPES, true ) || empty( $_FILES['document_file']['name'] ) ) {
			wp_safe_redirect( add_query_arg( 'ste_error', rawurlencode( __( 'Please choose a valid document file.', 'sidrah-tours-enterprise' ) ), wp_get_referer() ) );
			exit;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$attachment_id = media_handle_upload( 'document_file', 0 );
		if ( is_wp_error( $attachment_id ) ) {
			wp_safe_redirect( add_query_arg( 'ste_error', rawurlencode( $attachment_id->get_error_message() ), wp_get_referer() ) );
			exit;
		}

		self::create_document( get_current_user_id(), $booking_id, $type, $attachment_id );
		wp_safe_redirect( add_query_arg( 'ste_document', 'uploaded', wp_get_referer() ) );
		exit;
	}

	/** Create a document row. */
	public static function create_document( $customer_id, $booking_id, $type, $attachment_id ) {
		global $wpdb;

		$wpdb->insert(
			STE_Database::table( 'documents' ),
			array(
				'customer_id'   => absint( $customer_id ),
				'booking_id'    => $booking_id ? absint( $booking_id ) : null,
				'document_type' => sanitize_key( $type ),
				'attachment_id' => absint( $attachment_id ),
				'status'        => 'pending',
				'created_at'    => ste_now(),
			),
			array( '%d', '%d', '%s', '%d', '%s', '%s' )
		);

		return (int) $wpdb->insert_id;
	}

	/** Return current user documents. */
	public static function get_user_documents( $user_id ) {
		global $wpdb;

		return $wpdb->get_results(
			$wpdb->prepare(
				'SELECT * FROM ' . STE_Database::table( 'documents' ) . ' WHERE customer_id = %d ORDER BY created_at DESC',
				absint( $user_id )
			)
		);
	}
}
