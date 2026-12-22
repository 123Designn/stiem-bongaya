<?php
/**
 * Registrasi dan pemuatan aset frontend theme.
 *
 * Semua aset dimuat secara lokal agar theme tetap portabel tanpa CDN.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_bongaya_asset_version' ) ) {
	/**
	 * Mendapatkan versi aset berdasarkan waktu modifikasi file.
	 *
	 * @param string $relative_path Path relatif terhadap folder theme.
	 * @return string
	 */
	function stiem_bongaya_asset_version( string $relative_path ): string {
		$file = STIEM_BONGAYA_DIR . '/' . ltrim( $relative_path, '/' );

		if ( file_exists( $file ) ) {
			return (string) filemtime( $file );
		}

		return STIEM_BONGAYA_VERSION;
	}
}

if ( ! function_exists( 'stiem_bongaya_enqueue_assets' ) ) {
	/**
	 * Memuat CSS dan JavaScript theme di frontend.
	 *
	 * @return void
	 */
	function stiem_bongaya_enqueue_assets(): void {
		wp_enqueue_style(
			'stiem-bongaya-bootstrap',
			STIEM_BONGAYA_URI . '/assets/vendor/bootstrap/bootstrap.min.css',
			array(),
			STIEM_BONGAYA_BOOTSTRAP_VERSION
		);

		wp_enqueue_style(
			'stiem-bongaya-style',
			get_stylesheet_uri(),
			array( 'stiem-bongaya-bootstrap' ),
			stiem_bongaya_asset_version( 'style.css' )
		);

		wp_enqueue_style(
			'stiem-bongaya-theme',
			STIEM_BONGAYA_URI . '/assets/css/theme.css',
			array( 'stiem-bongaya-style' ),
			stiem_bongaya_asset_version( 'assets/css/theme.css' )
		);

		wp_enqueue_script(
			'stiem-bongaya-bootstrap',
			STIEM_BONGAYA_URI . '/assets/vendor/bootstrap/bootstrap.bundle.min.js',
			array(),
			STIEM_BONGAYA_BOOTSTRAP_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_enqueue_script(
			'stiem-bongaya-main',
			STIEM_BONGAYA_URI . '/assets/js/main.js',
			array( 'stiem-bongaya-bootstrap' ),
			stiem_bongaya_asset_version( 'assets/js/main.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'stiem_bongaya_enqueue_assets' );
