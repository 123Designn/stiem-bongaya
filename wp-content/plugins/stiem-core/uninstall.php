<?php
/**
 * Pembersihan data plugin STIEM Core saat plugin dihapus (uninstall).
 *
 * Yang dibersihkan:
 * - Opsi pengaturan portal dan opsi versi plugin.
 * - Post meta milik plugin (prefix `_stiem_`).
 * - Capability granular plugin dari seluruh role.
 * - Role khusus plugin (`admin_pustik`, `admin_humas`, `academic_editor`).
 *
 * Yang TIDAK dihapus otomatis:
 * - Konten CPT (program studi, agenda, dosen, pimpinan, publikasi, fasilitas,
 *   kerja sama, slider), post, halaman, dan media. Simpan/ekspor konten
 *   terlebih dahulu bila diperlukan.
 *
 * @package StiemCore
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_uninstall_get_option_names' ) ) {
	/**
	 * Daftar option milik plugin yang harus dihapus.
	 *
	 * @return array<int, string>
	 */
	function stiem_core_uninstall_get_option_names(): array {
		return array(
			'stiem_core_rewrite_version',
			'stiem_core_roles_version',
			'stiem_core_terms_version',
			'stiem_core_accreditation_menu_version',
			'stiem_core_accreditation_groups_version',
			'stiem_homepage_slider_autoplay',
			'stiem_homepage_slider_interval',
			'stiem_homepage_featured_post_id',
			'stiem_homepage_news_count',
			'stiem_homepage_agenda_count',
			'stiem_homepage_programs_count',
			'stiem_homepage_program_ids',
			'stiem_homepage_welcome_page_id',
			'stiem_homepage_welcome_eyebrow',
			'stiem_homepage_quick_links',
			'stiem_pmb_url',
			'stiem_homepage_cta_eyebrow',
			'stiem_homepage_cta_title',
			'stiem_homepage_cta_description',
			'stiem_homepage_cta_primary_label',
			'stiem_homepage_cta_secondary_label',
			'stiem_footer_map',
			'stiem_footer_description',
			'stiem_footer_address',
			'stiem_footer_phone',
			'stiem_footer_email',
			'stiem_footer_copyright',
		);
	}
}

if ( ! function_exists( 'stiem_core_uninstall_get_capabilities' ) ) {
	/**
	 * Daftar capability granular yang ditambahkan plugin ke role.
	 *
	 * @return array<int, string>
	 */
	function stiem_core_uninstall_get_capabilities(): array {
		$capabilities = array( 'stiem_manage_homepage' );

		$bases = array(
			'stiem_academic_items',
			'stiem_content_items',
		);

		$prefixes = array(
			'edit_',
			'edit_others_',
			'edit_published_',
			'edit_private_',
			'publish_',
			'read_private_',
			'delete_',
			'delete_others_',
			'delete_published_',
			'delete_private_',
		);

		foreach ( $bases as $base ) {
			foreach ( $prefixes as $prefix ) {
				$capabilities[] = $prefix . $base;
			}
		}

		return $capabilities;
	}
}

if ( ! function_exists( 'stiem_core_uninstall_site' ) ) {
	/**
	 * Membersihkan data plugin untuk satu situs.
	 *
	 * @return void
	 */
	function stiem_core_uninstall_site(): void {
		global $wpdb;

		foreach ( stiem_core_uninstall_get_option_names() as $option_name ) {
			delete_option( $option_name );
		}

		// Hapus seluruh post meta plugin (field CPT, meta slider, penanda dummy).
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE %s",
				$wpdb->esc_like( '_stiem_' ) . '%'
			)
		);

		// Hapus capability plugin dari role apa pun sebelum role khusus dihapus.
		if ( function_exists( 'wp_roles' ) ) {
			$wp_roles = wp_roles();

			if ( $wp_roles && ! empty( $wp_roles->roles ) && is_array( $wp_roles->roles ) ) {
				foreach ( array_keys( $wp_roles->roles ) as $role_name ) {
					$role = get_role( $role_name );

					if ( ! $role ) {
						continue;
					}

					foreach ( stiem_core_uninstall_get_capabilities() as $capability ) {
						if ( $role->has_cap( $capability ) ) {
							$role->remove_cap( $capability );
						}
					}
				}
			}
		}

		foreach ( array( 'admin_pustik', 'admin_humas', 'academic_editor' ) as $role_slug ) {
			remove_role( $role_slug );
		}
	}
}

if ( is_multisite() && function_exists( 'get_sites' ) && function_exists( 'switch_to_blog' ) ) {
	$stiem_core_site_ids = get_sites(
		array(
			'fields'  => 'ids',
			'number'  => 0,
			'orderby' => 'id',
			'order'   => 'ASC',
		)
	);

	if ( is_array( $stiem_core_site_ids ) ) {
		foreach ( $stiem_core_site_ids as $stiem_core_site_id ) {
			switch_to_blog( (int) $stiem_core_site_id );
			stiem_core_uninstall_site();
			restore_current_blog();
		}
	} else {
		stiem_core_uninstall_site();
	}
} else {
	stiem_core_uninstall_site();
}
