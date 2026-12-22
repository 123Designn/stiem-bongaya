<?php
/**
 * Custom post type: Program Studi.
 *
 * CPT akademik dengan arsip sendiri. Metadata akademik (jenjang, kode,
 * akreditasi, dll.) akan ditambahkan melalui modul fields.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_program_studi_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `program_studi`.
	 *
	 * @return void
	 */
	function stiem_core_register_program_studi_post_type(): void {
		if ( post_type_exists( 'program_studi' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Program Studi', 'stiem-core' ),
			__( 'Program Studi', 'stiem-core' )
		);

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Program studi yang diselenggarakan STIEM Bongaya.', 'stiem-core' ),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'rest_base'           => 'program-studi',
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-welcome-learn-more',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => 'program-studi',
			'rewrite'             => array(
				'slug'       => 'program-studi',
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
		 * Memungkinkan penyesuaian argumen CPT program_studi tanpa mengubah plugin.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_program_studi_post_type_args', $args );

		register_post_type( 'program_studi', $args );
	}
}
add_action( 'init', 'stiem_core_register_program_studi_post_type', 5 );
