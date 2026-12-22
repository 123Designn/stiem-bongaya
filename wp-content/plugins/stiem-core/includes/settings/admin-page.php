<?php
/**
 * Halaman admin pengaturan portal STIEM.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_register_settings_page' ) ) {
	/**
	 * Mendaftarkan menu Pengaturan Portal STIEM.
	 *
	 * @return void
	 */
	function stiem_core_register_settings_page(): void {
		add_menu_page(
			__( 'Pengaturan Portal STIEM', 'stiem-core' ),
			__( 'Portal STIEM', 'stiem-core' ),
			'stiem_manage_homepage',
			'stiem-core-portal',
			'stiem_core_render_settings_page',
			'dashicons-admin-site-alt3',
			29
		);
	}
}
add_action( 'admin_menu', 'stiem_core_register_settings_page' );

if ( ! function_exists( 'stiem_core_enqueue_settings_assets' ) ) {
	/**
	 * Memuat CSS halaman pengaturan portal.
	 *
	 * @param string $hook_suffix Hook layar admin saat ini.
	 * @return void
	 */
	function stiem_core_enqueue_settings_assets( string $hook_suffix ): void {
		if ( 'toplevel_page_stiem-core-portal' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'stiem-core-admin-settings',
			STIEM_CORE_URI . 'assets/css/admin-settings.css',
			array(),
			STIEM_CORE_VERSION
		);
	}
}
add_action( 'admin_enqueue_scripts', 'stiem_core_enqueue_settings_assets' );

