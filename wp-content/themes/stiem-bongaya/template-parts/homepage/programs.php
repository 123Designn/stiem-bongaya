<?php
/**
 * Homepage: program studi.
 *
 * Sumber data: CPT `program_studi` (plugin stiem-core).
 * Section tidak tampil bila CPT atau datanya belum tersedia.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! post_type_exists( 'program_studi' ) ) {
	return;
}

$programs_count = absint( get_option( 'stiem_homepage_programs_count', 6 ) );
$programs_count = max( 1, min( 12, $programs_count ) );

$program_ids = get_option( 'stiem_homepage_program_ids', array() );
$program_ids = is_array( $program_ids ) ? array_values( array_filter( array_map( 'absint', $program_ids ) ) ) : array();

$program_query_args = array(
	'post_type'           => 'program_studi',
	'post_status'         => 'publish',
	'posts_per_page'      => $programs_count,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);

if ( ! empty( $program_ids ) ) {
	$program_query_args['post__in'] = $program_ids;
	$program_query_args['orderby']  = 'post__in';
}

$programs_query = new WP_Query(
	apply_filters(
		'stiem_bongaya_homepage_programs_query_args',
		$program_query_args
	)
);

if ( ! $programs_query->have_posts() ) {
	return;
}

$archive_url = get_post_type_archive_link( 'program_studi' );
?>
<section class="stiem-home-section stiem-home-section--programs" aria-labelledby="stiem-programs-title">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'      => esc_html__( 'Akademik', 'stiem-bongaya' ),
				'title'        => esc_html__( 'Program Studi', 'stiem-bongaya' ),
				'description'  => esc_html__( 'Pilihan program pendidikan yang tersedia di STIEM Bongaya.', 'stiem-bongaya' ),
				'action_label' => $archive_url ? esc_html__( 'Lihat semua program studi', 'stiem-bongaya' ) : '',
				'action_url'   => $archive_url ? $archive_url : '',
				'id'           => 'stiem-programs-title',
			)
		);
		?>

		<div class="row g-4">
			<?php
			while ( $programs_query->have_posts() ) :
				$programs_query->the_post();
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
