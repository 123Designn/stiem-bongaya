<?php
/**
 * Homepage: berita dan informasi terbaru.
 *
 * Satu berita unggulan + berita pendamping. Berita unggulan dapat dipilih
 * lewat pengaturan portal; jika tidak dipilih, artikel terbaru dipakai.
 * Ketika plugin stiem-core belum aktif, fallback memakai artikel `post`
 * bawaan WordPress.
 *
 * Option: `stiem_homepage_news_count` (1–8, default 4),
 * `stiem_homepage_featured_post_id` (0 = otomatis).
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$news_count = absint( get_option( 'stiem_homepage_news_count', 4 ) );
$news_count = max( 1, min( 8, $news_count ) );

$featured_post_id = absint( get_option( 'stiem_homepage_featured_post_id', 0 ) );
$featured_post    = null;
$side_posts       = array();

if ( $featured_post_id && 'post' === get_post_type( $featured_post_id ) && 'publish' === get_post_status( $featured_post_id ) ) {
	$featured_post = get_post( $featured_post_id );

	if ( $featured_post instanceof WP_Post && $news_count > 1 ) {
		$side_query = new WP_Query(
			apply_filters(
				'stiem_bongaya_latest_news_side_query_args',
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $news_count - 1,
					'post__not_in'        => array( $featured_post_id ),
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			)
		);

		$side_posts = $side_query->posts;
		wp_reset_postdata();
	}
}

if ( ! $featured_post instanceof WP_Post ) {
	$news_query = new WP_Query(
		apply_filters(
			'stiem_bongaya_latest_news_query_args',
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $news_count,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		)
	);

	if ( ! $news_query->have_posts() ) {
		return;
	}

	$featured_post = $news_query->posts[0];
	$side_posts    = array_slice( $news_query->posts, 1 );
	wp_reset_postdata();
}

if ( ! $featured_post instanceof WP_Post ) {
	return;
}

$has_side     = ! empty( $side_posts );
$posts_page   = (int) get_option( 'page_for_posts' );
$action_url   = $posts_page ? get_permalink( $posts_page ) : '';
$action_label = $action_url ? esc_html__( 'Lihat semua berita', 'stiem-bongaya' ) : '';
?>
<section class="stiem-home-section stiem-home-section--news" aria-labelledby="stiem-news-title">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'      => esc_html__( 'Informasi Terbaru', 'stiem-bongaya' ),
				'title'        => esc_html__( 'Berita & Informasi Kampus', 'stiem-bongaya' ),
				'description'  => esc_html__( 'Kabar dan informasi terbaru dari STIEM Bongaya.', 'stiem-bongaya' ),
				'action_label' => $action_label,
				'action_url'   => $action_url,
				'id'           => 'stiem-news-title',
			)
		);
		?>

		<div class="row g-4">
			<div class="col-12<?php echo $has_side ? ' col-lg-7' : ''; ?>">
				<?php
				$post = $featured_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- konteks template loop kustom.
				setup_postdata( $post );

				get_template_part(
					'template-parts/components/card-news',
					null,
					array(
						'variant'       => 'featured',
						'heading_level' => 'h3',
						'show_excerpt'  => true,
					)
				);

				wp_reset_postdata();
				?>
			</div>

			<?php if ( $has_side ) : ?>
				<div class="col-12 col-lg-5">
					<div class="row g-3 h-100">
						<?php
						foreach ( $side_posts as $side_post ) :
							if ( ! $side_post instanceof WP_Post ) {
								continue;
							}

							$post = $side_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- konteks template loop kustom.
							setup_postdata( $post );
							?>
							<div class="col-12">
								<?php
								get_template_part(
									'template-parts/components/card-news',
									null,
									array(
										'variant'       => 'compact',
										'heading_level' => 'h3',
										'show_excerpt'  => false,
									)
								);
								?>
							</div>
						<?php endforeach; ?>
						<?php wp_reset_postdata(); ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
