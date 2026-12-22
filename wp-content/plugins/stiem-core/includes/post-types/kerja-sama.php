<?php
/**
 * Custom post type: Kerja Sama.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_kerja_sama_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `kerja_sama`.
	 *
	 * @return void
	 */
	function stiem_core_register_kerja_sama_post_type(): void {
		if ( post_type_exists( 'kerja_sama' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Kerja Sama', 'stiem-core' ),
			__( 'Kerja Sama', 'stiem-core' )
		);

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Mitra dan kerja sama institusi STIEM Bongaya.', 'stiem-core' ),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'rest_base'           => 'kerja-sama',
			'menu_position'       => 27,
			'menu_icon'           => 'dashicons-networking',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => 'kerja-sama',
			'rewrite'             => array(
				'slug'       => 'kerja-sama',
				'with_front' => false,
				'feeds'      => false,
				'pages'      => true,
			),
			'query_var'           => true,
			'capability_type'     => stiem_core_get_group_capability_type( 'content' ),
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'can_export'          => true,
			'delete_with_user'    => false,
			'exclude_from_search' => false,
		);

		/**
		 * Memungkinkan penyesuaian argumen CPT kerja_sama.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_kerja_sama_post_type_args', $args );

		register_post_type( 'kerja_sama', $args );
	}
}
add_action( 'init', 'stiem_core_register_kerja_sama_post_type', 5 );
