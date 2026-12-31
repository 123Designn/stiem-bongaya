<?php
/**
 * Bootstrap plugin STIEM Core: memuat text domain dan modul-modul plugin.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once STIEM_CORE_DIR . 'includes/helpers.php';

if ( ! function_exists( 'stiem_core_load_textdomain' ) ) {
	/**
	 * Memuat terjemahan plugin dari folder languages.
	 *
	 * @return void
	 */
	function stiem_core_load_textdomain(): void {
		load_plugin_textdomain(
			'stiem-core',
			false,
			dirname( STIEM_CORE_BASENAME ) . '/languages'
		);
	}
}
add_action( 'init', 'stiem_core_load_textdomain', 0 );

if ( ! function_exists( 'stiem_core_get_module_files' ) ) {
	/**
	 * Daftar file modul yang dimuat plugin.
	 *
	 * Modul ditambahkan bertahap sesuai fase pengembangan. Daftar ini dapat
	 * difilter oleh plugin lain melalui hook `stiem_core_module_files`.
	 *
	 * @return array<int, string> Path relatif terhadap folder includes/.
	 */
	function stiem_core_get_module_files(): array {
		$modules = apply_filters(
			'stiem_core_module_files',
			array(
				'post-types/program-studi.php',
				'post-types/agenda.php',
				'post-types/dosen.php',
				'post-types/pimpinan.php',
				'post-types/publikasi.php',
				'post-types/fasilitas.php',
				'post-types/kerja-sama.php',
				'post-types/slider.php',
				'post-types/akreditasi.php',
				'roles/roles.php',
				'taxonomies/default-post-categories.php',
				'taxonomies/accreditation-groups.php',
				'fields/meta-fields.php',
				'settings/settings.php',
				'settings/admin-page.php',
				'blocks/blocks.php',
			)
		);

		if ( ! is_array( $modules ) ) {
			return array();
		}

		$modules = array_filter(
			$modules,
			static function ( $module ): bool {
				return is_string( $module ) && '' !== trim( $module );
			}
		);

		return array_values( $modules );
	}
}

if ( ! function_exists( 'stiem_core_load_modules' ) ) {
	/**
	 * Memuat seluruh modul plugin yang tersedia.
	 *
	 * @return void
	 */
	function stiem_core_load_modules(): void {
		foreach ( stiem_core_get_module_files() as $module ) {
			$module_file = STIEM_CORE_DIR . 'includes/' . ltrim( $module, '/\\' );

			if ( is_readable( $module_file ) ) {
				require_once $module_file;
			}
		}

		/**
		 * Dipicu setelah modul inti selesai dimuat.
		 */
		do_action( 'stiem_core_loaded' );
	}
}
stiem_core_load_modules();

if ( ! function_exists( 'stiem_core_maybe_flush_rewrite_rules' ) ) {
	/**
	 * Memperbarui rewrite rules sekali setelah plugin aktif atau versi berubah.
	 *
	 * Dijalankan pada prioritas 99 agar seluruh CPT sudah terdaftar lebih dulu.
	 *
	 * @return void
	 */
	function stiem_core_maybe_flush_rewrite_rules(): void {
		$rewrite_version = get_option( 'stiem_core_rewrite_version', '' );

		if ( STIEM_CORE_VERSION === $rewrite_version ) {
			return;
		}

		flush_rewrite_rules( false );
		update_option( 'stiem_core_rewrite_version', STIEM_CORE_VERSION );
	}
}
add_action( 'init', 'stiem_core_maybe_flush_rewrite_rules', 99 );

if ( ! function_exists( 'stiem_core_activate' ) ) {
	/**
	 * Dipanggil saat plugin diaktifkan.
	 *
	 * Menandai agar rewrite rules diperbarui pada permintaan berikutnya.
	 *
	 * @return void
	 */
	function stiem_core_activate(): void {
		foreach ( array(
			'stiem_core_rewrite_version',
			'stiem_core_roles_version',
			'stiem_core_terms_version',
		) as $version_option ) {
			delete_option( $version_option );
		}
	}
}
register_activation_hook( STIEM_CORE_FILE, 'stiem_core_activate' );
