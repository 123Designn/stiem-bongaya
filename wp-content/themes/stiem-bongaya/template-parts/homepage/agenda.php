<?php
/**
 * Homepage: agenda kampus.
 *
 * Sumber data: CPT `agenda` (plugin stiem-core).
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! post_type_exists( 'agenda' ) ) {
	return;
}

$agenda_count = absint( get_option( 'stiem_homepage_agenda_count', 4 ) );
$agenda_count = max( 1, min( 8, $agenda_count ) );

$agenda_query = new WP_Query(
	apply_filters(
		'stiem_bongaya_homepage_agenda_query_args',
		array(
			'post_type'           => 'agenda',
			'post_status'         => 'publish',
			'posts_per_page'      => $agenda_count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	)
);

if ( ! $agenda_query->have_posts() ) {
	return;
}

$archive_url = get_post_type_archive_link( 'agenda' );
?>
<section class="stiem-home-section stiem-home-section--agenda" aria-labelledby="stiem-agenda-title">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'      => esc_html__( 'Kegiatan', 'stiem-bongaya' ),
				'title'        => esc_html__( 'Agenda Kampus', 'stiem-bongaya' ),
				'description'  => esc_html__( 'Jadwal kegiatan dan acara kampus yang akan datang.', 'stiem-bongaya' ),
				'action_label' => $archive_url ? esc_html__( 'Lihat semua agenda', 'stiem-bongaya' ) : '',
				'action_url'   => $archive_url ? $archive_url : '',
				'id'           => 'stiem-agenda-title',
			)
		);
		?>

		<div class="row g-4">
			<?php
			while ( $agenda_query->have_posts() ) :
				$agenda_query->the_post();
				?>
				<div class="col-12 col-md-6">
					<?php
					get_template_part(
						'template-parts/components/card-news',
						null,
						array(
							'variant'       => 'compact',
							'heading_level' => 'h3',
							'show_category' => false,
							'show_date'     => true,
							'show_excerpt'  => false,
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