if ( ! function_exists( 'stiem_core_render_settings_page' ) ) {
	/**
	 * Merender form pengaturan portal.
	 *
	 * @return void
	 */
	function stiem_core_render_settings_page(): void {
		if ( ! current_user_can( 'stiem_manage_homepage' ) ) {
			wp_die(
				esc_html__( 'Anda tidak memiliki izin untuk mengelola pengaturan portal.', 'stiem-core' ),
				esc_html__( 'Akses ditolak', 'stiem-core' ),
				array( 'response' => 403 )
			);
		}

		$quick_links = get_option( 'stiem_homepage_quick_links', array() );
		$quick_links = is_array( $quick_links ) ? array_values( $quick_links ) : array();

		$program_ids = get_option( 'stiem_homepage_program_ids', array() );
		$program_ids = is_array( $program_ids ) ? array_map( 'absint', $program_ids ) : array();

		$featured_post_id = absint( get_option( 'stiem_homepage_featured_post_id', 0 ) );
		$welcome_page_id  = absint( get_option( 'stiem_homepage_welcome_page_id', 0 ) );
		$autoplay         = (int) get_option( 'stiem_homepage_slider_autoplay', 1 ) ? 1 : 0;
		$interval         = (int) stiem_core_sanitize_slider_interval( get_option( 'stiem_homepage_slider_interval', 6 ) );
		$news_count       = (int) stiem_core_sanitize_news_count( get_option( 'stiem_homepage_news_count', 4 ) );
		$agenda_count     = (int) stiem_core_sanitize_agenda_count( get_option( 'stiem_homepage_agenda_count', 4 ) );
		$programs_count   = (int) stiem_core_sanitize_programs_count( get_option( 'stiem_homepage_programs_count', 6 ) );

		$posts = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);

		$pages = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);

		$programs = get_posts(
			array(
				'post_type'      => 'program_studi',
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		?>
		<div class="wrap stiem-settings">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
			<p>
				<?php esc_html_e( 'Kelola pengaturan beranda, tautan layanan, CTA PMB, dan informasi footer portal STIEM Bongaya.', 'stiem-core' ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Lihat situs', 'stiem-core' ); ?>
				</a>
			</p>

			<?php settings_errors(); ?>

			<form method="post" action="options.php">
				<?php settings_fields( 'stiem_core_portal' ); ?>

				<div class="stiem-settings-card">
					<h2><?php esc_html_e( 'Slider Utama', 'stiem-core' ); ?></h2>
					<p class="description">
						<?php esc_html_e( 'Slide aktif, gambar, teks tombol, dan urutan dikelola melalui menu Slider. Hanya slide berstatus Terbit yang tampil; urutan diatur lewat nilai Atribut Halaman.', 'stiem-core' ); ?>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=slider' ) ); ?>">
							<?php esc_html_e( 'Kelola Slide', 'stiem-core' ); ?>
						</a>
					</p>
					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row"><?php esc_html_e( 'Auto-slide', 'stiem-core' ); ?></th>
								<td>
									<input type="hidden" name="stiem_homepage_slider_autoplay" value="0">
									<label for="stiem-homepage-slider-autoplay">
										<input
											id="stiem-homepage-slider-autoplay"
											type="checkbox"
											name="stiem_homepage_slider_autoplay"
											value="1"
											<?php checked( 1, $autoplay ); ?>
										>
										<?php esc_html_e( 'Aktifkan perpindahan slide otomatis', 'stiem-core' ); ?>
									</label>
									<p class="description"><?php esc_html_e( 'Pengunjung tetap dapat memakai tombol sebelumnya/berikutnya, indikator, dan tombol jeda. Preferensi reduced-motion selalu dihormati.', 'stiem-core' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-slider-interval"><?php esc_html_e( 'Interval Slide', 'stiem-core' ); ?></label>
								</th>
								<td>
									<select id="stiem-homepage-slider-interval" name="stiem_homepage_slider_interval">
										<?php foreach ( array( 5, 6, 7 ) as $seconds ) : ?>
											<option value="<?php echo esc_attr( (string) $seconds ); ?>" <?php selected( $interval, $seconds ); ?>>
												<?php
												echo esc_html(
													sprintf(
														/* translators: %d: jumlah detik. */
														__( '%d detik', 'stiem-core' ),
														$seconds
													)
												);
												?>
											</option>
										<?php endforeach; ?>
									</select>
									<p class="description"><?php esc_html_e( 'Rentang 5–7 detik sesuai kebutuhan hero slider.', 'stiem-core' ); ?></p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="stiem-settings-card">
					<h2><?php esc_html_e( 'Berita & Agenda', 'stiem-core' ); ?></h2>
					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-featured-post"><?php esc_html_e( 'Berita Unggulan', 'stiem-core' ); ?></label>
								</th>
								<td>
									<select id="stiem-homepage-featured-post" name="stiem_homepage_featured_post_id">
										<option value="0"><?php esc_html_e( '— Otomatis (berita terbaru) —', 'stiem-core' ); ?></option>
										<?php foreach ( $posts as $post_item ) : ?>
											<option value="<?php echo esc_attr( (string) $post_item->ID ); ?>" <?php selected( $featured_post_id, (int) $post_item->ID ); ?>>
												<?php echo esc_html( $post_item->post_title ); ?>
											</option>
										<?php endforeach; ?>
									</select>
									<p class="description"><?php esc_html_e( 'Pilih satu artikel sebagai kartu utama di section berita. Kosongkan/otomatis untuk memakai artikel terbaru.', 'stiem-core' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-news-count"><?php esc_html_e( 'Jumlah Berita', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-homepage-news-count"
										type="number"
										name="stiem_homepage_news_count"
										value="<?php echo esc_attr( (string) $news_count ); ?>"
										min="1"
										max="8"
										step="1"
										class="small-text"
									>
									<p class="description"><?php esc_html_e( 'Total artikel yang ditampilkan di beranda (1–8): 1 unggulan dan sisanya kartu pendamping.', 'stiem-core' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-agenda-count"><?php esc_html_e( 'Jumlah Agenda', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-homepage-agenda-count"
										type="number"
										name="stiem_homepage_agenda_count"
										value="<?php echo esc_attr( (string) $agenda_count ); ?>"
										min="1"
										max="8"
										step="1"
										class="small-text"
									>
									<p class="description"><?php esc_html_e( 'Jumlah agenda kampus yang ditampilkan di beranda (1–8).', 'stiem-core' ); ?></p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="stiem-settings-card">
					<h2><?php esc_html_e( 'Program Studi di Beranda', 'stiem-core' ); ?></h2>
					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-programs-count"><?php esc_html_e( 'Jumlah Program Studi', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-homepage-programs-count"
										type="number"
										name="stiem_homepage_programs_count"
										value="<?php echo esc_attr( (string) $programs_count ); ?>"
										min="1"
										max="12"
										step="1"
										class="small-text"
									>
									<p class="description"><?php esc_html_e( 'Batas jumlah kartu program studi yang ditampilkan (1–12).', 'stiem-core' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-program-ids"><?php esc_html_e( 'Program Studi yang Ditampilkan', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input type="hidden" name="stiem_homepage_program_ids[]" value="">
									<select
										id="stiem-homepage-program-ids"
										name="stiem_homepage_program_ids[]"
										multiple
										size="6"
										class="stiem-settings-multiselect"
									>
										<?php foreach ( $programs as $program ) : ?>
											<option value="<?php echo esc_attr( (string) $program->ID ); ?>" <?php echo in_array( (int) $program->ID, $program_ids, true ) ? 'selected' : ''; ?>>
												<?php echo esc_html( $program->post_title ); ?>
											</option>
										<?php endforeach; ?>
									</select>
									<p class="description"><?php esc_html_e( 'Pilih satu atau beberapa program studi untuk ditampilkan. Jika tidak ada yang dipilih, beranda menampilkan program studi terbaru sampai batas jumlah.', 'stiem-core' ); ?></p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="stiem-settings-card">
					<h2><?php esc_html_e( 'Sambutan Pimpinan', 'stiem-core' ); ?></h2>
					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-welcome-page"><?php esc_html_e( 'Halaman Sambutan', 'stiem-core' ); ?></label>
								</th>
								<td>
									<select id="stiem-homepage-welcome-page" name="stiem_homepage_welcome_page_id">
										<option value="0"><?php esc_html_e( '— Tidak ditampilkan —', 'stiem-core' ); ?></option>
										<?php foreach ( $pages as $page_item ) : ?>
											<option value="<?php echo esc_attr( (string) $page_item->ID ); ?>" <?php selected( $welcome_page_id, (int) $page_item->ID ); ?>>
												<?php echo esc_html( $page_item->post_title ); ?>
											</option>
										<?php endforeach; ?>
									</select>
									<p class="description"><?php esc_html_e( 'Halaman yang dipilih harus berstatus Terbit. Judul, gambar unggulan, dan konten halaman dipakai untuk bagian sambutan.', 'stiem-core' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-welcome-eyebrow"><?php esc_html_e( 'Label Kecil (Eyebrow)', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-homepage-welcome-eyebrow"
										type="text"
										name="stiem_homepage_welcome_eyebrow"
										value="<?php echo esc_attr( (string) get_option( 'stiem_homepage_welcome_eyebrow', '' ) ); ?>"
										class="regular-text"
										placeholder="<?php esc_attr_e( 'Sambutan', 'stiem-core' ); ?>"
									>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="stiem-settings-card">
					<h2><?php esc_html_e( 'Akses Cepat / Tautan Layanan', 'stiem-core' ); ?></h2>
					<p class="description"><?php esc_html_e( 'Maksimal 8 tautan. Baris dengan label atau URL kosong diabaikan.', 'stiem-core' ); ?></p>
					<table class="widefat striped stiem-settings-quick-links">
						<thead>
							<tr>
								<th scope="col"><?php esc_html_e( 'Label', 'stiem-core' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Deskripsi Singkat', 'stiem-core' ); ?></th>
								<th scope="col"><?php esc_html_e( 'URL', 'stiem-core' ); ?></th>
								<th scope="col"><?php esc_html_e( 'Tab Baru', 'stiem-core' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php for ( $index = 0; $index < 8; $index++ ) : ?>
								<?php
								$link = isset( $quick_links[ $index ] ) && is_array( $quick_links[ $index ] ) ? $quick_links[ $index ] : array();
								$link_label       = isset( $link['label'] ) ? (string) $link['label'] : '';
								$link_description = isset( $link['description'] ) ? (string) $link['description'] : '';
								$link_url         = isset( $link['url'] ) ? (string) $link['url'] : '';
								$link_external    = ! empty( $link['external'] );
								?>
								<tr>
									<td>
										<label class="screen-reader-text" for="stiem-quick-link-label-<?php echo esc_attr( (string) $index ); ?>">
											<?php
											echo esc_html(
												sprintf(
													/* translators: %d: nomor baris tautan. */
													__( 'Label tautan %d', 'stiem-core' ),
													$index + 1
												)
											);
											?>
										</label>
										<input
											id="stiem-quick-link-label-<?php echo esc_attr( (string) $index ); ?>"
											type="text"
											name="stiem_homepage_quick_links[<?php echo esc_attr( (string) $index ); ?>][label]"
											value="<?php echo esc_attr( $link_label ); ?>"
											class="widefat"
										>
									</td>
									<td>
										<label class="screen-reader-text" for="stiem-quick-link-description-<?php echo esc_attr( (string) $index ); ?>">
											<?php
											echo esc_html(
												sprintf(
													/* translators: %d: nomor baris tautan. */
													__( 'Deskripsi tautan %d', 'stiem-core' ),
													$index + 1
												)
											);
											?>
										</label>
										<input
											id="stiem-quick-link-description-<?php echo esc_attr( (string) $index ); ?>"
											type="text"
											name="stiem_homepage_quick_links[<?php echo esc_attr( (string) $index ); ?>][description]"
											value="<?php echo esc_attr( $link_description ); ?>"
											class="widefat"
										>
									</td>
									<td>
										<label class="screen-reader-text" for="stiem-quick-link-url-<?php echo esc_attr( (string) $index ); ?>">
											<?php
											echo esc_html(
												sprintf(
													/* translators: %d: nomor baris tautan. */
													__( 'URL tautan %d', 'stiem-core' ),
													$index + 1
												)
											);
											?>
										</label>
										<input
											id="stiem-quick-link-url-<?php echo esc_attr( (string) $index ); ?>"
											type="url"
											name="stiem_homepage_quick_links[<?php echo esc_attr( (string) $index ); ?>][url]"
											value="<?php echo esc_attr( $link_url ); ?>"
											placeholder="https://"
											class="widefat"
										>
									</td>
									<td>
										<input type="hidden" name="stiem_homepage_quick_links[<?php echo esc_attr( (string) $index ); ?>][external]" value="0">
										<input
											type="checkbox"
											name="stiem_homepage_quick_links[<?php echo esc_attr( (string) $index ); ?>][external]"
											value="1"
											<?php checked( $link_external ); ?>
										>
										<span class="screen-reader-text">
											<?php
											echo esc_html(
												sprintf(
													/* translators: %d: nomor baris tautan. */
													__( 'Buka tautan %d di tab baru', 'stiem-core' ),
													$index + 1
												)
											);
											?>
										</span>
									</td>
								</tr>
							<?php endfor; ?>
						</tbody>
					</table>
				</div>

				<div class="stiem-settings-card">
					<h2><?php esc_html_e( 'CTA PMB', 'stiem-core' ); ?></h2>
					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row">
									<label for="stiem-pmb-url"><?php esc_html_e( 'URL Website PMB', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-pmb-url"
										type="url"
										name="stiem_pmb_url"
										value="<?php echo esc_attr( (string) get_option( 'stiem_pmb_url', '' ) ); ?>"
										class="regular-text"
										placeholder="https://"
									>
									<p class="description"><?php esc_html_e( 'Masukkan URL resmi PMB yang sudah diverifikasi. Jika kosong, section CTA PMB disembunyikan. Jangan gunakan URL contoh untuk produksi.', 'stiem-core' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-cta-eyebrow"><?php esc_html_e( 'Label Kecil (Eyebrow)', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-homepage-cta-eyebrow"
										type="text"
										name="stiem_homepage_cta_eyebrow"
										value="<?php echo esc_attr( (string) get_option( 'stiem_homepage_cta_eyebrow', '' ) ); ?>"
										class="regular-text"
										placeholder="<?php esc_attr_e( 'Penerimaan Mahasiswa Baru', 'stiem-core' ); ?>"
									>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-cta-title"><?php esc_html_e( 'Judul CTA', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-homepage-cta-title"
										type="text"
										name="stiem_homepage_cta_title"
										value="<?php echo esc_attr( (string) get_option( 'stiem_homepage_cta_title', '' ) ); ?>"
										class="regular-text"
										placeholder="<?php esc_attr_e( 'Informasi PMB STIEM Bongaya', 'stiem-core' ); ?>"
									>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-cta-description"><?php esc_html_e( 'Deskripsi CTA', 'stiem-core' ); ?></label>
								</th>
								<td>
									<textarea
										id="stiem-homepage-cta-description"
										name="stiem_homepage_cta_description"
										rows="3"
										class="large-text"
										placeholder="<?php esc_attr_e( 'Kunjungi website resmi PMB untuk informasi jadwal, persyaratan, dan pendaftaran.', 'stiem-core' ); ?>"
									><?php echo esc_textarea( (string) get_option( 'stiem_homepage_cta_description', '' ) ); ?></textarea>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-cta-primary-label"><?php esc_html_e( 'Label Tombol Utama', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-homepage-cta-primary-label"
										type="text"
										name="stiem_homepage_cta_primary_label"
										value="<?php echo esc_attr( (string) get_option( 'stiem_homepage_cta_primary_label', '' ) ); ?>"
										class="regular-text"
										placeholder="<?php esc_attr_e( 'Daftar Sekarang', 'stiem-core' ); ?>"
									>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-homepage-cta-secondary-label"><?php esc_html_e( 'Label Tombol Kedua', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-homepage-cta-secondary-label"
										type="text"
										name="stiem_homepage_cta_secondary_label"
										value="<?php echo esc_attr( (string) get_option( 'stiem_homepage_cta_secondary_label', '' ) ); ?>"
										class="regular-text"
										placeholder="<?php esc_attr_e( 'Informasi PMB', 'stiem-core' ); ?>"
									>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="stiem-settings-card">
					<h2><?php esc_html_e( 'Informasi Footer', 'stiem-core' ); ?></h2>
					<table class="form-table" role="presentation">
						<tbody>
							<tr>
								<th scope="row">
									<label for="stiem-footer-map"><?php esc_html_e( 'Peta Lokasi (Google Maps)', 'stiem-core' ); ?></label>
								</th>
								<td>
									<textarea
										id="stiem-footer-map"
										name="stiem_footer_map"
										rows="4"
										class="large-text code"
										placeholder="https://www.google.com/maps/embed?pb=..."
									><?php echo esc_textarea( (string) get_option( 'stiem_footer_map', '' ) ); ?></textarea>
									<p class="description">
										<?php esc_html_e( 'Tempel URL embed Google Maps atau HTML sematan dari Google Maps: buka peta lokasi → Bagikan → Sematkan peta → Salin HTML, lalu tempel di sini. Hanya alamat embed Google Maps yang disimpan; ukuran lebar/tinggi dari kode sematan diabaikan dan peta otomatis mengikuti lebar footer secara responsif.', 'stiem-core' ); ?>
									</p>
									<p class="description">
										<?php esc_html_e( 'Tautan Google Maps biasa (maps.app.goo.gl atau Maps → Bagikan → Salin tautan) tidak dapat ditanam sebagai peta. Jika kolom dikosongkan, peta tidak ditampilkan.', 'stiem-core' ); ?>
									</p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-footer-description"><?php esc_html_e( 'Deskripsi Singkat', 'stiem-core' ); ?></label>
								</th>
								<td>
									<textarea
										id="stiem-footer-description"
										name="stiem_footer_description"
										rows="3"
										class="large-text"
									><?php echo esc_textarea( (string) get_option( 'stiem_footer_description', '' ) ); ?></textarea>
									<p class="description"><?php esc_html_e( 'Jika kosong, footer memakai tagline situs dari Pengaturan Umum.', 'stiem-core' ); ?></p>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-footer-address"><?php esc_html_e( 'Alamat', 'stiem-core' ); ?></label>
								</th>
								<td>
									<textarea
										id="stiem-footer-address"
										name="stiem_footer_address"
										rows="3"
										class="large-text"
									><?php echo esc_textarea( (string) get_option( 'stiem_footer_address', '' ) ); ?></textarea>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-footer-phone"><?php esc_html_e( 'Telepon', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-footer-phone"
										type="text"
										name="stiem_footer_phone"
										value="<?php echo esc_attr( (string) get_option( 'stiem_footer_phone', '' ) ); ?>"
										class="regular-text"
									>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-footer-email"><?php esc_html_e( 'Email', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-footer-email"
										type="email"
										name="stiem_footer_email"
										value="<?php echo esc_attr( (string) get_option( 'stiem_footer_email', '' ) ); ?>"
										class="regular-text"
									>
								</td>
							</tr>
							<tr>
								<th scope="row">
									<label for="stiem-footer-copyright"><?php esc_html_e( 'Teks Hak Cipta', 'stiem-core' ); ?></label>
								</th>
								<td>
									<input
										id="stiem-footer-copyright"
										type="text"
										name="stiem_footer_copyright"
										value="<?php echo esc_attr( (string) get_option( 'stiem_footer_copyright', '' ) ); ?>"
										class="regular-text"
										placeholder="© {year} {site_name}"
									>
									<p class="description"><?php esc_html_e( 'Opsional. Placeholder {year} dan {site_name} akan diganti otomatis. Jika kosong, tampil format bawaan.', 'stiem-core' ); ?></p>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<?php submit_button( __( 'Simpan Pengaturan', 'stiem-core' ) ); ?>
			</form>
		</div>
		<?php
	}
}
