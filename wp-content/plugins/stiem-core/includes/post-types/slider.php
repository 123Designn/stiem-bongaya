<?php
/**
 * Custom post type: Slider.
 *
 * Konten slide hanya dikelola di admin dan ditampilkan lewat query theme
 * pada hero homepage. Tidak memiliki single view maupun arsip publik.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_slider_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `slider`.
	 *
	 * @return void
	 */
	function stiem_core_register_slider_post_type(): void {
		if ( post_type_exists( 'slider' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Slide', 'stiem-core' ),
			__( 'Slider', 'stiem-core' )
		);

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Slide hero untuk homepage.', 'stiem-core' ),
			'public'              => false,
			'publicly_queryable'  => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => false,
			'show_in_admin_bar'   => false,
			'show_in_rest'        => true,
			'rest_base'           => 'slider',
			'menu_position'       => 28,
			'menu_icon'           => 'dashicons-images-alt2',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'capability_type'     => stiem_core_get_group_capability_type( 'content' ),
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'can_export'          => true,
			'delete_with_user'    => false,
			'exclude_from_search' => true,
		);

		/**
		 * Memungkinkan penyesuaian argumen CPT slider.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_slider_post_type_args', $args );

		register_post_type( 'slider', $args );
	}
}
add_action( 'init', 'stiem_core_register_slider_post_type', 5 );
