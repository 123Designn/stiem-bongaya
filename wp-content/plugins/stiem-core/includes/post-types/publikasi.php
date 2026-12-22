<?php
/**
 * Custom post type: Publikasi.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_publikasi_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `publikasi`.
	 *
	 * @return void
	 */
	function stiem_core_register_publikasi_post_type(): void {
		if ( post_type_exists( 'publikasi' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Publikasi', 'stiem-core' ),
			__( 'Publikasi', 'stiem-core' )
		);

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Karya ilmiah dan publikasi sivitas akademika.', 'stiem-core' ),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'rest_base'           => 'publikasi',
			'menu_position'       => 25,
			'menu_icon'           => 'dashicons-media-document',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => 'publikasi',
			'rewrite'             => array(
				'slug'       => 'publikasi',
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
		 * Memungkinkan penyesuaian argumen CPT publikasi.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_publikasi_post_type_args', $args );

		register_post_type( 'publikasi', $args );
	}
}
add_action( 'init', 'stiem_core_register_publikasi_post_type', 5 );
