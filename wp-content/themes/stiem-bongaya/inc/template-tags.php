<?php
/**
 * Helper dan template tag theme.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'stiem_bongaya_breadcrumb' ) ) {
	/**
	 * Menampilkan breadcrumb yang aksesibel.
	 *
	 * @return void
	 */
	function stiem_bongaya_breadcrumb(): void {
		if ( is_front_page() ) {
			return;
		}

		$items = array(
			array(
				'label' => esc_html__( 'Beranda', 'stiem-bongaya' ),
				'url'   => home_url( '/' ),
			),
		);

		if ( is_home() ) {
			$items[] = array(
				'label' => wp_strip_all_tags( single_post_title( '', false ) ),
			);
		} elseif ( is_search() ) {
			$items[] = array(
				'label' => esc_html__( 'Hasil Pencarian', 'stiem-bongaya' ),
			);
		} elseif ( is_404() ) {
			$items[] = array(
				'label' => esc_html__( 'Halaman Tidak Ditemukan', 'stiem-bongaya' ),
			);
		} elseif ( is_page() ) {
			$post_id   = get_queried_object_id();
			$ancestors = array_reverse( get_post_ancestors( $post_id ) );

			foreach ( $ancestors as $ancestor_id ) {
				$items[] = array(
					'label' => get_the_title( $ancestor_id ),
					'url'   => get_permalink( $ancestor_id ),
				);
			}

			$items[] = array(
				'label' => get_the_title( $post_id ),
			);
		} elseif ( is_singular() ) {
			$post_type = get_post_type();

			if ( 'post' === $post_type ) {
				$categories = get_the_category();

				if ( ! empty( $categories ) ) {
					$items[] = array(
						'label' => $categories[0]->name,
						'url'   => get_category_link( $categories[0]->term_id ),
					);
				}
			} else {
				$archive_link = get_post_type_archive_link( $post_type );
				$post_type    = get_post_type_object( $post_type );

				if ( $archive_link && $post_type && ! empty( $post_type->labels->name ) ) {
					$items[] = array(
						'label' => $post_type->labels->name,
						'url'   => $archive_link,
					);
				}
			}

			$items[] = array(
				'label' => get_the_title( get_queried_object_id() ),
			);
		} elseif ( is_post_type_archive() ) {
			$items[] = array(
				'label' => wp_strip_all_tags( post_type_archive_title( '', false ) ),
			);
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();

			$items[] = array(
				'label' => $term && isset( $term->name ) ? $term->name : wp_strip_all_tags( single_term_title( '', false ) ),
			);
		} elseif ( is_author() ) {
			$items[] = array(
				'label' => get_the_author_meta( 'display_name', get_queried_object_id() ),
			);
		} elseif ( is_archive() ) {
			$items[] = array(
				'label' => wp_strip_all_tags( get_the_archive_title() ),
			);
		}

		$last_index = count( $items ) - 1;
		?>
		<nav class="stiem-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'stiem-bongaya' ); ?>">
			<ol class="breadcrumb">
				<?php foreach ( $items as $index => $item ) : ?>
					<?php $is_current = ( $index === $last_index ); ?>
					<li class="breadcrumb-item<?php echo $is_current ? ' active' : ''; ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>>
						<?php if ( ! $is_current && ! empty( $item['url'] ) ) : ?>
							<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $item['label'] ); ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		</nav>
		<?php
	}
}

