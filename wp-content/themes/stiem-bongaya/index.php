<?php
/**
 * Template fallback utama.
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
		<?php get_template_part( 'template-parts/components/breadcrumb' ); ?>

		<?php if ( have_posts() ) : ?>
			<?php
			if ( is_home() && ! is_front_page() ) {
				$stiem_index_title = single_post_title( '', false );
			} elseif ( is_home() || is_front_page() ) {
				$stiem_index_title = get_bloginfo( 'name' );
			} else {
				$stiem_index_title = wp_strip_all_tags( get_the_archive_title() );
			}

			get_template_part(
				'template-parts/components/section-header',
				null,
				array(
					'title'         => $stiem_index_title,
					'heading_level' => 'h1',
				)
			);
			?>

			<div class="row g-4">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/content-card' );
				endwhile;
				?>
			</div>

			<?php get_template_part( 'template-parts/components/pagination' ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/components/content-none' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
