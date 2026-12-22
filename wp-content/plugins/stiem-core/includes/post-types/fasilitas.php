<?php
/**
 * Custom post type: Fasilitas.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_fasilitas_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `fasilitas`.
	 *
	 * @return void
	 */
	function stiem_core_register_fasilitas_post_type(): void {
		if ( post_type_exists( 'fasilitas' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Fasilitas', 'stiem-core' ),
			__( 'Fasilitas', 'stiem-core' )
		);

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Sarana dan fasilitas kampus STIEM Bongaya.', 'stiem-core' ),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'rest_base'           => 'fasilitas',
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-building',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => 'fasilitas',
			'rewrite'             => array(
				'slug'       => 'fasilitas',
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
		 * Memungkinkan penyesuaian argumen CPT fasilitas.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_fasilitas_post_type_args', $args );

		register_post_type( 'fasilitas', $args );
	}
}
add_action( 'init', 'stiem_core_register_fasilitas_post_type', 5 );
