<?php
/** Activation routine. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Activator {
	public static function activate() {
		STE_Database::install();
		STE_Post_Types::register();
		flush_rewrite_rules();
	}
}
