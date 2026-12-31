<?php
/**
 * Template Name: Tentang Kampus
 * Template Post Type: page
 *
 * Halaman induk "Tentang Kampus" yang menampilkan konten halaman beserta
 * kartu tautan ke sub-halaman profil (Sejarah, Visi dan Misi, Sambutan
 * Pimpinan, Struktur Organisasi, Identitas Kampus).
 *
 * @package StiemBongaya
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary" class="site-main site-main--about" tabindex="-1">
	<div class="container">
		<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			$about_children = get_pages(
				array(
					'child_of'    => (int) get_the_ID(),
					'post_status' => 'publish',
					'sort_column' => 'menu_order,post_title',
				)
			);
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'stiem-about' ); ?>>
				<header class="stiem-about__header">
					<p class="stiem-section-header__eyebrow"><?php esc_html_e( 'Profil Institusi', 'stiem-bongaya' ); ?></p>
					<?php the_title( '<h1 class="entry-title stiem-about__title">', '</h1>' ); ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="entry-featured stiem-about__featured">
						<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100' ) ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry-content stiem-about__content">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Halaman artikel', 'stiem-bongaya' ) . '">' . esc_html__( 'Halaman:', 'stiem-bongaya' ),
							'after'  => '</nav>',
						)
					);
					?>
				</div>

				<?php if ( ! empty( $about_children ) ) : ?>
					<section class="stiem-about-sections" aria-labelledby="stiem-about-sections-title">
						<div class="stiem-about-sections__header">
							<h2 class="stiem-about-sections__title" id="stiem-about-sections-title">
								<?php esc_html_e( 'Jelajahi Tentang Kampus', 'stiem-bongaya' ); ?>
							</h2>
							<p class="stiem-about-sections__description">
								<?php esc_html_e( 'Pilih topik untuk mengenal lebih dekat STIEM Bongaya.', 'stiem-bongaya' ); ?>
							</p>
						</div>

						<div class="stiem-about-grid">
							<?php foreach ( $about_children as $about_child ) : ?>
								<?php
								$about_excerpt = trim( (string) $about_child->post_excerpt );

								if ( '' === $about_excerpt ) {
									$about_excerpt = wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) $about_child->post_content ) ), 22, '&hellip;' );
								}
								?>
								<a class="stiem-about-card" href="<?php echo esc_url( get_permalink( $about_child ) ); ?>">
									<span class="stiem-about-card__eyebrow"><?php esc_html_e( 'Tentang Kampus', 'stiem-bongaya' ); ?></span>
									<h3 class="stiem-about-card__title"><?php echo esc_html( get_the_title( $about_child ) ); ?></h3>
									<?php if ( '' !== $about_excerpt ) : ?>
										<p class="stiem-about-card__excerpt"><?php echo esc_html( $about_excerpt ); ?></p>
									<?php endif; ?>
									<span class="stiem-about-card__link" aria-hidden="true"><?php esc_html_e( 'Selengkapnya', 'stiem-bongaya' ); ?> &rarr;</span>
								</a>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