if ( ! function_exists( 'stiem_bongaya_get_accreditation_data' ) ) {
	/**
	 * Mendapatkan metadata dokumen akreditasi dalam bentuk terstruktur.
	 *
	 * @param int $post_id ID post akreditasi.
	 * @return array{jenis: string, status: string, kelompok: string, program_studi: string, nomor: string, tahun: string, url: string}
	 */
	function stiem_bongaya_get_accreditation_data( int $post_id ): array {
		$get_meta = static function ( string $key ) use ( $post_id ): string {
			$value = get_post_meta( $post_id, $key, true );

			return is_scalar( $value ) ? trim( (string) $value ) : '';
		};

		$group_terms = wp_get_post_terms( $post_id, 'kelompok_akreditasi', array( 'fields' => 'names' ) );
		$kelompok    = ( ! is_wp_error( $group_terms ) && ! empty( $group_terms ) ) ? trim( (string) $group_terms[0] ) : '';

		if ( '' === $kelompok ) {
			$kelompok = $get_meta( '_stiem_akreditasi_program_studi' );
		}

		return array(
			'jenis'         => $get_meta( '_stiem_akreditasi_jenis' ),
			'status'        => $get_meta( '_stiem_akreditasi_status' ),
			'kelompok'      => $kelompok,
			'program_studi' => $kelompok,
			'nomor'         => $get_meta( '_stiem_akreditasi_nomor' ),
			'tahun'         => $get_meta( '_stiem_akreditasi_tahun' ),
			'url'           => esc_url_raw( $get_meta( '_stiem_akreditasi_url' ), array( 'http', 'https' ) ),
		);
	}
}

if ( ! function_exists( 'stiem_bongaya_get_card_meta_summary' ) ) {
	/**
	 * Ringkasan metadata CPT untuk ditampilkan di kartu/arsip.
	 *
	 * @param int $post_id ID post.
	 * @return array<int, string>
	 */
	function stiem_bongaya_get_card_meta_summary( int $post_id ): array {
		$post_type = get_post_type( $post_id );
		$items     = array();

		$get_meta = static function ( string $key ) use ( $post_id ): string {
			$value = get_post_meta( $post_id, $key, true );

			return is_scalar( $value ) ? trim( (string) $value ) : '';
		};

		switch ( $post_type ) {
			case 'program_studi':
				$jenjang    = $get_meta( '_stiem_jenjang' );
				$akreditasi = $get_meta( '_stiem_akreditasi' );

				if ( '' !== $jenjang ) {
					$items[] = $jenjang;
				}
				if ( '' !== $akreditasi ) {
					$items[] = sprintf(
						/* translators: %s: peringkat akreditasi. */
						__( 'Akreditasi: %s', 'stiem-bongaya' ),
						$akreditasi
					);
				}
				break;

			case 'agenda':
				$mulai  = $get_meta( '_stiem_agenda_mulai' );
				$waktu  = $get_meta( '_stiem_agenda_waktu' );
				$lokasi = $get_meta( '_stiem_agenda_lokasi' );

				if ( '' !== $mulai ) {
					$timestamp = strtotime( $mulai );
					if ( $timestamp ) {
						$items[] = date_i18n( get_option( 'date_format' ), $timestamp );
					}
				}
				if ( '' !== $waktu ) {
					$items[] = $waktu;
				}
				if ( '' !== $lokasi ) {
					$items[] = $lokasi;
				}
				break;

			case 'dosen':
				$jabatan = $get_meta( '_stiem_dosen_jabatan_akademik' );
				$bidang  = $get_meta( '_stiem_dosen_bidang' );

				if ( '' !== $jabatan ) {
					$items[] = $jabatan;
				}
				if ( '' !== $bidang ) {
					$items[] = $bidang;
				}
				break;

			case 'pimpinan':
				$jabatan = $get_meta( '_stiem_pimpinan_jabatan' );
				$periode = $get_meta( '_stiem_pimpinan_periode' );

				if ( '' !== $jabatan ) {
					$items[] = $jabatan;
				}
				if ( '' !== $periode ) {
					$items[] = $periode;
				}
				break;

			case 'publikasi':
				$tahun = $get_meta( '_stiem_publikasi_tahun' );
				$jenis = $get_meta( '_stiem_publikasi_jenis' );

				if ( '' !== $tahun ) {
					$items[] = $tahun;
				}
				if ( '' !== $jenis ) {
					$items[] = $jenis;
				}
				break;

			case 'fasilitas':
				$lokasi    = $get_meta( '_stiem_fasilitas_lokasi' );
				$kapasitas = $get_meta( '_stiem_fasilitas_kapasitas' );

				if ( '' !== $lokasi ) {
					$items[] = $lokasi;
				}
				if ( '' !== $kapasitas ) {
					$items[] = sprintf(
						/* translators: %s: kapasitas fasilitas. */
						__( 'Kapasitas: %s', 'stiem-bongaya' ),
						$kapasitas
					);
				}
				break;

			case 'kerja_sama':
				$jenis   = $get_meta( '_stiem_kerja_sama_jenis' );
				$periode = $get_meta( '_stiem_kerja_sama_periode' );

				if ( '' !== $jenis ) {
					$items[] = $jenis;
				}
				if ( '' !== $periode ) {
					$items[] = $periode;
				}
				break;

			case 'akreditasi':
				$akreditasi = stiem_bongaya_get_accreditation_data( $post_id );

				if ( '' !== $akreditasi['kelompok'] ) {
					$items[] = $akreditasi['kelompok'];
				}
				if ( '' !== $akreditasi['status'] ) {
					$items[] = sprintf(
						/* translators: %s: status/peringkat akreditasi. */
						__( 'Peringkat: %s', 'stiem-bongaya' ),
						$akreditasi['status']
					);
				}
				if ( '' !== $akreditasi['tahun'] ) {
					$items[] = $akreditasi['tahun'];
				}
				break;
		}

		return array_slice( $items, 0, 3 );
	}
}

