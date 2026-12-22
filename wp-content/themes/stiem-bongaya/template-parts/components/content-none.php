<?php
/**
 * Template part: pesan saat konten tidak ditemukan.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="no-results not-found">
	<header class="page-header">
		<h1 class="page-title"><?php esc_html_e( 'Tidak ada konten ditemukan', 'stiem-bongaya' ); ?></h1>
	</header>

	<div class="page-content">
		<?php if ( is_search() ) : ?>
			<p>
				<?php
				printf(
					/* translators: %s: kata kunci pencarian. */
					esc_html__( 'Maaf, tidak ada hasil untuk "%s". Silakan coba kata kunci lain.', 'stiem-bongaya' ),
					'<strong>' . esc_html( get_search_query() ) . '</strong>'
				);
				?>
			</p>
			<?php get_search_form(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Konten yang Anda cari belum tersedia atau belum dipublikasikan.', 'stiem-bongaya' ); ?></p>
		<?php endif; ?>
	</div>
</section>
