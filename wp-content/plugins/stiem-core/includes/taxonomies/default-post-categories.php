<?php
/**
 * Kategori bawaan untuk Berita dan Pengumuman.
 *
 * Berita dan Pengumuman memakai post type `post` dan taxonomy `category`
 * bawaan WordPress agar fleksibel dan tetap kompatibel dengan fitur inti.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_ensure_default_post_categories' ) ) {
	/**
	 * Memastikan kategori Berita dan Pengumuman tersedia.
	 *
	 * Dijalankan sekali per versi plugin; term yang sudah ada tidak diubah.
	 *
	 * @return void
	 */
	function stiem_core_ensure_default_post_categories(): void {
		if ( STIEM_CORE_VERSION === get_option( 'stiem_core_terms_version', '' ) ) {
			return;
		}

		$categories = apply_filters(
			'stiem_core_default_post_categories',
			array(
				'berita'     => __( 'Berita', 'stiem-core' ),
				'pengumuman' => __( 'Pengumuman', 'stiem-core' ),
			)
		);

		if ( is_array( $categories ) ) {
			foreach ( $categories as $slug => $name ) {
				if ( term_exists( $slug, 'category' ) ) {
					continue;
				}

				$result = wp_insert_term(
					wp_strip_all_tags( (string) $name ),
					'category',
					array( 'slug' => sanitize_title( (string) $slug ) )
				);

				if ( is_wp_error( $result ) && 'term_exists' !== $result->get_error_code() ) {
					continue;
				}
			}
		}

		update_option( 'stiem_core_terms_version', STIEM_CORE_VERSION );
	}
}
add_action( 'init', 'stiem_core_ensure_default_post_categories', 21 );
