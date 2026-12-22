<?php
/**
 * Homepage: CTA PMB.
 *
 * Sumber data: pengaturan portal `stiem_pmb_url` (URL website PMB resmi) dan
 * teks CTA dari halaman pengaturan portal. Section tidak tampil jika URL
 * belum diatur agar tidak ada tautan fiktif.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pmb_url = apply_filters( 'stiem_bongaya_pmb_url', (string) get_option( 'stiem_pmb_url', '' ) );

if ( empty( $pmb_url ) ) {
	return;
}

$default_eyebrow   = __( 'Penerimaan Mahasiswa Baru', 'stiem-bongaya' );
$default_title     = __( 'Informasi PMB STIEM Bongaya', 'stiem-bongaya' );
$default_desc      = __( 'Kunjungi website resmi PMB untuk informasi jadwal, persyaratan, dan pendaftaran.', 'stiem-bongaya' );
$default_secondary = __( 'Informasi PMB', 'stiem-bongaya' );
$default_primary   = __( 'Daftar Sekarang', 'stiem-bongaya' );

$eyebrow       = trim( (string) get_option( 'stiem_homepage_cta_eyebrow', '' ) );
$title         = trim( (string) get_option( 'stiem_homepage_cta_title', '' ) );
$description   = trim( (string) get_option( 'stiem_homepage_cta_description', '' ) );
$primary_label = trim( (string) get_option( 'stiem_homepage_cta_primary_label', '' ) );
$second_label  = trim( (string) get_option( 'stiem_homepage_cta_secondary_label', '' ) );

$eyebrow       = '' !== $eyebrow ? $eyebrow : $default_eyebrow;
$title         = '' !== $title ? $title : $default_title;
$description   = '' !== $description ? $description : $default_desc;
$primary_label = '' !== $primary_label ? $primary_label : $default_primary;
$second_label  = '' !== $second_label ? $second_label : $default_secondary;
?>
<section class="stiem-home-section stiem-cta-pmb" aria-labelledby="stiem-pmb-title">
	<div class="container">
		<div class="stiem-cta-pmb__inner">
			<div class="stiem-cta-pmb__content">
				<p class="stiem-cta-pmb__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 id="stiem-pmb-title" class="stiem-cta-pmb__title"><?php echo esc_html( $title ); ?></h2>
				<p class="stiem-cta-pmb__description">
					<?php echo esc_html( $description ); ?>
				</p>
			</div>

			<div class="stiem-cta-pmb__actions">
				<?php
				get_template_part(
					'template-parts/components/cta-button',
					null,
					array(
						'url'      => $pmb_url,
						'label'    => $second_label,
						'variant'  => 'outline',
						'external' => true,
					)
				);

				get_template_part(
					'template-parts/components/cta-button',
					null,
					array(
						'url'      => $pmb_url,
						'label'    => $primary_label,
						'external' => true,
					)
				);
				?>
			</div>
		</div>
	</div>
</section>
