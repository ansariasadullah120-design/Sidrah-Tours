<?php
/**
 * Booking, installment, payment, and notification services.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Central booking service.
 */
class STE_Bookings {

	const DEPOSIT_AMOUNT = 5000;

	/** Register hooks. */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'handle_booking_submission' ) );
	}

	/**
	 * Creates a booking from sanitized customer input.
	 *
	 * @param array $data Booking data.
	 * @return int|WP_Error
	 */
	public static function create_booking( $data ) {
		$package_id = isset( $data['package_id'] ) ? absint( $data['package_id'] ) : 0;
		$name       = isset( $data['customer_name'] ) ? sanitize_text_field( wp_unslash( $data['customer_name'] ) ) : '';
		$email      = isset( $data['customer_email'] ) ? sanitize_email( wp_unslash( $data['customer_email'] ) ) : '';
		$phone      = isset( $data['customer_phone'] ) ? sanitize_text_field( wp_unslash( $data['customer_phone'] ) ) : '';
		$travellers = isset( $data['travellers'] ) ? max( 1, absint( $data['travellers'] ) ) : 1;

		if ( ! $package_id || 'ste_tour' !== get_post_type( $package_id ) ) {
			return new WP_Error( 'ste_invalid_package', __( 'Please select a valid Hajj or Umrah package.', 'sidrah-tours-enterprise' ) );
		}

		if ( empty( $name ) || empty( $email ) || empty( $phone ) || ! is_email( $email ) ) {
			return new WP_Error( 'ste_invalid_customer', __( 'Please provide a valid name, email, and phone number.', 'sidrah-tours-enterprise' ) );
		}

		$user_id = get_current_user_id();
		if ( ! $user_id ) {
			$user_id = self::get_or_create_customer( $email, $name );
		}

		$booking_uid = ste_generate_uid( 'STB' );
		$booking_id  = wp_insert_post(
			array(
				'post_type'   => 'ste_booking',
				'post_status' => 'publish',
				'post_title'  => sprintf( '%s - %s - %s', $booking_uid, $name, current_time( 'Y-m-d H:i' ) ),
				'post_author' => $user_id,
			)
		);

		if ( is_wp_error( $booking_id ) || ! $booking_id ) {
			return new WP_Error( 'ste_booking_failed', __( 'Unable to create booking. Please try again.', 'sidrah-tours-enterprise' ) );
		}

		$package_price = (float) get_post_meta( $package_id, '_ste_price', true );
		$total_amount  = $package_price > 0 ? $package_price * $travellers : 0;

		update_post_meta( $booking_id, '_ste_booking_uid', $booking_uid );
		update_post_meta( $booking_id, '_ste_package_id', $package_id );
		update_post_meta( $booking_id, '_ste_customer_id', $user_id );
		update_post_meta( $booking_id, '_ste_customer_name', $name );
		update_post_meta( $booking_id, '_ste_customer_email', $email );
		update_post_meta( $booking_id, '_ste_customer_phone', $phone );
		update_post_meta( $booking_id, '_ste_travellers', $travellers );
		update_post_meta( $booking_id, '_ste_total_amount', $total_amount );
		update_post_meta( $booking_id, '_ste_deposit_amount', self::DEPOSIT_AMOUNT );
		update_post_meta( $booking_id, '_ste_amount_paid', 0 );
		update_post_meta( $booking_id, '_ste_booking_status', 'pending_deposit' );
		$installments = self::build_installments( $total_amount, self::DEPOSIT_AMOUNT );
		update_post_meta( $booking_id, '_ste_installments', $installments );
		self::persist_booking_record( $booking_id, $booking_uid, $user_id, $package_id, $travellers, $total_amount, $installments );
		self::add_timeline_event( $booking_id, 'booking_created', __( 'Booking created', 'sidrah-tours-enterprise' ), __( 'Customer booking request was created and is pending deposit.', 'sidrah-tours-enterprise' ) );

		self::send_whatsapp_notification( $booking_id, 'created' );

		return $booking_id;
	}

	/** Handles frontend booking submissions. */
	public static function handle_booking_submission() {
		if ( empty( $_POST['ste_booking_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ste_booking_nonce'] ) ), 'ste_create_booking' ) ) {
			return;
		}

		$result = self::create_booking( $_POST );
		$target = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		$args   = is_wp_error( $result )
			? array( 'ste_error' => rawurlencode( $result->get_error_message() ) )
			: array( 'ste_booking' => absint( $result ) );

		wp_safe_redirect( add_query_arg( $args, $target ) );
		exit;
	}

	/**
	 * Returns bookings visible to the current user.
	 *
	 * @return WP_Query
	 */
	public static function get_customer_bookings() {
		return new WP_Query(
			array(
				'post_type'      => 'ste_booking',
				'post_status'    => 'publish',
				'posts_per_page' => 20,
				'author'         => get_current_user_id(),
			)
		);
	}

	/**
	 * Creates an installment schedule.
	 *
	 * @param float $total_amount   Total booking amount.
	 * @param float $deposit_amount Required deposit.
	 * @return array
	 */
	public static function build_installments( $total_amount, $deposit_amount ) {
		$remaining = max( 0, (float) $total_amount - (float) $deposit_amount );
		$schedule  = array(
			array(
				'label'  => __( 'Booking Deposit', 'sidrah-tours-enterprise' ),
				'amount' => (float) $deposit_amount,
				'status' => 'pending',
			),
		);

		if ( $remaining > 0 ) {
			$part = round( $remaining / 3, 2 );
			for ( $i = 1; $i <= 3; $i++ ) {
				$schedule[] = array(
					'label'  => sprintf( /* translators: %d: installment number. */ __( 'Installment %d', 'sidrah-tours-enterprise' ), $i ),
					'amount' => 3 === $i ? round( $remaining - ( $part * 2 ), 2 ) : $part,
					'status' => 'pending',
				);
			}
		}

		return $schedule;
	}

	/**
	 * Returns a Razorpay payment URL placeholder for the booking.
	 *
	 * @param int $booking_id Booking ID.
	 * @return string
	 */
	public static function get_razorpay_payment_url( $booking_id ) {
		$key_id = get_option( 'ste_razorpay_key_id', '' );
		if ( empty( $key_id ) ) {
			return '';
		}

		return add_query_arg(
			array(
				'booking_id' => absint( $booking_id ),
				'amount'     => self::DEPOSIT_AMOUNT,
			),
			home_url( '/sidrah-razorpay-checkout/' )
		);
	}

	/** Persists normalized booking and installment rows for reporting. */
	private static function persist_booking_record( $booking_id, $booking_uid, $customer_id, $package_id, $travellers, $total_amount, $installments ) {
		global $wpdb;
		$package_type = get_post_meta( $package_id, '_ste_package_type', true );
		$occupancy    = get_post_meta( $package_id, '_ste_default_occupancy', true );
		$wpdb->replace(
			STE_Database::table( 'bookings' ),
			array(
				'id'             => absint( $booking_id ),
				'booking_uid'    => sanitize_text_field( $booking_uid ),
				'customer_id'    => absint( $customer_id ),
				'package_id'     => absint( $package_id ),
				'package_type'   => $package_type ? sanitize_text_field( $package_type ) : 'umrah',
				'occupancy'      => $occupancy ? sanitize_text_field( $occupancy ) : 'quad',
				'travellers'     => absint( $travellers ),
				'status'         => 'pending_deposit',
				'total_amount'   => (float) $total_amount,
				'deposit_amount' => self::DEPOSIT_AMOUNT,
				'amount_paid'    => 0,
				'travel_date'    => get_post_meta( $package_id, '_ste_departure_date', true ),
				'created_at'     => ste_now(),
				'updated_at'     => ste_now(),
			),
			array( '%d', '%s', '%d', '%d', '%s', '%s', '%d', '%s', '%f', '%f', '%f', '%s', '%s', '%s' )
		);

		foreach ( $installments as $installment ) {
			$wpdb->insert(
				STE_Database::table( 'installments' ),
				array(
					'booking_id' => absint( $booking_id ),
					'label'      => sanitize_text_field( $installment['label'] ),
					'amount'     => (float) $installment['amount'],
					'due_date'   => isset( $installment['due_date'] ) ? sanitize_text_field( $installment['due_date'] ) : null,
					'status'     => sanitize_key( $installment['status'] ),
					'created_at' => ste_now(),
				),
				array( '%d', '%s', '%f', '%s', '%s', '%s' )
			);
		}
	}

	/** Adds a booking timeline event. */
	public static function add_timeline_event( $booking_id, $event_type, $title, $details = '' ) {
		global $wpdb;
		$wpdb->insert(
			STE_Database::table( 'timeline' ),
			array(
				'booking_id'  => absint( $booking_id ),
				'event_type'  => sanitize_key( $event_type ),
				'title'       => sanitize_text_field( $title ),
				'details'     => wp_kses_post( $details ),
				'created_by'  => get_current_user_id(),
				'created_at'  => ste_now(),
			),
			array( '%d', '%s', '%s', '%s', '%d', '%s' )
		);
	}

	/** Sends a WhatsApp notification through a configured webhook. */
	public static function send_whatsapp_notification( $booking_id, $event ) {
		$webhook = get_option( 'ste_whatsapp_webhook_url', '' );
		if ( empty( $webhook ) ) {
			return;
		}

		wp_remote_post(
			esc_url_raw( $webhook ),
			array(
				'timeout' => 10,
				'body'    => array(
					'event'      => sanitize_key( $event ),
					'booking_id' => absint( $booking_id ),
					'name'       => get_post_meta( $booking_id, '_ste_customer_name', true ),
					'phone'      => get_post_meta( $booking_id, '_ste_customer_phone', true ),
				),
			)
		);
	}

	/** Gets or creates a customer user. */
	private static function get_or_create_customer( $email, $name ) {
		$user = get_user_by( 'email', $email );
		if ( $user ) {
			return (int) $user->ID;
		}

		$user_id = wp_insert_user(
			array(
				'user_login'   => $email,
				'user_email'   => $email,
				'display_name' => $name,
				'user_pass'    => wp_generate_password( 20, true ),
				'role'         => 'subscriber',
			)
		);

		return is_wp_error( $user_id ) ? 0 : (int) $user_id;
	}
}
