<?php
/**
 * REST API endpoints for Sidrah Tours Enterprise.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Registers secure REST API routes. */
class STE_REST_API {

	/** Register hooks. */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
	}

	/** Registers REST routes. */
	public static function register_routes() {
		register_rest_route(
			'sidrah-tours/v1',
			'/packages',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_packages' ),
				'permission_callback' => '__return_true',
			)
		);

		register_rest_route(
			'sidrah-tours/v1',
			'/bookings',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'create_booking' ),
				'permission_callback' => array( __CLASS__, 'can_create_booking' ),
			)
		);

		register_rest_route(
			'sidrah-tours/v1',
			'/bookings/me',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_my_bookings' ),
				'permission_callback' => 'is_user_logged_in',
			)
		);

		register_rest_route(
			'sidrah-tours/v1',
			'/dashboard',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_dashboard' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);

		register_rest_route(
			'sidrah-tours/v1',
			'/customers',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'get_customers' ),
				'permission_callback' => array( __CLASS__, 'can_manage' ),
			)
		);
	}

	/** Returns published packages. */
	public static function get_packages() {
		$query = new WP_Query(
			array(
				'post_type'      => 'ste_tour',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
			)
		);

		$packages = array();
		foreach ( $query->posts as $post ) {
			$packages[] = array(
				'id'             => $post->ID,
				'title'          => get_the_title( $post ),
				'link'           => get_permalink( $post ),
				'price'          => get_post_meta( $post->ID, '_ste_price', true ),
				'departure_date' => get_post_meta( $post->ID, '_ste_departure_date', true ),
				'duration'       => get_post_meta( $post->ID, '_ste_duration', true ),
			);
		}

		return rest_ensure_response( $packages );
	}

	/** Creates a booking through REST. */
	public static function create_booking( WP_REST_Request $request ) {
		$result = STE_Bookings::create_booking( $request->get_params() );
		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return rest_ensure_response(
			array(
				'booking_id'  => $result,
				'status'      => get_post_meta( $result, '_ste_booking_status', true ),
				'deposit_due' => STE_Bookings::DEPOSIT_AMOUNT,
			)
		);
	}

	/** Returns the current customer's bookings. */
	public static function get_my_bookings() {
		$query    = STE_Bookings::get_customer_bookings();
		$bookings = array();

		foreach ( $query->posts as $post ) {
			$bookings[] = array(
				'id'      => $post->ID,
				'package' => get_the_title( (int) get_post_meta( $post->ID, '_ste_package_id', true ) ),
				'status'  => get_post_meta( $post->ID, '_ste_booking_status', true ),
				'paid'    => get_post_meta( $post->ID, '_ste_amount_paid', true ),
				'total'   => get_post_meta( $post->ID, '_ste_total_amount', true ),
			);
		}

		return rest_ensure_response( $bookings );
	}

	/** Returns admin dashboard statistics for apps. */
	public static function get_dashboard() {
		return rest_ensure_response( STE_Reports::stats() );
	}

	/** Returns CRM customers for admin apps. */
	public static function get_customers( WP_REST_Request $request ) {
		$term = $request->get_param( 'search' );
		return rest_ensure_response( STE_Customers::search( $term ? $term : '', 50 ) );
	}

	/** Admin REST permission. */
	public static function can_manage() {
		return current_user_can( 'manage_options' );
	}

	/** Allows logged-in users or valid nonce requests to create bookings. */
	public static function can_create_booking( WP_REST_Request $request ) {
		if ( is_user_logged_in() ) {
			return true;
		}

		$nonce = $request->get_header( 'X-WP-Nonce' );
		return (bool) wp_verify_nonce( $nonce, 'wp_rest' );
	}
}
