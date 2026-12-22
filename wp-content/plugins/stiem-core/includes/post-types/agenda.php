<?php
/**
 * Custom post type: Agenda.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_agenda_post_type' ) ) {
	/**
	 * Mendaftarkan CPT `agenda`.
	 *
	 * @return void
	 */
	function stiem_core_register_agenda_post_type(): void {
		if ( post_type_exists( 'agenda' ) ) {
			return;
		}

		$labels = stiem_core_get_post_type_labels(
			__( 'Agenda', 'stiem-core' ),
			__( 'Agenda', 'stiem-core' )
		);

		$args = array(
			'labels'              => $labels,
			'description'         => __( 'Jadwal kegiatan dan acara STIEM Bongaya.', 'stiem-core' ),
			'public'              => true,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'show_in_rest'        => true,
			'rest_base'           => 'agenda',
			'menu_position'       => 22,
			'menu_icon'           => 'dashicons-calendar-alt',
			'supports'            => array(
				'title',
				'editor',
				'thumbnail',
				'excerpt',
				'revisions',
				'page-attributes',
			),
			'taxonomies'          => array(),
			'has_archive'         => 'agenda',
			'rewrite'             => array(
				'slug'       => 'agenda',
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
		 * Memungkinkan penyesuaian argumen CPT agenda.
		 *
		 * @param array $args Argumen register_post_type.
		 */
		$args = apply_filters( 'stiem_core_agenda_post_type_args', $args );

		register_post_type( 'agenda', $args );
	}
}
add_action( 'init', 'stiem_core_register_agenda_post_type', 5 );
