<?php
/** Helper functions. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function ste_format_money( $amount ) { return '₹' . number_format_i18n( (float) $amount, 2 ); }
function ste_now() { return current_time( 'mysql' ); }
function ste_generate_uid( $prefix ) { return strtoupper( sanitize_key( $prefix ) ) . '-' . gmdate( 'Ymd' ) . '-' . wp_generate_password( 8, false, false ); }
