<?php
/**
 * Homepage: akses cepat / tautan layanan.
 *
 * Sumber data: option `stiem_homepage_quick_links` (array item:
 * label, url, description opsional, external opsional) dan filter
 * `stiem_bongaya_quick_links`. Section tidak tampil jika data belum diatur.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$quick_links = get_option( 'stiem_homepage_quick_links', array() );
$quick_links = apply_filters( 'stiem_bongaya_quick_links', is_array( $quick_links ) ? $quick_links : array() );

if ( ! is_array( $quick_links ) || empty( $quick_links ) ) {
	return;
}

$valid_links = array();

foreach ( $quick_links as $link ) {
	if ( is_array( $link ) && ! empty( $link['label'] ) && ! empty( $link['url'] ) ) {
		$valid_links[] = $link;
	}
}

$valid_links = array_slice( $valid_links, 0, 8 );

if ( empty( $valid_links ) ) {
	return;
}
?>
<section class="stiem-home-section stiem-home-section--quick-access" aria-labelledby="stiem-quick-access-title">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow' => esc_html__( 'Akses Cepat', 'stiem-bongaya' ),
				'title'   => esc_html__( 'Layanan & Tautan Cepat', 'stiem-bongaya' ),
				'id'      => 'stiem-quick-access-title',
			)
		);
		?>

		<div class="stiem-quick-links">
			<?php foreach ( $valid_links as $link ) : ?>
				<a
					class="stiem-quick-link"
					href="<?php echo esc_url( $link['url'] ); ?>"
					<?php if ( ! empty( $link['external'] ) ) : ?>
						target="_blank" rel="noopener noreferrer"
					<?php endif; ?>
				>
					<span class="stiem-quick-link__label"><?php echo esc_html( $link['label'] ); ?></span>
					<?php if ( ! empty( $link['description'] ) ) : ?>
						<span class="stiem-quick-link__description"><?php echo esc_html( $link['description'] ); ?></span>
					<?php endif; ?>
					<span class="stiem-quick-link__arrow" aria-hidden="true">&rarr;</span>
					<?php if ( ! empty( $link['external'] ) ) : ?>
						<span class="visually-hidden"><?php esc_html_e( '(membuka tab baru)', 'stiem-bongaya' ); ?></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
