<?php
/**
 * Registrasi lokasi menu navigasi dan penyesuaian class Bootstrap.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_bongaya_register_menus' ) ) {
	/**
	 * Mendaftarkan lokasi menu theme.
	 *
	 * @return void
	 */
	function stiem_bongaya_register_menus(): void {
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Navigasi Utama', 'stiem-bongaya' ),
				'utility' => esc_html__( 'Navigasi Utilitas (Header Atas)', 'stiem-bongaya' ),
				'footer'  => esc_html__( 'Navigasi Footer', 'stiem-bongaya' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'stiem_bongaya_register_menus' );

if ( ! function_exists( 'stiem_bongaya_is_primary_menu' ) ) {
	/**
	 * Memeriksa apakah menu yang dirender adalah menu utama.
	 *
	 * @param object $args Argumen wp_nav_menu.
	 * @return bool
	 */
	function stiem_bongaya_is_primary_menu( $args ): bool {
		return isset( $args->theme_location ) && 'primary' === $args->theme_location;
	}
}

if ( ! function_exists( 'stiem_bongaya_primary_menu_fallback' ) ) {
	/**
	 * Fallback menu utama saat belum ada menu yang ditugaskan.
	 *
	 * Menampilkan tautan Beranda dan halaman statis yang sudah dipublikasikan.
	 *
	 * @param array $args Argumen wp_nav_menu.
	 * @return void
	 */
	function stiem_bongaya_primary_menu_fallback( array $args ): void {
		$menu_class = ! empty( $args['menu_class'] ) ? $args['menu_class'] : 'navbar-nav ms-auto align-items-lg-center';
		$pages      = get_pages(
			array(
				'sort_column' => 'menu_order, post_title',
				'depth'       => 1,
			)
		);

		echo '<ul class="' . esc_attr( $menu_class ) . '">';
		printf(
			'<li class="nav-item"><a class="nav-link%s" href="%s"%s>%s</a></li>',
			is_front_page() ? ' active' : '',
			esc_url( home_url( '/' ) ),
			is_front_page() ? ' aria-current="page"' : '',
			esc_html__( 'Beranda', 'stiem-bongaya' )
		);

		foreach ( $pages as $page ) {
			$is_current = is_page( $page->ID );
			printf(
				'<li class="nav-item"><a class="nav-link%s" href="%s"%s>%s</a></li>',
				$is_current ? ' active' : '',
				esc_url( get_permalink( $page ) ),
				$is_current ? ' aria-current="page"' : '',
				esc_html( get_the_title( $page ) )
			);
		}

		echo '</ul>';
	}
}

if ( ! function_exists( 'stiem_bongaya_primary_menu_css_class' ) ) {
	/**
	 * Menambahkan class Bootstrap pada item menu utama.
	 *
	 * @param array  $classes Class item menu.
	 * @param object $item    Objek item menu.
	 * @param object $args    Argumen wp_nav_menu.
	 * @param int    $depth   Kedalaman menu.
	 * @return array
	 */
	function stiem_bongaya_primary_menu_css_class( array $classes, $item, $args, int $depth ): array {
		if ( ! stiem_bongaya_is_primary_menu( $args ) ) {
			return $classes;
		}

		$classes[] = 'nav-item';

		if ( 0 === $depth && in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'dropdown';
		}

		return $classes;
	}
}
add_filter( 'nav_menu_css_class', 'stiem_bongaya_primary_menu_css_class', 10, 4 );

if ( ! function_exists( 'stiem_bongaya_primary_menu_link_attributes' ) ) {
	/**
	 * Menambahkan atribut Bootstrap pada tautan menu utama.
	 *
	 * @param array   $atts  Atribut tautan.
	 * @param object  $item  Objek item menu.
	 * @param object  $args  Argumen wp_nav_menu.
	 * @param int     $depth Kedalaman menu.
	 * @return array
	 */
	function stiem_bongaya_primary_menu_link_attributes( array $atts, $item, $args, int $depth ): array {
		if ( ! stiem_bongaya_is_primary_menu( $args ) ) {
			return $atts;
		}

		$classes = isset( $atts['class'] ) ? preg_split( '/\s+/', trim( (string) $atts['class'] ) ) : array();
		$classes = array_filter( (array) $classes );

		$classes[] = 0 === $depth ? 'nav-link' : 'dropdown-item';

		if ( 0 === $depth && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
			$classes[]            = 'dropdown-toggle';
			$atts['data-bs-toggle'] = 'dropdown';
			$atts['aria-expanded']  = 'false';
			$atts['role']           = 'button';
		}

		$atts['class'] = implode( ' ', array_unique( $classes ) );

		return $atts;
	}
}
add_filter( 'nav_menu_link_attributes', 'stiem_bongaya_primary_menu_link_attributes', 10, 4 );

if ( ! function_exists( 'stiem_bongaya_primary_submenu_css_class' ) ) {
	/**
	 * Menambahkan class dropdown-menu pada submenu utama.
	 *
	 * @param array  $classes Class submenu.
	 * @param object $args    Argumen wp_nav_menu.
	 * @param int    $depth   Kedalaman menu.
	 * @return array
	 */
	function stiem_bongaya_primary_submenu_css_class( array $classes, $args, int $depth ): array {
		if ( stiem_bongaya_is_primary_menu( $args ) ) {
			$classes[] = 'dropdown-menu';
		}

		return $classes;
	}
}
add_filter( 'nav_menu_submenu_css_class', 'stiem_bongaya_primary_submenu_css_class', 10, 3 );
