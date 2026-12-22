<?php
/**
 * Pengaturan dasar theme.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_bongaya_setup' ) ) {
	/**
	 * Mendaftarkan dukungan fitur WordPress untuk theme.
	 *
	 * @return void
	 */
	function stiem_bongaya_setup(): void {
		load_theme_textdomain( 'stiem-bongaya', STIEM_BONGAYA_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 240,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'customize-selective-refresh-widgets' );

		$GLOBALS['content_width'] = 1320;
	}
}
add_action( 'after_setup_theme', 'stiem_bongaya_setup' );
