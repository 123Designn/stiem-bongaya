<?php
/**
 * Role dan capability plugin STIEM Core.
 *
 * Role bawaan WordPress (Editor, Author, Contributor, Administrator) tetap
 * dipertahankan. Plugin menambahkan tiga role khusus dan capability granular
 * untuk kelompok konten akademik dan konten umum.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_get_role_definitions' ) ) {
	/**
	 * Mendefinisikan role khusus beserta capability-nya.
	 *
	 * @return array<string, array{label: string, capabilities: array<string, bool>}>
	 */
	function stiem_core_get_role_definitions(): array {
		$content_caps  = array_fill_keys( stiem_core_get_group_capability_names( 'content' ), true );
		$academic_caps = array_fill_keys( stiem_core_get_group_capability_names( 'academic' ), true );

		$technical_caps = array(
			'read'                   => true,
			'manage_options'         => true,
			'upload_files'           => true,
			'list_users'             => true,
			'create_users'           => true,
			'edit_users'             => true,
			'delete_users'           => true,
			'promote_users'          => true,
			'edit_theme_options'     => true,
			'switch_themes'          => true,
			'edit_themes'            => true,
			'install_themes'         => true,
			'update_themes'          => true,
			'delete_themes'          => true,
			'edit_plugins'           => true,
			'install_plugins'        => true,
			'update_plugins'         => true,
			'delete_plugins'         => true,
			'activate_plugins'       => true,
			'update_core'            => true,
			'update_languages'       => true,
			'manage_privacy_options' => true,
			'export'                 => true,
			'import'                 => true,
			'stiem_manage_homepage'  => true,
		);

		$post_caps = array(
			'read'                   => true,
			'upload_files'           => true,
			'edit_posts'             => true,
			'edit_others_posts'      => true,
			'edit_published_posts'   => true,
			'edit_private_posts'     => true,
			'publish_posts'          => true,
			'read_private_posts'     => true,
			'delete_posts'           => true,
			'delete_others_posts'    => true,
			'delete_published_posts' => true,
			'delete_private_posts'   => true,
		);

		$page_caps = array(
			'edit_pages'             => true,
			'edit_others_pages'      => true,
			'edit_published_pages'   => true,
			'edit_private_pages'     => true,
			'publish_pages'          => true,
			'read_private_pages'     => true,
			'delete_pages'           => true,
			'delete_others_pages'    => true,
			'delete_published_pages' => true,
			'delete_private_pages'   => true,
		);

		$humas_caps = array_merge(
			$post_caps,
			$page_caps,
			$content_caps,
			array(
				'moderate_comments'     => true,
				'manage_categories'     => true,
				'stiem_manage_homepage' => true,
			)
		);

		$academic_editor_caps = array_merge(
			array(
				'read'         => true,
				'upload_files' => true,
			),
			$academic_caps
		);

		$roles = array(
			'admin_pustik'    => array(
				'label'        => __( 'Admin PUSTIK', 'stiem-core' ),
				'capabilities' => $technical_caps,
			),
			'admin_humas'     => array(
				'label'        => __( 'Admin Humas', 'stiem-core' ),
				'capabilities' => $humas_caps,
			),
			'academic_editor' => array(
				'label'        => __( 'Academic Editor', 'stiem-core' ),
				'capabilities' => $academic_editor_caps,
			),
		);

		/**
		 * Memungkinkan penyesuaian definisi role STIEM Core.
		 *
		 * @param array $roles Definisi role.
		 */
		return apply_filters( 'stiem_core_role_definitions', $roles );
	}
}

if ( ! function_exists( 'stiem_core_setup_roles' ) ) {
	/**
	 * Membuat role khusus dan menambahkan capability granular ke role bawaan.
	 *
	 * Dijalankan sekali per versi plugin agar aman untuk pembaruan.
	 *
	 * @return void
	 */
	function stiem_core_setup_roles(): void {
		if ( STIEM_CORE_VERSION === get_option( 'stiem_core_roles_version', '' ) ) {
			return;
		}

		$definitions = stiem_core_get_role_definitions();

		foreach ( $definitions as $role_slug => $definition ) {
			$role = get_role( $role_slug );

			if ( $role ) {
				foreach ( $definition['capabilities'] as $capability => $grant ) {
					$role->add_cap( $capability, (bool) $grant );
				}
			} else {
				add_role( $role_slug, $definition['label'], $definition['capabilities'] );
			}
		}

		$shared_caps = array_merge(
			array_fill_keys( stiem_core_get_group_capability_names( 'content' ), true ),
			array_fill_keys( stiem_core_get_group_capability_names( 'academic' ), true )
		);

		foreach ( array( 'administrator', 'editor' ) as $builtin_role_slug ) {
			$builtin_role = get_role( $builtin_role_slug );

			if ( ! $builtin_role ) {
				continue;
			}

			foreach ( $shared_caps as $capability => $grant ) {
				$builtin_role->add_cap( $capability, (bool) $grant );
			}
		}

		$administrator_role = get_role( 'administrator' );
		if ( $administrator_role ) {
			$administrator_role->add_cap( 'stiem_manage_homepage', true );
		}

		update_option( 'stiem_core_roles_version', STIEM_CORE_VERSION );

		/**
		 * Dipicu setelah role dan capability diperbarui.
		 *
		 * @param string $version Versi plugin saat pembaruan.
		 */
		do_action( 'stiem_core_roles_updated', STIEM_CORE_VERSION );
	}
}
add_action( 'init', 'stiem_core_setup_roles', 20 );
