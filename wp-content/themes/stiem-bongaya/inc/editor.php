<?php
/**
 * Dukungan editor Gutenberg.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_bongaya_editor_setup' ) ) {
	/**
	 * Menyiapkan editor style agar tampilan editor mendekati frontend.
	 *
	 * @return void
	 */
	function stiem_bongaya_editor_setup(): void {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/editor.css' );
	}
}
add_action( 'after_setup_theme', 'stiem_bongaya_editor_setup' );
