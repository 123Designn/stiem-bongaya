<?php
/**
 * Custom post type: Pimpinan.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_pimpinan_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `pimpinan`.
	 *
	 * @return void
	 */
	function stiem_core_register_pimpinan_post_type(): void {
		if ( post_type_exists( 'pimpinan' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Pimpinan', 'stiem-core' ),
			__( 'Pimpinan', 'stiem-core' )
		);

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Profil pimpinan STIEM Bongaya.', 'stiem-core' ),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'rest_base'           => 'pimpinan',
			'menu_position'       => 24,
			'menu_icon'           => 'dashicons-awards',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => 'pimpinan',
			'rewrite'             => array(
				'slug'       => 'pimpinan',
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
		 * Memungkinkan penyesuaian argumen CPT pimpinan.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_pimpinan_post_type_args', $args );

		register_post_type( 'pimpinan', $args );
	}
}
add_action( 'init', 'stiem_core_register_pimpinan_post_type', 5 );
