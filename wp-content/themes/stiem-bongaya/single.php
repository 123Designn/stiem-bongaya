<?php
/**
 * Template detail artikel.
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

			<?php
			while ( have_posts() ) :
				the_post();
				$categories = get_the_category();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
						<div class="entry-meta">
							<?php if ( ! empty( $categories ) ) : ?>
								<span class="entry-category">
									<a href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>" rel="category tag">
										<?php echo esc_html( $categories[0]->name ); ?>
									</a>
								</span>
							<?php endif; ?>
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							<span class="entry-author">
								<?php
								printf(
									/* translators: %s: nama penulis. */
									esc_html__( 'oleh %s', 'stiem-bongaya' ),
									'<a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
								);
								?>
							</span>
						</div>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="entry-featured">
							<?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100' ) ); ?>
						</figure>
					<?php endif; ?>

					<div class="entry-content">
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

					<?php stiem_bongaya_render_post_meta_details(); ?>

					<?php if ( has_tag() ) : ?>
						<footer class="entry-footer">
							<?php the_tags( '<span class="entry-tags-label">' . esc_html__( 'Tag:', 'stiem-bongaya' ) . '</span> ', ', ' ); ?>
						</footer>
					<?php endif; ?>
				</article>

				<?php
				the_post_navigation(
					array(
						'prev_text' => '<span class="stiem-post-nav__label">' . esc_html__( 'Sebelumnya', 'stiem-bongaya' ) . '</span><span class="stiem-post-nav__title">%title</span>',
						'next_text' => '<span class="stiem-post-nav__label">' . esc_html__( 'Berikutnya', 'stiem-bongaya' ) . '</span><span class="stiem-post-nav__title">%title</span>',
						'aria_label' => esc_attr__( 'Navigasi artikel', 'stiem-bongaya' ),
					)
				);
				?>
			<?php endwhile; ?>
		</div>
	</div>
</main>
<?php
get_footer();
