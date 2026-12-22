<?php
/**
 * Template halaman statis.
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
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="entry-header">
						<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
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
				</article>
			<?php endwhile; ?>
		</div>
	</div>
</main>
<?php
get_footer();
