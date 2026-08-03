<?php
/**
 * Registers plugin content types.
 *
 * @package Sidrah_Tours_Enterprise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post type registration for Sidrah Tours Enterprise.
 */
class STE_Post_Types {

	/**
	 * Hooks post type registration into WordPress.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Registers all enterprise post types.
	 */
	public static function register() {
		self::register_tours();
		self::register_operational_post_type( 'ste_visa', __( 'Visa Applications', 'sidrah-tours-enterprise' ), __( 'Visa Application', 'sidrah-tours-enterprise' ), 'dashicons-media-document' );
		self::register_operational_post_type( 'ste_flight', __( 'Flights', 'sidrah-tours-enterprise' ), __( 'Flight', 'sidrah-tours-enterprise' ), 'dashicons-airplane' );
		self::register_operational_post_type( 'ste_hotel', __( 'Hotels', 'sidrah-tours-enterprise' ), __( 'Hotel', 'sidrah-tours-enterprise' ), 'dashicons-building' );
		self::register_operational_post_type( 'ste_transport', __( 'Transport', 'sidrah-tours-enterprise' ), __( 'Transport', 'sidrah-tours-enterprise' ), 'dashicons-car' );
		self::register_operational_post_type( 'ste_booking', __( 'Bookings', 'sidrah-tours-enterprise' ), __( 'Booking', 'sidrah-tours-enterprise' ), 'dashicons-clipboard', false );
	}

	/**
	 * Registers the tour package post type.
	 */
	private static function register_tours() {
		$labels = array(
			'name'               => __( 'Hajj & Umrah Packages', 'sidrah-tours-enterprise' ),
			'singular_name'      => __( 'Tour Package', 'sidrah-tours-enterprise' ),
			'menu_name'          => __( 'Tour Packages', 'sidrah-tours-enterprise' ),
			'add_new'            => __( 'Add New', 'sidrah-tours-enterprise' ),
			'add_new_item'       => __( 'Add New Tour Package', 'sidrah-tours-enterprise' ),
			'edit_item'          => __( 'Edit Tour Package', 'sidrah-tours-enterprise' ),
			'new_item'           => __( 'New Tour Package', 'sidrah-tours-enterprise' ),
			'view_item'          => __( 'View Tour Package', 'sidrah-tours-enterprise' ),
			'search_items'       => __( 'Search Tour Packages', 'sidrah-tours-enterprise' ),
			'not_found'          => __( 'No tour packages found.', 'sidrah-tours-enterprise' ),
			'not_found_in_trash' => __( 'No tour packages found in Trash.', 'sidrah-tours-enterprise' ),
		);

		$args = array(
			'labels'       => $labels,
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-airplane',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'tour-packages' ),
		);

		register_post_type( 'ste_tour', $args );
	}

	/**
	 * Registers back-office post types.
	 *
	 * @param string $post_type Post type key.
	 * @param string $plural    Plural label.
	 * @param string $singular  Singular label.
	 * @param string $icon      Dashicon slug.
	 * @param bool   $public    Whether frontend routes should be public.
	 */
	private static function register_operational_post_type( $post_type, $plural, $singular, $icon, $public = true ) {
		$labels = array(
			'name'          => $plural,
			'singular_name' => $singular,
			'menu_name'     => $plural,
			'add_new_item'  => sprintf( /* translators: %s: singular post type label. */ __( 'Add New %s', 'sidrah-tours-enterprise' ), $singular ),
			'edit_item'     => sprintf( /* translators: %s: singular post type label. */ __( 'Edit %s', 'sidrah-tours-enterprise' ), $singular ),
			'view_item'     => sprintf( /* translators: %s: singular post type label. */ __( 'View %s', 'sidrah-tours-enterprise' ), $singular ),
			'search_items'  => sprintf( /* translators: %s: plural post type label. */ __( 'Search %s', 'sidrah-tours-enterprise' ), $plural ),
		);

		register_post_type(
			$post_type,
			array(
				'labels'       => $labels,
				'public'       => $public,
				'show_ui'      => true,
				'show_in_menu' => 'sidrah-tours',
				'show_in_rest' => true,
				'menu_icon'    => $icon,
				'supports'     => array( 'title', 'editor', 'custom-fields' ),
			)
		);
	}
}
