<?php
/**
 * Helper umum plugin STIEM Core.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_get_group_capability_type' ) ) {
	/**
	 * Mendapatkan tipe capability untuk kelompok CPT.
	 *
	 * @param string $group Kelompok capability: `academic` atau `content`.
	 * @return array{0: string, 1: string} Pasangan [singular, plural].
	 */
	function stiem_core_get_group_capability_type( string $group ): array {
		$types = array(
			'academic' => array( 'stiem_academic_item', 'stiem_academic_items' ),
			'content'  => array( 'stiem_content_item', 'stiem_content_items' ),
		);

		$key = isset( $types[ $group ] ) ? $group : 'content';

		return $types[ $key ];
	}
}

if ( ! function_exists( 'stiem_core_get_group_capabilities' ) ) {
	/**
	 * Mendapatkan daftar primitive capability untuk kelompok CPT.
	 *
	 * @param string $group Kelompok capability: `academic` atau `content`.
	 * @return array<string, string> Peta capability inti WordPress ke nama capability plugin.
	 */
	function stiem_core_get_group_capabilities( string $group ): array {
		$capability_type = stiem_core_get_group_capability_type( $group );
		$plural_base     = $capability_type[1];

		return array(
			'edit_posts'             => 'edit_' . $plural_base,
			'edit_others_posts'      => 'edit_others_' . $plural_base,
			'edit_published_posts'   => 'edit_published_' . $plural_base,
			'edit_private_posts'     => 'edit_private_' . $plural_base,
			'publish_posts'          => 'publish_' . $plural_base,
			'read_private_posts'     => 'read_private_' . $plural_base,
			'delete_posts'           => 'delete_' . $plural_base,
			'delete_others_posts'    => 'delete_others_' . $plural_base,
			'delete_published_posts' => 'delete_published_' . $plural_base,
			'delete_private_posts'   => 'delete_private_' . $plural_base,
		);
	}
}

if ( ! function_exists( 'stiem_core_get_group_capability_names' ) ) {
	/**
	 * Mendapatkan daftar nama capability (nilai) untuk kelompok CPT.
	 *
	 * @param string $group Kelompok capability: `academic` atau `content`.
	 * @return array<int, string>
	 */
	function stiem_core_get_group_capability_names( string $group ): array {
		return array_values( stiem_core_get_group_capabilities( $group ) );
	}
}

if ( ! function_exists( 'stiem_core_get_post_type_labels' ) ) {
	/**
	 * Membuat set label admin Indonesia untuk custom post type.
	 *
	 * @param string $singular Nama tunggal post type.
	 * @param string $plural   Nama jamak post type.
	 * @return array<string, string>
	 */
	function stiem_core_get_post_type_labels( string $singular, string $plural ): array {
		$plural_lower   = strtolower( $plural );
		$singular_lower = strtolower( $singular );

		return array(
			'name'                     => $plural,
			'singular_name'            => $singular,
			'menu_name'                => $plural,
			'name_admin_bar'           => $singular,
			'add_new'                  => __( 'Tambah Baru', 'stiem-core' ),
			'add_new_item'             => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( 'Tambah %s Baru', 'stiem-core' ),
				$singular
			),
			'new_item'                 => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( 'Baru: %s', 'stiem-core' ),
				$singular
			),
			'edit_item'                => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( 'Edit %s', 'stiem-core' ),
				$singular
			),
			'view_item'                => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( 'Lihat %s', 'stiem-core' ),
				$singular
			),
			'view_items'               => sprintf(
				/* translators: %s: nama post type jamak. */
				__( 'Lihat %s', 'stiem-core' ),
				$plural
			),
			'all_items'                => sprintf(
				/* translators: %s: nama post type jamak. */
				__( 'Semua %s', 'stiem-core' ),
				$plural
			),
			'search_items'             => sprintf(
				/* translators: %s: nama post type jamak. */
				__( 'Cari %s', 'stiem-core' ),
				$plural
			),
			'not_found'                => sprintf(
				/* translators: %s: nama post type jamak (huruf kecil). */
				__( 'Tidak ada %s ditemukan.', 'stiem-core' ),
				$plural_lower
			),
			'not_found_in_trash'       => sprintf(
				/* translators: %s: nama post type jamak (huruf kecil). */
				__( 'Tidak ada %s di tong sampah.', 'stiem-core' ),
				$plural_lower
			),
			'archives'                 => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( 'Arsip %s', 'stiem-core' ),
				$singular
			),
			'attributes'               => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( 'Atribut %s', 'stiem-core' ),
				$singular
			),
			'featured_image'           => __( 'Gambar Unggulan', 'stiem-core' ),
			'set_featured_image'       => __( 'Pilih gambar unggulan', 'stiem-core' ),
			'remove_featured_image'    => __( 'Hapus gambar unggulan', 'stiem-core' ),
			'use_featured_image'       => __( 'Gunakan sebagai gambar unggulan', 'stiem-core' ),
			'insert_into_item'         => sprintf(
				/* translators: %s: nama post type tunggal (huruf kecil). */
				__( 'Sisipkan ke %s', 'stiem-core' ),
				$singular_lower
			),
			'uploaded_to_this_item'    => sprintf(
				/* translators: %s: nama post type tunggal (huruf kecil). */
				__( 'Diunggah ke %s ini', 'stiem-core' ),
				$singular_lower
			),
			'items_list'               => sprintf(
				/* translators: %s: nama post type jamak. */
				__( 'Daftar %s', 'stiem-core' ),
				$plural
			),
			'items_list_navigation'    => sprintf(
				/* translators: %s: nama post type jamak. */
				__( 'Navigasi daftar %s', 'stiem-core' ),
				$plural
			),
			'filter_items_list'        => sprintf(
				/* translators: %s: nama post type jamak (huruf kecil). */
				__( 'Saring daftar %s', 'stiem-core' ),
				$plural_lower
			),
			'item_published'           => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( '%s diterbitkan.', 'stiem-core' ),
				$singular
			),
			'item_published_privately' => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( '%s diterbitkan secara privat.', 'stiem-core' ),
				$singular
			),
			'item_reverted_to_draft'   => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( '%s dikembalikan ke status draf.', 'stiem-core' ),
				$singular
			),
			'item_scheduled'           => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( '%s dijadwalkan.', 'stiem-core' ),
				$singular
			),
			'item_updated'             => sprintf(
				/* translators: %s: nama post type tunggal. */
				__( '%s diperbarui.', 'stiem-core' ),
				$singular
			),
		);
	}
}
