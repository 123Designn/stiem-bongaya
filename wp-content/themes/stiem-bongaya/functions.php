<?php
/**
 * Theme bootstrap untuk theme STIEM Bongaya.
 *
 * File ini hanya memuat modul-modul di folder inc/.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'STIEM_BONGAYA_VERSION' ) ) {
	define( 'STIEM_BONGAYA_VERSION', '0.1.0' );
}

if ( ! defined( 'STIEM_BONGAYA_DIR' ) ) {
	define( 'STIEM_BONGAYA_DIR', get_template_directory() );
}

if ( ! defined( 'STIEM_BONGAYA_URI' ) ) {
	define( 'STIEM_BONGAYA_URI', get_template_directory_uri() );
}

if ( ! defined( 'STIEM_BONGAYA_BOOTSTRAP_VERSION' ) ) {
	define( 'STIEM_BONGAYA_BOOTSTRAP_VERSION', '5.3.9' );
}

require_once STIEM_BONGAYA_DIR . '/inc/setup.php';
require_once STIEM_BONGAYA_DIR . '/inc/enqueue.php';
require_once STIEM_BONGAYA_DIR . '/inc/menus.php';
require_once STIEM_BONGAYA_DIR . '/inc/editor.php';
require_once STIEM_BONGAYA_DIR . '/inc/template-tags.php';
