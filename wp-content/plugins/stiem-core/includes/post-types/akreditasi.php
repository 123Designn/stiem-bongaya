<?php
/**
 * Custom post type: Akreditasi.
 *
 * Menyimpan dokumen akreditasi institusi dan program studi. Setiap entri
 * memiliki judul, jenis akreditasi, nomor akreditasi, tahun, dan tautan
 * unduhan dokumen.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_akreditasi_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `akreditasi`.
	 *
	 * @return void
	 */
	function stiem_core_register_akreditasi_post_type(): void {
		if ( post_type_exists( 'akreditasi' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Akreditasi', 'stiem-core' ),
			__( 'Akreditasi', 'stiem-core' )
		);

		$labels['archives'] = __( 'Daftar Akreditasi', 'stiem-core' );

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Dokumen akreditasi institusi dan program studi STIEM Bongaya.', 'stiem-core' ),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'rest_base'           => 'akreditasi',
			'menu_position'       => 28,
			'menu_icon'           => 'dashicons-awards',
			'supports'            => array(
				'title',
				'editor',
				'excerpt',
				'thumbnail',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => 'akreditasi',
			'rewrite'             => array(
				'slug'       => 'akreditasi',
				'with_front' => false,
				'feeds'      => false,
				'pages'      => true,
			),
			'query_var'           => true,
			'capability_type'     => stiem_core_get_group_capability_type( 'academic' ),
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'can_export'          => true,
			'delete_with_user'    => false,
			'exclude_from_search' => false,
		);

		/**
		 * Memungkinkan penyesuaian argumen CPT akreditasi tanpa mengubah plugin.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_akreditasi_post_type_args', $args );

		register_post_type( 'akreditasi', $args );
	}
}
add_action( 'init', 'stiem_core_register_akreditasi_post_type', 5 );

if ( ! function_exists( 'stiem_core_akreditasi_archive_query' ) ) {
	/**
	 * Mengurutkan arsip akreditasi berdasarkan tahun terbaru lalu judul.
	 *
	 * Entri tanpa tahun tetap ditampilkan di bagian akhir.
	 *
	 * @param WP_Query $query Query yang sedang berjalan.
	 * @return void
	 */
	function stiem_core_akreditasi_archive_query( WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'akreditasi' ) ) {
			return;
		}

		$query->set( 'posts_per_page', -1 );
		$query->set( 'no_found_rows', true );
		$query->set(
			'meta_query',
			array(
				'relation'       => 'OR',
				'tahun_terisi'   => array(
					'key'     => '_stiem_akreditasi_tahun',
					'compare' => 'EXISTS',
					'type'    => 'NUMERIC',
				),
				'tahun_kosong'   => array(
					'key'     => '_stiem_akreditasi_tahun',
					'compare' => 'NOT EXISTS',
				),
			)
		);
		$query->set(
			'orderby',
			array(
				'tahun_terisi' => 'DESC',
				'title'        => 'ASC',
			)
		);
	}
}
add_action( 'pre_get_posts', 'stiem_core_akreditasi_archive_query' );

if ( ! function_exists( 'stiem_core_akreditasi_admin_columns' ) ) {
	/**
	 * Menambahkan kolom ringkas pada layar daftar Akreditasi di admin.
	 *
	 * @param array<string, string> $columns Kolom yang ada.
	 * @return array<string, string>
	 */
	function stiem_core_akreditasi_admin_columns( array $columns ): array {
		$new_columns = array();

		foreach ( $columns as $key => $label ) {
			$new_columns[ $key ] = $label;

			if ( 'title' === $key ) {
				$new_columns['stiem_akreditasi_jenis']  = __( 'Jenis', 'stiem-core' );
				$new_columns['stiem_akreditasi_status'] = __( 'Status', 'stiem-core' );
				$new_columns['stiem_akreditasi_nomor']  = __( 'Nomor Akreditasi', 'stiem-core' );
				$new_columns['stiem_akreditasi_tahun']  = __( 'Tahun', 'stiem-core' );
				$new_columns['stiem_akreditasi_tautan'] = __( 'Tautan', 'stiem-core' );
			}
		}

		return $new_columns;
	}
}
add_filter( 'manage_akreditasi_posts_columns', 'stiem_core_akreditasi_admin_columns' );

