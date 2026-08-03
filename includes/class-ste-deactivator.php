<?php
/** Deactivation routine. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class STE_Deactivator { public static function deactivate() { flush_rewrite_rules(); } }
