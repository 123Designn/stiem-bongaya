<?php
/**
 * Plugin Name: STIEM Core
 * Plugin URI: https://github.com/123Designn/web-informasi
 * Description: Fitur inti institusi STIEM Bongaya: custom post type, taxonomy, peran, metadata, pengaturan situs, dan fitur yang tetap berjalan walau theme diganti.
 * Version: 0.11.1
 * Requires at least: 7.2
 * Requires PHP: 7.4
 * Author: Tim Website STIEM Bongaya
 * Author URI: https://github.com/123Designn/web-informasi
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: stiem-core
 * Domain Path: /languages
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'STIEM_CORE_VERSION' ) ) {
	define( 'STIEM_CORE_VERSION', '0.11.1' );
}

if ( ! defined( 'STIEM_CORE_FILE' ) ) {
	define( 'STIEM_CORE_FILE', __FILE__ );
}

if ( ! defined( 'STIEM_CORE_DIR' ) ) {
	define( 'STIEM_CORE_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'STIEM_CORE_URI' ) ) {
	define( 'STIEM_CORE_URI', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'STIEM_CORE_BASENAME' ) ) {
	define( 'STIEM_CORE_BASENAME', plugin_basename( __FILE__ ) );
}

require_once STIEM_CORE_DIR . 'includes/bootstrap.php';