if ( ! function_exists( 'stiem_core_akreditasi_admin_column_content' ) ) {
	/**
	 * Menampilkan isi kolom ringkas Akreditasi.
	 *
	 * @param string $column  Nama kolom.
	 * @param int    $post_id ID post.
	 * @return void
	 */
	function stiem_core_akreditasi_admin_column_content( string $column, int $post_id ): void {
		switch ( $column ) {
			case 'stiem_akreditasi_jenis':
				echo esc_html( (string) get_post_meta( $post_id, '_stiem_akreditasi_jenis', true ) );
				break;

			case 'stiem_akreditasi_status':
				echo esc_html( (string) get_post_meta( $post_id, '_stiem_akreditasi_status', true ) );
				break;

			case 'stiem_akreditasi_nomor':
				echo esc_html( (string) get_post_meta( $post_id, '_stiem_akreditasi_nomor', true ) );
				break;

			case 'stiem_akreditasi_tahun':
				echo esc_html( (string) get_post_meta( $post_id, '_stiem_akreditasi_tahun', true ) );
				break;

			case 'stiem_akreditasi_tautan':
				$url = esc_url_raw( (string) get_post_meta( $post_id, '_stiem_akreditasi_url', true ) );
				if ( '' !== $url ) {
					printf(
						'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
						esc_url( $url ),
						esc_html__( 'Buka tautan', 'stiem-core' )
					);
				} else {
					echo '&mdash;';
				}
				break;
		}
	}
}
add_action( 'manage_akreditasi_posts_custom_column', 'stiem_core_akreditasi_admin_column_content', 10, 2 );

if ( ! function_exists( 'stiem_core_maybe_add_accreditation_menu_item' ) ) {
	/**
	 * Menambahkan tautan "Akreditasi" ke menu lokasi primary satu kali.
	 *
	 * Hanya berjalan bila lokasi menu `primary` sudah terpasang dan belum
	 * memiliki item menuju arsip akreditasi.
	 *
	 * @return void
	 */
	function stiem_core_maybe_add_accreditation_menu_item(): void {
		if ( STIEM_CORE_VERSION === get_option( 'stiem_core_accreditation_menu_version', '' ) ) {
			return;
		}

		if ( ! post_type_exists( 'akreditasi' ) ) {
			return;
		}

		$locations = get_nav_menu_locations();
		$menu_id   = isset( $locations['primary'] ) ? absint( $locations['primary'] ) : 0;

		if ( $menu_id > 0 ) {
			$archive_url = get_post_type_archive_link( 'akreditasi' );
			$items       = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
			$exists      = false;

			if ( is_array( $items ) ) {
				foreach ( $items as $item ) {
					$item_url = isset( $item->url ) ? untrailingslashit( (string) $item->url ) : '';

					if ( $archive_url && $item_url === untrailingslashit( $archive_url ) ) {
						$exists = true;
						break;
					}

					if ( 'post_type_archive' === $item->type && 'akreditasi' === $item->object ) {
						$exists = true;
						break;
					}
				}
			}

			if ( ! $exists ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => __( 'Akreditasi', 'stiem-core' ),
						'menu-item-type'      => 'post_type_archive',
						'menu-item-object'    => 'akreditasi',
						'menu-item-object-id' => 0,
						'menu-item-url'       => $archive_url ? $archive_url : '',
						'menu-item-status'    => 'publish',
					)
				);
			}
		}

		update_option( 'stiem_core_accreditation_menu_version', STIEM_CORE_VERSION );
	}
}
add_action( 'init', 'stiem_core_maybe_add_accreditation_menu_item', 30 );
