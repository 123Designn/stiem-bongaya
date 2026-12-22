<?php
/**
 * Homepage: kehidupan kampus dan fasilitas.
 *
 * Sumber data: CPT `fasilitas` (plugin stiem-core).
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! post_type_exists( 'fasilitas' ) ) {
	return;
}

$facilities_query = new WP_Query(
	apply_filters(
		'stiem_bongaya_homepage_facilities_query_args',
		array(
			'post_type'           => 'fasilitas',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	)
);

if ( ! $facilities_query->have_posts() ) {
	return;
}

$archive_url = get_post_type_archive_link( 'fasilitas' );
?>
<section class="stiem-home-section stiem-home-section--campus-life" aria-labelledby="stiem-campus-title">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'      => esc_html__( 'Lingkungan Kampus', 'stiem-bongaya' ),
				'title'        => esc_html__( 'Kehidupan Kampus & Fasilitas', 'stiem-bongaya' ),
				'description'  => esc_html__( 'Sarana dan fasilitas pendukung kegiatan akademik dan kemahasiswaan.', 'stiem-bongaya' ),
				'action_label' => $archive_url ? esc_html__( 'Lihat semua fasilitas', 'stiem-bongaya' ) : '',
				'action_url'   => $archive_url ? $archive_url : '',
				'id'           => 'stiem-campus-title',
			)
		);
		?>

		<div class="row g-4">
			<?php
			while ( $facilities_query->have_posts() ) :
				$facilities_query->the_post();
				?>
				<div class="col-12 col-md-6 col-lg-4">
					<?php
					get_template_part(
						'template-parts/components/card-news',
						null,
						array(
							'variant'       => 'default',
							'heading_level' => 'h3',
							'show_category' => false,
							'show_date'     => false,
						)
					);
					?>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