if ( ! function_exists( 'stiem_bongaya_add_meta_detail' ) ) {
	/**
	 * Menambahkan satu baris detail metadata bila nilainya tersedia.
	 *
	 * @param array<int, array{label: string, value: string, type: string}> $details Kumpulan detail.
	 * @param int                                                            $post_id ID post.
	 * @param string                                                         $key     Meta key.
	 * @param string                                                         $label   Label tampilan.
	 * @param string                                                         $type    Tipe tampilan: text|textarea|url|email.
	 * @return void
	 */
	function stiem_bongaya_add_meta_detail( array &$details, int $post_id, string $key, string $label, string $type = 'text' ): void {
		$value = get_post_meta( $post_id, $key, true );
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';

		if ( '' === $value ) {
			return;
		}

		$details[] = array(
			'label' => $label,
			'value' => $value,
			'type'  => $type,
		);
	}
}

if ( ! function_exists( 'stiem_bongaya_get_post_meta_details' ) ) {
	/**
	 * Mendapatkan daftar detail metadata untuk halaman single CPT.
	 *
	 * @param int $post_id ID post.
	 * @return array<int, array{label: string, value: string, type: string}>
	 */
	function stiem_bongaya_get_post_meta_details( int $post_id ): array {
		$post_type = get_post_type( $post_id );
		$details   = array();

		switch ( $post_type ) {
			case 'program_studi':
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_jenjang', __( 'Jenjang', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_kode_program', __( 'Kode Program', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_akreditasi', __( 'Akreditasi', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_kurikulum_url', __( 'Kurikulum', 'stiem-bongaya' ), 'url' );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_kontak', __( 'Kontak', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_visi', __( 'Visi', 'stiem-bongaya' ), 'textarea' );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_misi', __( 'Misi', 'stiem-bongaya' ), 'textarea' );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_profil_lulusan', __( 'Profil Lulusan', 'stiem-bongaya' ), 'textarea' );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_prospek_karier', __( 'Prospek Karier', 'stiem-bongaya' ), 'textarea' );
				break;

			case 'agenda':
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_agenda_mulai', __( 'Tanggal Mulai', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_agenda_selesai', __( 'Tanggal Selesai', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_agenda_waktu', __( 'Waktu', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_agenda_lokasi', __( 'Lokasi', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_agenda_penyelenggara', __( 'Penyelenggara', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_agenda_jenis', __( 'Jenis Kegiatan', 'stiem-bongaya' ) );
				break;

			case 'dosen':
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_dosen_nidn', __( 'NIDN/NIDK', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_dosen_jabatan_akademik', __( 'Jabatan Akademik', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_dosen_program_studi', __( 'Program Studi', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_dosen_bidang', __( 'Bidang Keahlian', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_dosen_pendidikan', __( 'Pendidikan Terakhir', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_dosen_email', __( 'Email', 'stiem-bongaya' ), 'email' );
				break;

			case 'pimpinan':
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_pimpinan_jabatan', __( 'Jabatan', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_pimpinan_periode', __( 'Periode', 'stiem-bongaya' ) );
				break;

			case 'publikasi':
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_publikasi_penulis', __( 'Penulis', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_publikasi_tahun', __( 'Tahun', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_publikasi_jenis', __( 'Jenis Publikasi', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_publikasi_penerbit', __( 'Penerbit/Jurnal', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_publikasi_url', __( 'URL Publikasi', 'stiem-bongaya' ), 'url' );
				break;

			case 'fasilitas':
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_fasilitas_lokasi', __( 'Lokasi', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_fasilitas_kapasitas', __( 'Kapasitas', 'stiem-bongaya' ) );
				break;

			case 'kerja_sama':
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_kerja_sama_mitra', __( 'Nama Mitra', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_kerja_sama_jenis', __( 'Jenis Kerja Sama', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_kerja_sama_periode', __( 'Periode', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_kerja_sama_url', __( 'URL Terkait', 'stiem-bongaya' ), 'url' );
				break;

			case 'akreditasi':
				$akreditasi = stiem_bongaya_get_accreditation_data( $post_id );

				if ( '' !== $akreditasi['kelompok'] ) {
					$details[] = array(
						'label' => __( 'Kelompok Akreditasi', 'stiem-bongaya' ),
						'value' => $akreditasi['kelompok'],
						'type'  => 'text',
					);
				}

				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_akreditasi_jenis', __( 'Jenis Akreditasi', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_akreditasi_status', __( 'Status / Peringkat Akreditasi', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_akreditasi_nomor', __( 'Nomor Akreditasi', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_akreditasi_tahun', __( 'Tahun', 'stiem-bongaya' ) );
				stiem_bongaya_add_meta_detail( $details, $post_id, '_stiem_akreditasi_url', __( 'Tautan Dokumen', 'stiem-bongaya' ), 'url' );
				break;
		}

		return $details;
	}
}

