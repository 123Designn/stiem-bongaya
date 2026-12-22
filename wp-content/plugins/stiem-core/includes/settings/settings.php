<?php
/**
 * Pengaturan terstruktur portal STIEM: registrasi option dan sanitasi.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_sanitize_checkbox' ) ) {
	/**
	 * Menyaring nilai checkbox menjadi 0/1.
	 *
	 * @param mixed $value Nilai mentah.
	 * @return int
	 */
	function stiem_core_sanitize_checkbox( $value ): int {
		return empty( $value ) ? 0 : 1;
	}
}

if ( ! function_exists( 'stiem_core_sanitize_int_clamped' ) ) {
	/**
	 * Menyaring angka bulat lalu membatasi ke rentang yang diizinkan.
	 *
	 * @param mixed $value   Nilai mentah.
	 * @param int   $min     Nilai minimum.
	 * @param int   $max     Nilai maksimum.
	 * @param int   $default Nilai bila input bukan angka.
	 * @return int
	 */
	function stiem_core_sanitize_int_clamped( $value, int $min, int $max, int $default ): int {
		if ( ! is_numeric( $value ) ) {
			return $default;
		}

		return max( $min, min( $max, (int) $value ) );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_slider_autoplay' ) ) {
	/**
	 * Sanitasi option autoplay hero slider.
	 *
	 * @param mixed $value Nilai mentah.
	 * @return int
	 */
	function stiem_core_sanitize_slider_autoplay( $value ): int {
		return stiem_core_sanitize_checkbox( $value );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_slider_interval' ) ) {
	/**
	 * Sanitasi interval auto-slide (5–7 detik).
	 *
	 * @param mixed $value Nilai mentah.
	 * @return int
	 */
	function stiem_core_sanitize_slider_interval( $value ): int {
		return stiem_core_sanitize_int_clamped( $value, 5, 7, 6 );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_featured_post_id' ) ) {
	/**
	 * Sanitasi ID berita unggulan; harus post publik yang valid.
	 *
	 * @param mixed $value Nilai mentah.
	 * @return int
	 */
	function stiem_core_sanitize_featured_post_id( $value ): int {
		$post_id = absint( $value );

		if ( 0 === $post_id ) {
			return 0;
		}

		if ( 'post' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
			return 0;
		}

		return $post_id;
	}
}

if ( ! function_exists( 'stiem_core_sanitize_news_count' ) ) {
	/**
	 * Sanitasi jumlah berita beranda (1–8).
	 *
	 * @param mixed $value Nilai mentah.
	 * @return int
	 */
	function stiem_core_sanitize_news_count( $value ): int {
		return stiem_core_sanitize_int_clamped( $value, 1, 8, 4 );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_agenda_count' ) ) {
	/**
	 * Sanitasi jumlah agenda beranda (1–8).
	 *
	 * @param mixed $value Nilai mentah.
	 * @return int
	 */
	function stiem_core_sanitize_agenda_count( $value ): int {
		return stiem_core_sanitize_int_clamped( $value, 1, 8, 4 );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_programs_count' ) ) {
	/**
	 * Sanitasi jumlah program studi beranda (1–12).
	 *
	 * @param mixed $value Nilai mentah.
	 * @return int
	 */
	function stiem_core_sanitize_programs_count( $value ): int {
		return stiem_core_sanitize_int_clamped( $value, 1, 12, 6 );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_program_ids' ) ) {
	/**
	 * Sanitasi daftar ID program studi yang ditampilkan di beranda.
	 *
	 * @param mixed $value Nilai mentah (array ID).
	 * @return array<int, int>
	 */
	function stiem_core_sanitize_program_ids( $value ): array {
		if ( ! is_array( $value ) ) {
			return array();
		}

		$clean = array();

		foreach ( $value as $program_id ) {
			$program_id = absint( $program_id );

			if ( 0 === $program_id || in_array( $program_id, $clean, true ) ) {
				continue;
			}

			if ( 'program_studi' !== get_post_type( $program_id ) || 'publish' !== get_post_status( $program_id ) ) {
				continue;
			}

			$clean[] = $program_id;
		}

		return array_slice( $clean, 0, 12 );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_welcome_page_id' ) ) {
	/**
	 * Sanitasi ID halaman sambutan beranda.
	 *
	 * @param mixed $value Nilai mentah.
	 * @return int
	 */
	function stiem_core_sanitize_welcome_page_id( $value ): int {
		$page_id = absint( $value );

		if ( 0 === $page_id ) {
			return 0;
		}

		if ( 'page' !== get_post_type( $page_id ) || 'publish' !== get_post_status( $page_id ) ) {
			return 0;
		}

		return $page_id;
	}
}

if ( ! function_exists( 'stiem_core_sanitize_url' ) ) {
	/**
	 * Sanitasi URL HTTP/HTTPS.
	 *
	 * @param mixed $value Nilai mentah.
	 * @return string
	 */
	function stiem_core_sanitize_url( $value ): string {
		return esc_url_raw( trim( (string) $value ), array( 'http', 'https' ) );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_quick_links' ) ) {
	/**
	 * Sanitasi daftar tautan layanan beranda.
	 *
	 * @param mixed $value Nilai mentah (array baris).
	 * @return array<int, array{label: string, description: string, url: string, external: bool}>
	 */
	function stiem_core_sanitize_quick_links( $value ): array {
		if ( ! is_array( $value ) ) {
			return array();
		}

		$clean = array();

		foreach ( $value as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$label       = isset( $row['label'] ) ? sanitize_text_field( (string) $row['label'] ) : '';
			$url         = isset( $row['url'] ) ? esc_url_raw( trim( (string) $row['url'] ), array( 'http', 'https' ) ) : '';
			$description = isset( $row['description'] ) ? sanitize_text_field( (string) $row['description'] ) : '';
			$external    = ! empty( $row['external'] );

			if ( '' === $label || '' === $url ) {
				continue;
			}

			$clean[] = array(
				'label'       => $label,
				'description' => $description,
				'url'         => $url,
				'external'    => $external,
			);

			if ( count( $clean ) >= 8 ) {
				break;
			}
		}

		return $clean;
	}
}

if ( ! function_exists( 'stiem_core_is_valid_google_maps_embed_url' ) ) {
	/**
	 * Memeriksa apakah URL merupakan URL embed Google Maps yang diizinkan.
	 *
	 * Hanya menerima host Google dan path /maps/embed, atau /maps dengan
	 * parameter output=embed. Tautan biasa, tautan pendek, dan domain lain
	 * ditolak agar iframe tidak menampilkan situs lain.
	 *
	 * @param string $url URL yang sudah dibersihkan.
	 * @return bool
	 */
	function stiem_core_is_valid_google_maps_embed_url( string $url ): bool {
		if ( '' === $url ) {
			return false;
		}

		$parts = wp_parse_url( $url );

		if ( ! is_array( $parts ) || empty( $parts['scheme'] ) || empty( $parts['host'] ) ) {
			return false;
		}

		if ( 'https' !== strtolower( (string) $parts['scheme'] ) ) {
			return false;
		}

		if ( isset( $parts['user'] ) || isset( $parts['pass'] ) || isset( $parts['port'] ) ) {
			return false;
		}

		$host = strtolower( (string) $parts['host'] );

		if ( ! preg_match( '/^(www\.|maps\.)?google\.(com|co\.id)$/', $host ) ) {
			return false;
		}

		$path = isset( $parts['path'] ) ? (string) $parts['path'] : '';

		if ( 0 !== strpos( $path, '/maps' ) ) {
			return false;
		}

		if ( 0 === strpos( $path, '/maps/embed' ) ) {
			return true;
		}

		$query = array();
		if ( ! empty( $parts['query'] ) ) {
			parse_str( (string) $parts['query'], $query );
		}

		return isset( $query['output'] ) && 'embed' === strtolower( (string) $query['output'] );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_google_maps_embed' ) ) {
	/**
	 * Sanitasi field peta Google Maps di footer.
	 *
	 * Menerima URL embed Google Maps atau HTML sematan `<iframe>` dari
	 * Google Maps. HTML tidak disimpan dan tidak dirender; hanya atribut
	 * `src` yang diekstrak lalu divalidasi sebagai URL embed Google.
	 *
	 * @param mixed $value Nilai mentah dari form pengaturan.
	 * @return string URL embed yang valid atau nilai valid sebelumnya.
	 */
	function stiem_core_sanitize_google_maps_embed( $value ): string {
		$previous = (string) get_option( 'stiem_footer_map', '' );
		$raw      = is_string( $value ) ? trim( $value ) : '';

		if ( '' === $raw ) {
			return '';
		}

		$invalid_message = __( 'Peta tidak disimpan: gunakan URL embed Google Maps (https://www.google.com/maps/embed?...) atau tempel kode sematan iframe dari Google Maps (Bagikan → Sematkan peta → Salin HTML). Tautan Google Maps biasa dan HTML dari situs lain tidak dapat ditanam.', 'stiem-core' );

		if ( false !== stripos( $raw, '<iframe' ) ) {
			if ( ! preg_match( '/<iframe\b[^>]*\bsrc\s*=\s*(["\'])(.*?)\1/is', $raw, $matches ) ) {
				if ( function_exists( 'add_settings_error' ) ) {
					add_settings_error( 'stiem_core_portal', 'stiem_footer_map_invalid', $invalid_message, 'error' );
				}
				return $previous;
			}

			$raw = html_entity_decode( $matches[2], ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		} else {
			$raw = html_entity_decode( $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		}

		$url = esc_url_raw( trim( $raw ), array( 'https' ) );

		if ( ! stiem_core_is_valid_google_maps_embed_url( $url ) ) {
			if ( function_exists( 'add_settings_error' ) ) {
				add_settings_error( 'stiem_core_portal', 'stiem_footer_map_invalid', $invalid_message, 'error' );
			}
			return $previous;
		}

		return $url;
	}
}

if ( ! function_exists( 'stiem_core_sanitize_text_option' ) ) {
	/**
	 * Sanitasi teks satu baris.
	 *
	 * @param mixed $value Nilai mentah.
	 * @return string
	 */
	function stiem_core_sanitize_text_option( $value ): string {
		return sanitize_text_field( trim( (string) $value ) );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_textarea_option' ) ) {
	/**
	 * Sanitasi teks multi-baris.
	 *
	 * @param mixed $value Nilai mentah.
	 * @return string
	 */
	function stiem_core_sanitize_textarea_option( $value ): string {
		return sanitize_textarea_field( trim( (string) $value ) );
	}
}

if ( ! function_exists( 'stiem_core_sanitize_email_option' ) ) {
	/**
	 * Sanitasi alamat email.
	 *
	 * @param mixed $value Nilai mentah.
	 * @return string
	 */
	function stiem_core_sanitize_email_option( $value ): string {
		return sanitize_email( trim( (string) $value ) );
	}
}

if ( ! function_exists( 'stiem_core_register_portal_settings' ) ) {
	/**
	 * Mendaftarkan seluruh option portal ke Settings API.
	 *
	 * @return void
	 */
	function stiem_core_register_portal_settings(): void {
		$group = 'stiem_core_portal';

		$settings = array(
			'stiem_homepage_slider_autoplay'   => array(
				'sanitize_callback' => 'stiem_core_sanitize_slider_autoplay',
				'default'           => 1,
			),
			'stiem_homepage_slider_interval'   => array(
				'sanitize_callback' => 'stiem_core_sanitize_slider_interval',
				'default'           => 6,
			),
			'stiem_homepage_featured_post_id'  => array(
				'sanitize_callback' => 'stiem_core_sanitize_featured_post_id',
				'default'           => 0,
			),
			'stiem_homepage_news_count'        => array(
				'sanitize_callback' => 'stiem_core_sanitize_news_count',
				'default'           => 4,
			),
			'stiem_homepage_agenda_count'      => array(
				'sanitize_callback' => 'stiem_core_sanitize_agenda_count',
				'default'           => 4,
			),
			'stiem_homepage_programs_count'    => array(
				'sanitize_callback' => 'stiem_core_sanitize_programs_count',
				'default'           => 6,
			),
			'stiem_homepage_program_ids'       => array(
				'sanitize_callback' => 'stiem_core_sanitize_program_ids',
				'default'           => array(),
			),
			'stiem_homepage_welcome_page_id'   => array(
				'sanitize_callback' => 'stiem_core_sanitize_welcome_page_id',
				'default'           => 0,
			),
			'stiem_homepage_welcome_eyebrow'   => array(
				'sanitize_callback' => 'stiem_core_sanitize_text_option',
				'default'           => '',
			),
			'stiem_homepage_quick_links'       => array(
				'sanitize_callback' => 'stiem_core_sanitize_quick_links',
				'default'           => array(),
			),
			'stiem_pmb_url'                    => array(
				'sanitize_callback' => 'stiem_core_sanitize_url',
				'default'           => '',
			),
			'stiem_homepage_cta_eyebrow'       => array(
				'sanitize_callback' => 'stiem_core_sanitize_text_option',
				'default'           => '',
			),
			'stiem_homepage_cta_title'         => array(
				'sanitize_callback' => 'stiem_core_sanitize_text_option',
				'default'           => '',
			),
			'stiem_homepage_cta_description'   => array(
				'sanitize_callback' => 'stiem_core_sanitize_textarea_option',
				'default'           => '',
			),
			'stiem_homepage_cta_primary_label' => array(
				'sanitize_callback' => 'stiem_core_sanitize_text_option',
				'default'           => '',
			),
			'stiem_homepage_cta_secondary_label' => array(
				'sanitize_callback' => 'stiem_core_sanitize_text_option',
				'default'           => '',
			),
			'stiem_footer_map'                 => array(
				'sanitize_callback' => 'stiem_core_sanitize_google_maps_embed',
				'default'           => '',
			),
			'stiem_footer_description'         => array(
				'sanitize_callback' => 'stiem_core_sanitize_textarea_option',
				'default'           => '',
			),
			'stiem_footer_address'             => array(
				'sanitize_callback' => 'stiem_core_sanitize_textarea_option',
				'default'           => '',
			),
			'stiem_footer_phone'               => array(
				'sanitize_callback' => 'stiem_core_sanitize_text_option',
				'default'           => '',
			),
			'stiem_footer_email'               => array(
				'sanitize_callback' => 'stiem_core_sanitize_email_option',
				'default'           => '',
			),
			'stiem_footer_copyright'           => array(
				'sanitize_callback' => 'stiem_core_sanitize_text_option',
				'default'           => '',
			),
		);

		foreach ( $settings as $option_name => $args ) {
			register_setting( $group, $option_name, $args );
		}
	}
}
add_action( 'admin_init', 'stiem_core_register_portal_settings' );

if ( ! function_exists( 'stiem_core_portal_options_capability' ) ) {
	/**
	 * Memberi akses simpan pengaturan portal kepada pemegang capability portal.
	 *
	 * @param string $capability Capability bawaan options.php.
	 * @return string
	 */
	function stiem_core_portal_options_capability( string $capability ): string {
		return 'stiem_manage_homepage';
	}
}
add_filter( 'option_page_capability_stiem_core_portal', 'stiem_core_portal_options_capability' );
