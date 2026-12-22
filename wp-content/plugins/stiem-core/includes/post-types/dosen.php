<?php
/**
 * Custom post type: Dosen.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_dosen_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `dosen`.
	 *
	 * @return void
	 */
	function stiem_core_register_dosen_post_type(): void {
		if ( post_type_exists( 'dosen' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Dosen', 'stiem-core' ),
			__( 'Dosen', 'stiem-core' )
		);

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Profil dosen STIEM Bongaya.', 'stiem-core' ),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'rest_base'           => 'dosen',
			'menu_position'       => 23,
			'menu_icon'           => 'dashicons-groups',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => 'dosen',
			'rewrite'             => array(
				'slug'       => 'dosen',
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
		 * Memungkinkan penyesuaian argumen CPT dosen.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_dosen_post_type_args', $args );

		register_post_type( 'dosen', $args );
	}
}
add_action( 'init', 'stiem_core_register_dosen_post_type', 5 );