if ( ! function_exists( 'stiem_bongaya_render_post_meta_details' ) ) {
	/**
	 * Merender section detail metadata pada halaman single CPT.
	 *
	 * @return void
	 */
	function stiem_bongaya_render_post_meta_details(): void {
		$post_id = get_the_ID();

		if ( ! $post_id ) {
			return;
		}

		$details = stiem_bongaya_get_post_meta_details( (int) $post_id );

		if ( empty( $details ) ) {
			return;
		}
		?>
		<section class="stiem-meta-details" aria-label="<?php esc_attr_e( 'Informasi tambahan', 'stiem-bongaya' ); ?>">
			<h2 class="stiem-meta-details__title"><?php esc_html_e( 'Informasi', 'stiem-bongaya' ); ?></h2>
			<dl class="stiem-meta-details__list">
				<?php foreach ( $details as $detail ) : ?>
					<div class="stiem-meta-details__row">
						<dt><?php echo esc_html( $detail['label'] ); ?></dt>
						<dd>
							<?php if ( 'url' === $detail['type'] ) : ?>
								<a href="<?php echo esc_url( $detail['value'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $detail['value'] ); ?></a>
							<?php elseif ( 'email' === $detail['type'] ) : ?>
								<a href="mailto:<?php echo esc_attr( $detail['value'] ); ?>"><?php echo esc_html( $detail['value'] ); ?></a>
							<?php elseif ( 'textarea' === $detail['type'] ) : ?>
								<?php echo nl2br( esc_html( $detail['value'] ) ); ?>
							<?php else : ?>
								<?php echo esc_html( $detail['value'] ); ?>
							<?php endif; ?>
						</dd>
					</div>
				<?php endforeach; ?>
			</dl>
		</section>
		<?php
	}
}
