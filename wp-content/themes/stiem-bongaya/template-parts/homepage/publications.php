<?php
/**
 * Homepage: publikasi dan penelitian.
 *
 * Sumber data: CPT `publikasi` (plugin stiem-core).
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! post_type_exists( 'publikasi' ) ) {
	return;
}

$publications_query = new WP_Query(
	apply_filters(
		'stiem_bongaya_homepage_publications_query_args',
		array(
			'post_type'           => 'publikasi',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	)
);

if ( ! $publications_query->have_posts() ) {
	return;
}

$archive_url = get_post_type_archive_link( 'publikasi' );
?>
<section class="stiem-home-section stiem-home-section--publications" aria-labelledby="stiem-publications-title">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'      => esc_html__( 'Riset & Publikasi', 'stiem-bongaya' ),
				'title'        => esc_html__( 'Publikasi & Penelitian', 'stiem-bongaya' ),
				'description'  => esc_html__( 'Karya ilmiah dan kegiatan penelitian sivitas akademika.', 'stiem-bongaya' ),
				'action_label' => $archive_url ? esc_html__( 'Lihat semua publikasi', 'stiem-bongaya' ) : '',
				'action_url'   => $archive_url ? $archive_url : '',
				'id'           => 'stiem-publications-title',
			)
		);
		?>

		<div class="row g-4">
			<?php
			while ( $publications_query->have_posts() ) :
				$publications_query->the_post();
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
							'show_date'     => true,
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
