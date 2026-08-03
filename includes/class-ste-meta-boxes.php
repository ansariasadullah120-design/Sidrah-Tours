<?php
/**
 * Meta boxes for enterprise records.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Adds package and booking meta boxes. */
class STE_Meta_Boxes {

	/** Register hooks. */
	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta' ) );
	}

	/** Adds meta boxes. */
	public static function add_meta_boxes() {
		add_meta_box( 'ste_package_details', __( 'Package Details', 'sidrah-tours-enterprise' ), array( __CLASS__, 'render_package_details' ), 'ste_tour', 'normal', 'high' );
		add_meta_box( 'ste_booking_details', __( 'Booking Details', 'sidrah-tours-enterprise' ), array( __CLASS__, 'render_booking_details' ), 'ste_booking', 'normal', 'high' );
	}

	/** Renders package fields. */
	public static function render_package_details( $post ) {
		wp_nonce_field( 'ste_save_meta', 'ste_meta_nonce' );
		$fields = self::package_fields();
		echo '<div class="ste-fields">';
		foreach ( $fields as $key => $label ) {
			$value = get_post_meta( $post->ID, $key, true );
			echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br />';
			echo '<input class="widefat" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" /></p>';
		}
		echo '</div>';
	}

	/** Renders booking fields. */
	public static function render_booking_details( $post ) {
		wp_nonce_field( 'ste_save_meta', 'ste_meta_nonce' );
		$fields = self::booking_fields();
		echo '<div class="ste-fields">';
		foreach ( $fields as $key => $label ) {
			$value = get_post_meta( $post->ID, $key, true );
			echo '<p><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $label ) . '</strong></label><br />';
			echo '<input class="widefat" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" /></p>';
		}
		echo '</div>';
	}

	/** Saves meta values. */
	public static function save_meta( $post_id ) {
		if ( empty( $_POST['ste_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ste_meta_nonce'] ) ), 'ste_save_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$fields = array_merge( self::package_fields(), self::booking_fields() );
		foreach ( array_keys( $fields ) as $key ) {
			if ( isset( $_POST[ $key ] ) ) {
				update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
			}
		}
	}

	/** Package field definitions. */
	private static function package_fields() {
		return array(
			'_ste_package_type'   => __( 'Package Type (Hajj/Umrah)', 'sidrah-tours-enterprise' ),
			'_ste_price'          => __( 'Price Per Traveller (INR)', 'sidrah-tours-enterprise' ),
			'_ste_departure_date' => __( 'Departure Date', 'sidrah-tours-enterprise' ),
			'_ste_duration'       => __( 'Duration', 'sidrah-tours-enterprise' ),
			'_ste_hotel'          => __( 'Hotel', 'sidrah-tours-enterprise' ),
			'_ste_flight'         => __( 'Flight', 'sidrah-tours-enterprise' ),
			'_ste_transport'      => __( 'Transport', 'sidrah-tours-enterprise' ),
			'_ste_visa_notes'     => __( 'Visa Notes', 'sidrah-tours-enterprise' ),
			'_ste_single_price'   => __( 'Single Occupancy Price', 'sidrah-tours-enterprise' ),
			'_ste_double_price'   => __( 'Double Occupancy Price', 'sidrah-tours-enterprise' ),
			'_ste_triple_price'   => __( 'Triple Occupancy Price', 'sidrah-tours-enterprise' ),
			'_ste_quad_price'     => __( 'Quad Occupancy Price', 'sidrah-tours-enterprise' ),
			'_ste_meals'          => __( 'Meals', 'sidrah-tours-enterprise' ),
			'_ste_haram_distance' => __( 'Distance from Haram', 'sidrah-tours-enterprise' ),
			'_ste_gallery_ids'    => __( 'Gallery Attachment IDs', 'sidrah-tours-enterprise' ),
		);
	}

	/** Booking field definitions. */
	private static function booking_fields() {
		return array(
			'_ste_booking_status' => __( 'Booking Status', 'sidrah-tours-enterprise' ),
			'_ste_customer_name'  => __( 'Customer Name', 'sidrah-tours-enterprise' ),
			'_ste_customer_email' => __( 'Customer Email', 'sidrah-tours-enterprise' ),
			'_ste_customer_phone' => __( 'Customer Phone', 'sidrah-tours-enterprise' ),
			'_ste_total_amount'   => __( 'Total Amount', 'sidrah-tours-enterprise' ),
			'_ste_amount_paid'      => __( 'Amount Paid', 'sidrah-tours-enterprise' ),
			'_ste_visa_status'      => __( 'Visa Status', 'sidrah-tours-enterprise' ),
			'_ste_flight_status'    => __( 'Flight Status', 'sidrah-tours-enterprise' ),
			'_ste_hotel_status'     => __( 'Hotel Status', 'sidrah-tours-enterprise' ),
			'_ste_transport_status' => __( 'Transport Status', 'sidrah-tours-enterprise' ),
			'_ste_gift_status'      => __( 'Gift Status', 'sidrah-tours-enterprise' ),
			'_ste_document_status'  => __( 'Document Status', 'sidrah-tours-enterprise' ),
		);
	}
}
