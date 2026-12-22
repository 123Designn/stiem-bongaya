<?php
/**
 * Homepage: mitra dan kerja sama.
 *
 * Sumber data: CPT `kerja_sama` (plugin stiem-core).
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! post_type_exists( 'kerja_sama' ) ) {
	return;
}

$partners_query = new WP_Query(
	apply_filters(
		'stiem_bongaya_homepage_partners_query_args',
		array(
			'post_type'           => 'kerja_sama',
			'post_status'         => 'publish',
			'posts_per_page'      => 6,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	)
);

if ( ! $partners_query->have_posts() ) {
	return;
}
?>
<section class="stiem-home-section stiem-home-section--partners" aria-labelledby="stiem-partners-title">
	<div class="container">
		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'     => esc_html__( 'Kolaborasi', 'stiem-bongaya' ),
				'title'       => esc_html__( 'Mitra & Kerja Sama', 'stiem-bongaya' ),
				'description' => esc_html__( 'Jejaring kerja sama yang mendukung pengembangan institusi.', 'stiem-bongaya' ),
				'id'          => 'stiem-partners-title',
			)
		);
		?>

		<ul class="stiem-partners list-unstyled">
			<?php
			while ( $partners_query->have_posts() ) :
				$partners_query->the_post();
				?>
				<li class="stiem-partners__item">
					<a class="stiem-partners__link" href="<?php the_permalink(); ?>">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'medium', array( 'class' => 'stiem-partners__logo', 'loading' => 'lazy' ) ); ?>
						<?php endif; ?>
						<span class="stiem-partners__name"><?php the_title(); ?></span>
					</a>
				</li>
			<?php endwhile; ?>
		</ul>
	</div>
</section>
<?php
wp_reset_postdata();
