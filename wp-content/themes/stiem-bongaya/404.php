<?php
/**
 * Template halaman 404.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="site-main" tabindex="-1">
	<div class="container">
		<div class="stiem-reading-width">
			<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

			<section class="error-404 not-found stiem-404">
				<p class="stiem-404__code" aria-hidden="true">404</p>
				<h1 class="page-title"><?php esc_html_e( 'Halaman tidak ditemukan', 'stiem-bongaya' ); ?></h1>
				<p class="stiem-404__message">
					<?php esc_html_e( 'Halaman yang Anda cari tidak tersedia atau telah dipindahkan.', 'stiem-bongaya' ); ?>
				</p>

				<div class="stiem-404__search">
					<?php get_search_form(); ?>
				</div>

				<?php
				get_template_part(
					'template-parts/components/cta-button',
					null,
					array(
						'url'   => home_url( '/' ),
						'label' => esc_html__( 'Kembali ke beranda', 'stiem-bongaya' ),
					)
				);
				?>
			</section>
		</div>
	</div>
</main>
<?php
get_footer();
