<?php
/**
 * Arsip Akreditasi.
 *
 * Menampilkan dokumen akreditasi yang dikelompokkan per kelompok
 * (Institusi, S1 Manajemen, S1 Akuntansi, dst.) agar tidak tercampur.
 * Di dalam setiap kelompok, dokumen diurutkan berdasarkan tahun terbaru.
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $post;

$group_terms = get_terms(
	array(
		'taxonomy'   => 'kelompok_akreditasi',
		'hide_empty' => false,
		'orderby'    => 'term_id',
		'order'      => 'ASC',
	)
);

$accreditation_groups = array();

if ( ! is_wp_error( $group_terms ) ) {
	foreach ( $group_terms as $group_term ) {
		$accreditation_groups[ (int) $group_term->term_id ] = array(
			'name'     => $group_term->name,
			'slug'     => $group_term->slug,
			'post_ids' => array(),
		);
	}
}

$ungrouped_group = array(
	'name'     => __( 'Lainnya', 'stiem-bongaya' ),
	'slug'     => 'lainnya',
	'post_ids' => array(),
);

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();

		$assigned_group = false;
		$post_group_ids = wp_get_post_terms( (int) get_the_ID(), 'kelompok_akreditasi', array( 'fields' => 'ids' ) );

		if ( ! is_wp_error( $post_group_ids ) && ! empty( $post_group_ids ) ) {
			foreach ( $post_group_ids as $post_group_id ) {
				$post_group_id = (int) $post_group_id;

				if ( isset( $accreditation_groups[ $post_group_id ] ) ) {
					$accreditation_groups[ $post_group_id ]['post_ids'][] = (int) get_the_ID();
					$assigned_group                                      = true;
					break;
				}
			}
		}

		if ( ! $assigned_group ) {
			$ungrouped_group['post_ids'][] = (int) get_the_ID();
		}
	endwhile;
endif;

$render_groups = array_filter(
	$accreditation_groups,
	static function ( $group ): bool {
		return ! empty( $group['post_ids'] );
	}
);

if ( ! empty( $ungrouped_group['post_ids'] ) ) {
	$render_groups[] = $ungrouped_group;
}

wp_reset_postdata();
?>
<main id="primary" class="site-main site-main--akreditasi" tabindex="-1">
	<div class="container">
		<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

		<?php
		get_template_part(
			'template-parts/components/section-header',
			null,
			array(
				'eyebrow'       => esc_html__( 'Dokumen Resmi', 'stiem-bongaya' ),
				'title'         => esc_html__( 'Akreditasi', 'stiem-bongaya' ),
				'description'   => esc_html__( 'Daftar dokumen akreditasi institusi dan program studi STIEM Bongaya, dikelompokkan per institusi dan program studi. Klik tombol Unduh untuk membuka atau mengunduh dokumen.', 'stiem-bongaya' ),
				'heading_level' => 'h1',
				'id'            => 'stiem-accreditation-title',
			)
		);
		?>

		<?php if ( ! empty( $render_groups ) ) : ?>
			<div class="stiem-accreditation-groups">
				<?php foreach ( $render_groups as $group ) : ?>
					<?php $group_count = count( $group['post_ids'] ); ?>
					<section class="stiem-accreditation-group" aria-labelledby="stiem-acc-group-<?php echo esc_attr( $group['slug'] ); ?>">
						<header class="stiem-accreditation-group__header">
							<h2 class="stiem-accreditation-group__title" id="stiem-acc-group-<?php echo esc_attr( $group['slug'] ); ?>">
								<?php echo esc_html( $group['name'] ); ?>
							</h2>
							<span class="stiem-accreditation-group__count">
								<?php
								printf(
									/* translators: %d: jumlah dokumen akreditasi dalam kelompok. */
									esc_html( _n( '%d dokumen', '%d dokumen', $group_count, 'stiem-bongaya' ) ),
									esc_html( number_format_i18n( $group_count ) )
								);
								?>
							</span>
						</header>

						<div class="stiem-accreditation-list">
							<?php
							foreach ( $group['post_ids'] as $group_post_id ) :
								$post = get_post( $group_post_id );

								if ( ! $post instanceof WP_Post ) {
									continue;
								}

								setup_postdata( $post );
								get_template_part( 'template-parts/components/accreditation-card' );
							endforeach;
							wp_reset_postdata();
							?>
						</div>
					</section>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="stiem-accreditation-empty" role="status">
				<h2><?php esc_html_e( 'Belum ada dokumen akreditasi', 'stiem-bongaya' ); ?></h2>
				<p><?php esc_html_e( 'Dokumen akreditasi yang telah dipublikasikan akan tampil di halaman ini.', 'stiem-bongaya' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
