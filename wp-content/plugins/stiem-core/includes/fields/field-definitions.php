<?php
/**
 * Definisi field metadata untuk CPT STIEM Core.
 *
 * Tipe field yang didukung: text, textarea, url, email, date, select,
 * image, number, year.
 *
 * @package StiemCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_core_get_meta_field_definitions' ) ) {
	/**
	 * Mendapatkan seluruh definisi field per post type.
	 *
	 * @return array<string, array{box_title: string, box_description?: string, fields: array<string, array<string, mixed>>}>
	 */
	function stiem_core_get_meta_field_definitions(): array {
		$definitions = array(
			'program_studi' => array(
				'box_title'       => __( 'Data Program Studi', 'stiem-core' ),
				'box_description' => __( 'Data terstruktur program studi. Judul, konten, kutipan, dan gambar unggulan menggunakan field bawaan WordPress.', 'stiem-core' ),
				'fields'          => array(
					'_stiem_jenjang'        => array(
						'label'       => __( 'Jenjang', 'stiem-core' ),
						'type'        => 'select',
						'options'     => array(
							''   => __( '— Pilih jenjang —', 'stiem-core' ),
							'D3' => 'D3',
							'S1' => 'S1',
							'S2' => 'S2',
							'S3' => 'S3',
						),
						'description' => __( 'Pilih jenjang pendidikan program studi.', 'stiem-core' ),
					),
					'_stiem_kode_program'   => array(
						'label'       => __( 'Kode Program', 'stiem-core' ),
						'type'        => 'text',
						'description' => __( 'Kode internal program studi (opsional).', 'stiem-core' ),
					),
					'_stiem_akreditasi'     => array(
						'label'       => __( 'Akreditasi', 'stiem-core' ),
						'type'        => 'text',
						'description' => __( 'Peringkat atau status akreditasi terbaru.', 'stiem-core' ),
					),
					'_stiem_kurikulum_url'  => array(
						'label'       => __( 'URL Kurikulum', 'stiem-core' ),
						'type'        => 'url',
						'description' => __( 'Tautan dokumen kurikulum (https://...).', 'stiem-core' ),
					),
					'_stiem_kontak'         => array(
						'label'       => __( 'Kontak', 'stiem-core' ),
						'type'        => 'text',
						'description' => __( 'Kontak program studi, misalnya email atau nomor telepon.', 'stiem-core' ),
					),
					'_stiem_visi'           => array(
						'label' => __( 'Visi', 'stiem-core' ),
						'type'  => 'textarea',
					),
					'_stiem_misi'           => array(
						'label' => __( 'Misi', 'stiem-core' ),
						'type'  => 'textarea',
					),
					'_stiem_profil_lulusan' => array(
						'label' => __( 'Profil Lulusan', 'stiem-core' ),
						'type'  => 'textarea',
					),
					'_stiem_prospek_karier' => array(
						'label' => __( 'Prospek Karier', 'stiem-core' ),
						'type'  => 'textarea',
					),
				),
			),
			'agenda'        => array(
				'box_title'       => __( 'Data Agenda', 'stiem-core' ),
				'box_description' => __( 'Detail kegiatan. Tanggal publikasi artikel tetap memakai tanggal WordPress.', 'stiem-core' ),
				'fields'          => array(
					'_stiem_agenda_mulai'          => array(
						'label' => __( 'Tanggal Mulai', 'stiem-core' ),
						'type'  => 'date',
					),
					'_stiem_agenda_selesai'        => array(
						'label' => __( 'Tanggal Selesai', 'stiem-core' ),
						'type'  => 'date',
					),
					'_stiem_agenda_waktu'          => array(
						'label'       => __( 'Waktu', 'stiem-core' ),
						'type'        => 'text',
						'description' => __( 'Contoh: 09.00–12.00 WITA.', 'stiem-core' ),
					),
					'_stiem_agenda_lokasi'         => array(
						'label' => __( 'Lokasi', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_agenda_penyelenggara'  => array(
						'label' => __( 'Penyelenggara', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_agenda_jenis'          => array(
						'label'   => __( 'Jenis Kegiatan', 'stiem-core' ),
						'type'    => 'select',
						'options' => array(
							''              => __( '— Pilih jenis —', 'stiem-core' ),
							'Akademik'      => __( 'Akademik', 'stiem-core' ),
							'Kemahasiswaan' => __( 'Kemahasiswaan', 'stiem-core' ),
							'Umum'          => __( 'Umum', 'stiem-core' ),
							'Lainnya'       => __( 'Lainnya', 'stiem-core' ),
						),
					),
				),
			),
			'dosen'         => array(
				'box_title' => __( 'Data Dosen', 'stiem-core' ),
				'fields'    => array(
					'_stiem_dosen_nidn'              => array(
						'label' => __( 'NIDN/NIDK', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_dosen_jabatan_akademik'  => array(
						'label' => __( 'Jabatan Akademik', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_dosen_program_studi'     => array(
						'label' => __( 'Program Studi', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_dosen_bidang'            => array(
						'label' => __( 'Bidang Keahlian', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_dosen_pendidikan'        => array(
						'label' => __( 'Pendidikan Terakhir', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_dosen_email'             => array(
						'label' => __( 'Email', 'stiem-core' ),
						'type'  => 'email',
					),
				),
			),
			'pimpinan'      => array(
				'box_title' => __( 'Data Pimpinan', 'stiem-core' ),
				'fields'    => array(
					'_stiem_pimpinan_jabatan' => array(
						'label' => __( 'Jabatan', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_pimpinan_periode' => array(
						'label'       => __( 'Periode', 'stiem-core' ),
						'type'        => 'text',
						'description' => __( 'Contoh: 2024–2028.', 'stiem-core' ),
					),
				),
			),
			'publikasi'     => array(
				'box_title' => __( 'Data Publikasi', 'stiem-core' ),
				'fields'    => array(
					'_stiem_publikasi_penulis'  => array(
						'label' => __( 'Penulis', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_publikasi_tahun'    => array(
						'label' => __( 'Tahun', 'stiem-core' ),
						'type'  => 'year',
					),
					'_stiem_publikasi_jenis'    => array(
						'label'   => __( 'Jenis Publikasi', 'stiem-core' ),
						'type'    => 'select',
						'options' => array(
							''           => __( '— Pilih jenis —', 'stiem-core' ),
							'Jurnal'     => __( 'Jurnal', 'stiem-core' ),
							'Buku'       => __( 'Buku', 'stiem-core' ),
							'Prosiding'  => __( 'Prosiding', 'stiem-core' ),
							'Penelitian' => __( 'Penelitian', 'stiem-core' ),
							'Lainnya'    => __( 'Lainnya', 'stiem-core' ),
						),
					),
					'_stiem_publikasi_penerbit' => array(
						'label' => __( 'Penerbit/Jurnal', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_publikasi_url'      => array(
						'label'       => __( 'URL Publikasi', 'stiem-core' ),
						'type'        => 'url',
						'description' => __( 'Tautan DOI atau halaman publikasi (https://...).', 'stiem-core' ),
					),
				),
			),
			'fasilitas'     => array(
				'box_title' => __( 'Data Fasilitas', 'stiem-core' ),
				'fields'    => array(
					'_stiem_fasilitas_lokasi'    => array(
						'label' => __( 'Lokasi', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_fasilitas_kapasitas' => array(
						'label' => __( 'Kapasitas', 'stiem-core' ),
						'type'  => 'text',
					),
				),
			),
			'kerja_sama'    => array(
				'box_title' => __( 'Data Kerja Sama', 'stiem-core' ),
				'fields'    => array(
					'_stiem_kerja_sama_mitra'   => array(
						'label' => __( 'Nama Mitra', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_kerja_sama_jenis'   => array(
						'label'   => __( 'Jenis Kerja Sama', 'stiem-core' ),
						'type'    => 'select',
						'options' => array(
							''            => __( '— Pilih jenis —', 'stiem-core' ),
							'Akademik'    => __( 'Akademik', 'stiem-core' ),
							'Penelitian'  => __( 'Penelitian', 'stiem-core' ),
							'Pengabdian'  => __( 'Pengabdian', 'stiem-core' ),
							'Industri'    => __( 'Industri', 'stiem-core' ),
							'Pemerintah'  => __( 'Pemerintah', 'stiem-core' ),
							'Lainnya'     => __( 'Lainnya', 'stiem-core' ),
						),
					),
					'_stiem_kerja_sama_periode' => array(
						'label' => __( 'Periode', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_kerja_sama_url'     => array(
						'label' => __( 'URL Terkait', 'stiem-core' ),
						'type'  => 'url',
					),
				),
			),
			'akreditasi'    => array(
				'box_title'       => __( 'Data Akreditasi', 'stiem-core' ),
				'box_description' => __( 'Lengkapi detail dokumen akreditasi. Judul menampilkan nama akreditasi, misalnya "Akreditasi Program Studi Akuntansi". Pilih Program Studi / Unit di bawah ini agar dokumen tampil pada blok kelompok yang tepat. Daftar pilihan dapat dikelola di menu Akreditasi -> Kelompok. Unggah dokumen PDF lewat Media, lalu tempel URL-nya pada kolom Tautan Dokumen.', 'stiem-core' ),
				'fields'          => array(
					'_stiem_akreditasi_jenis'         => array(
						'label'       => __( 'Jenis Akreditasi', 'stiem-core' ),
						'type'        => 'select',
						'options'     => array(
							''              => __( '- Pilih jenis akreditasi -', 'stiem-core' ),
							'Institusi'     => __( 'Institusi (Kampus)', 'stiem-core' ),
							'Program Studi' => __( 'Program Studi', 'stiem-core' ),
							'Lainnya'       => __( 'Lainnya', 'stiem-core' ),
						),
						'description' => __( 'Pilih cakupan akreditasi: institusi/kampus atau program studi.', 'stiem-core' ),
					),
					'_stiem_akreditasi_program_studi' => array(
						'label'       => __( 'Program Studi / Unit', 'stiem-core' ),
						'type'        => 'select',
						'options'     => stiem_core_get_accreditation_group_options(),
						'description' => __( 'Pilih program studi atau unit yang diakreditasi. Pilihan ini menentukan blok kelompok di halaman Akreditasi. Kelola daftar pilihan di menu Akreditasi -> Kelompok.', 'stiem-core' ),
					),
					'_stiem_akreditasi_status'        => array(
						'label'       => __( 'Status / Peringkat Akreditasi', 'stiem-core' ),
						'type'        => 'select',
						'options'     => array(
							''                    => __( '- Pilih status akreditasi -', 'stiem-core' ),
							'Unggul'              => __( 'Unggul', 'stiem-core' ),
							'Baik Sekali'         => __( 'Baik Sekali', 'stiem-core' ),
							'Baik'                => __( 'Baik', 'stiem-core' ),
							'A'                   => __( 'A', 'stiem-core' ),
							'B'                   => __( 'B', 'stiem-core' ),
							'C'                   => __( 'C', 'stiem-core' ),
							'Belum Terakreditasi' => __( 'Belum Terakreditasi', 'stiem-core' ),
						),
						'description' => __( 'Pilih status/peringkat sesuai sertifikat resmi, misalnya Baik, Baik Sekali, atau Unggul.', 'stiem-core' ),
					),
					'_stiem_akreditasi_nomor'  => array(
						'label'       => __( 'Nomor Akreditasi', 'stiem-core' ),
						'type'        => 'text',
						'description' => __( 'Nomor surat keputusan atau sertifikat akreditasi.', 'stiem-core' ),
					),
					'_stiem_akreditasi_tahun' => array(
						'label'       => __( 'Tahun Akreditasi', 'stiem-core' ),
						'type'        => 'year',
						'description' => __( 'Tahun akreditasi dalam 4 digit. Contoh: 2020.', 'stiem-core' ),
					),
					'_stiem_akreditasi_url'   => array(
						'label'       => __( 'Tautan Dokumen', 'stiem-core' ),
						'type'        => 'url',
						'description' => __( 'Tautan file PDF atau halaman resmi dokumen (https://...). Tautan ini dipakai tombol Unduh di halaman Akreditasi.', 'stiem-core' ),
					),
				),
			),
			'slider'        => array(
				'box_title'       => __( 'Pengaturan Slide', 'stiem-core' ),
				'box_description' => __( 'Judul, kutipan (excerpt) sebagai deskripsi, dan gambar unggulan sebagai gambar desktop. Gunakan atribut urutan pada panel Atribut Halaman untuk mengatur urutan slide.', 'stiem-core' ),
				'fields'          => array(
					'_stiem_slider_alt_text'      => array(
						'label'       => __( 'Alt Text Gambar', 'stiem-core' ),
						'type'        => 'text',
						'description' => __( 'Teks alternatif untuk aksesibilitas gambar slide.', 'stiem-core' ),
					),
					'_stiem_slider_mobile_image'  => array(
						'label'       => __( 'Gambar Mobile', 'stiem-core' ),
						'type'        => 'image',
						'description' => __( 'Opsional. Jika kosong, gambar desktop digunakan di layar mobile.', 'stiem-core' ),
					),
					'_stiem_slider_button_text'   => array(
						'label' => __( 'Teks Tombol', 'stiem-core' ),
						'type'  => 'text',
					),
					'_stiem_slider_button_url'    => array(
						'label'       => __( 'URL Tombol', 'stiem-core' ),
						'type'        => 'url',
						'description' => __( 'Tautan tombol slide (https://... atau URL internal situs).', 'stiem-core' ),
					),
				),
			),
		);

		/**
		 * Memungkinkan penyesuaian definisi field metadata.
		 *
		 * @param array $definitions Definisi field per post type.
		 */
		return apply_filters( 'stiem_core_meta_field_definitions', $definitions );
	}
}
