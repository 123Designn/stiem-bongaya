<?php
/**
 * Taxonomy: Kelompok Akreditasi.
 *
 * Mengelompokkan dokumen akreditasi agar tidak tercampur, misalnya
 * Institusi, S1 Manajemen, S1 Akuntansi, S2 Manajemen, S2 Akuntansi,
 * dan S3 Manajemen. Admin dapat menambah kelompok baru melalui menu
 * Akreditasi -> Kelompok Akreditasi.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_accreditation_group_taxonomy' ) ) {
	/**
	 * Mendaftarkan taxonomy `kelompok_akreditasi`.
	 *
	 * @return void
	 */
	function stiem_core_register_accreditation_group_taxonomy(): void {
		if ( taxonomy_exists( 'kelompok_akreditasi' ) ) {
			return;
		}

		$labels = array(
			'name'                       => __( 'Kelompok Akreditasi', 'stiem-core' ),
			'singular_name'              => __( 'Kelompok Akreditasi', 'stiem-core' ),
			'menu_name'                  => __( 'Kelompok', 'stiem-core' ),
			'all_items'                  => __( 'Semua Kelompok', 'stiem-core' ),
			'edit_item'                  => __( 'Edit Kelompok Akreditasi', 'stiem-core' ),
			'view_item'                  => __( 'Lihat Kelompok Akreditasi', 'stiem-core' ),
			'update_item'                => __( 'Perbarui Kelompok Akreditasi', 'stiem-core' ),
			'add_new_item'               => __( 'Tambah Kelompok Akreditasi Baru', 'stiem-core' ),
			'new_item_name'              => __( 'Nama Kelompok Akreditasi Baru', 'stiem-core' ),
			'parent_item'                => __( 'Induk Kelompok', 'stiem-core' ),
			'parent_item_colon'          => __( 'Induk Kelompok:', 'stiem-core' ),
			'search_items'               => __( 'Cari Kelompok Akreditasi', 'stiem-core' ),
			'popular_items'              => __( 'Kelompok Akreditasi Populer', 'stiem-core' ),
			'separate_items_with_commas' => __( 'Pisahkan kelompok dengan koma', 'stiem-core' ),
			'add_or_remove_items'        => __( 'Tambah atau hapus kelompok', 'stiem-core' ),
			'choose_from_most_used'      => __( 'Pilih dari kelompok yang sering dipakai', 'stiem-core' ),
			'not_found'                  => __( 'Kelompok akreditasi tidak ditemukan.', 'stiem-core' ),
			'back_to_items'              => __( 'Kembali ke Kelompok Akreditasi', 'stiem-core' ),
		);

		$args = array(
			'labels'             => $labels,
			'description'        => __( 'Kelompokkan dokumen akreditasi per institusi atau program studi (mis. S1 Manajemen, S1 Akuntansi).', 'stiem-core' ),
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => false,
			'show_tagcloud'      => false,
			'show_admin_column'  => true,
			'hierarchical'       => true,
			'rewrite'            => false,
			'query_var'          => false,
		);

		/**
		 * Memungkinkan penyesuaian argumen taxonomy kelompok akreditasi.
		 *
		 * @param array $args Argumen register_taxonomy.
		 */
		$args = apply_filters( 'stiem_core_accreditation_group_taxonomy_args', $args );

		register_taxonomy( 'kelompok_akreditasi', array( 'akreditasi' ), $args );
	}
}
add_action( 'init', 'stiem_core_register_accreditation_group_taxonomy', 5 );

if ( ! function_exists( 'stiem_core_get_default_accreditation_groups' ) ) {
	/**
	 * Daftar kelompok akreditasi bawaan dalam urutan tampilan.
	 *
	 * @return array<int, string>
	 */
	function stiem_core_get_default_accreditation_groups(): array {
		$groups = array(
			'Institusi',
			'S1 Manajemen',
			'S1 Akuntansi',
			'S2 Manajemen',
			'S2 Akuntansi',
			'S3 Manajemen',
		);

		/**
		 * Memungkinkan penyesuaian daftar kelompok akreditasi bawaan.
		 *
		 * @param array<int, string> $groups Nama kelompok.
		 */
		$groups = apply_filters( 'stiem_core_default_accreditation_groups', $groups );

		return is_array( $groups ) ? array_values( array_filter( array_map( 'strval', $groups ) ) ) : array();
	}
}

if ( ! function_exists( 'stiem_core_get_accreditation_group_options' ) ) {
	/**
	 * Daftar pilihan kelompok/program studi akreditasi untuk field select.
	 *
	 * @return array<string, string> Peta nilai => label.
	 */
	function stiem_core_get_accreditation_group_options(): array {
		$options = array(
			'' => __( '- Pilih program studi / unit -', 'stiem-core' ),
		);

		if ( ! taxonomy_exists( 'kelompok_akreditasi' ) ) {
			return $options;
		}

		$terms = get_terms(
			array(
				'taxonomy'   => 'kelompok_akreditasi',
				'hide_empty' => false,
				'orderby'    => 'term_id',
				'order'      => 'ASC',
			)
		);

		if ( is_wp_error( $terms ) ) {
			return $options;
		}

		foreach ( $terms as $term ) {
			$options[ $term->name ] = $term->name;
		}

		return $options;
	}
}

if ( ! function_exists( 'stiem_core_setup_accreditation_groups' ) ) {
	/**
	 * Membuat kelompok akreditasi bawaan satu kali per versi plugin.
	 *
	 * @return void
	 */
	function stiem_core_setup_accreditation_groups(): void {
		if ( STIEM_CORE_VERSION === get_option( 'stiem_core_accreditation_groups_version', '' ) ) {
			return;
		}

		if ( taxonomy_exists( 'kelompok_akreditasi' ) ) {
			foreach ( stiem_core_get_default_accreditation_groups() as $group_name ) {
				$exists = term_exists( $group_name, 'kelompok_akreditasi' );

				if ( ! $exists ) {
					$inserted = wp_insert_term( $group_name, 'kelompok_akreditasi' );

					if ( is_wp_error( $inserted ) && 'term_exists' === $inserted->get_error_code() ) {
						continue;
					}
				}
			}
		}

		update_option( 'stiem_core_accreditation_groups_version', STIEM_CORE_VERSION );
	}
}
add_action( 'init', 'stiem_core_setup_accreditation_groups', 20 );
