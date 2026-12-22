<?php
/**
 * Template hasil pencarian.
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
		<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

		<?php if ( have_posts() ) : ?>
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Hasil Pencarian', 'stiem-bongaya' ); ?></h1>
				<p class="search-query">
					<?php
					printf(
						/* translators: %s: kata kunci pencarian. */
						esc_html__( 'Menampilkan hasil untuk "%s"', 'stiem-bongaya' ),
						'<strong>' . esc_html( get_search_query() ) . '</strong>'
					);
					?>
				</p>
			</header>

			<p class="stiem-result-count">
				<?php
				global $wp_query;
				printf(
					/* translators: %s: jumlah hasil pencarian. */
					esc_html__( '%s hasil ditemukan.', 'stiem-bongaya' ),
					esc_html( number_format_i18n( (int) $wp_query->found_posts ) )
				);
				?>
			</p>

			<div class="row g-4">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/content-card' );
				endwhile;
				?>
			</div>

			<?php get_template_part( 'template-parts/components/pagination' ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/components/content-none' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
